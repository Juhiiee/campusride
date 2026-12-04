<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Ride;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $driver;
    private User $passenger;
    private User $anotherDriver;
    private Ride $ride;

    protected function setUp(): void
    {
        parent::setUp();

        $this->driver = $this->createVerifiedStudent();
        $this->passenger = $this->createVerifiedStudent();
        $this->anotherDriver = $this->createVerifiedStudent();

        $vehicle = $this->createTestVehicle($this->driver);

        $this->ride = $this->createTestRide(
            $this->driver,
            $vehicle
        );
    }

    public function test_verified_student_can_request_booking(): void
    {
        $response = $this->actingAs($this->passenger)
            ->post(route('bookings.store', $this->ride), [
                'seats_requested' => 1,
            ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('bookings', [
            'ride_id' => $this->ride->id,
            'passenger_id' => $this->passenger->id,
            'seats_requested' => 1,
            'status' => 'pending',
        ]);
    }

    public function test_student_cannot_book_own_ride(): void
    {
        $response = $this->actingAs($this->driver)
            ->post(route('bookings.store', $this->ride), [
                'seats_requested' => 1,
            ]);

        $response->assertSessionHasErrors('ride');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_duplicate_booking_is_prevented(): void
    {
        Booking::create([
            'ride_id' => $this->ride->id,
            'passenger_id' => $this->passenger->id,
            'seats_requested' => 1,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->passenger)
            ->post(route('bookings.store', $this->ride), [
                'seats_requested' => 1,
            ]);

        $response->assertSessionHasErrors('ride');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_driver_can_confirm_pending_booking(): void
    {
        $booking = $this->createPendingBooking();

        $response = $this->actingAs($this->driver)
            ->patch(route('driver.bookings.confirm', $booking));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_other_driver_cannot_confirm_booking(): void
    {
        $booking = $this->createPendingBooking();

        $response = $this->actingAs($this->anotherDriver)
            ->patch(route('driver.bookings.confirm', $booking));

        $response->assertForbidden();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'pending',
        ]);
    }

    public function test_confirming_booking_creates_cost_contributions(): void
    {
        $booking = $this->createPendingBooking();

        $this->actingAs($this->driver)
            ->patch(route('driver.bookings.confirm', $booking));

        $this->assertDatabaseHas('ride_participant_contributions', [
            'ride_id' => $this->ride->id,
            'participant_id' => $this->driver->id,
            'participant_role' => 'driver',
            'amount_paise' => 10000,
            'status' => 'current',
        ]);

        $this->assertDatabaseHas('ride_participant_contributions', [
            'ride_id' => $this->ride->id,
            'participant_id' => $this->passenger->id,
            'participant_role' => 'passenger',
            'amount_paise' => 10000,
            'status' => 'current',
        ]);
    }

    public function test_driver_can_reject_pending_booking(): void
    {
        $booking = $this->createPendingBooking();

        $response = $this->actingAs($this->driver)
            ->patch(route('driver.bookings.reject', $booking));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'rejected',
        ]);
    }

    public function test_passenger_can_cancel_own_booking(): void
    {
        $booking = $this->createPendingBooking();

        $response = $this->actingAs($this->passenger)
            ->patch(route('bookings.cancel', $booking));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_cancelling_confirmed_booking_recalculates_contributions(): void
    {
        $booking = $this->createPendingBooking();

        $this->actingAs($this->driver)
            ->patch(route('driver.bookings.confirm', $booking));

        $this->actingAs($this->passenger)
            ->patch(route('bookings.cancel', $booking));

        $this->assertDatabaseHas('ride_participant_contributions', [
            'ride_id' => $this->ride->id,
            'participant_id' => $this->driver->id,
            'amount_paise' => 20000,
            'calculation_version' => 2,
            'status' => 'current',
        ]);

        $this->assertDatabaseHas('ride_participant_contributions', [
            'ride_id' => $this->ride->id,
            'participant_id' => $this->passenger->id,
            'calculation_version' => 1,
            'status' => 'superseded',
        ]);
    }

    public function test_booking_cannot_exceed_available_seats(): void
    {
        Booking::create([
            'ride_id' => $this->ride->id,
            'passenger_id' => $this->anotherDriver->id,
            'seats_requested' => 3,
            'status' => 'confirmed',
            'approved_at' => now(),
        ]);

        $response = $this->actingAs($this->passenger)
            ->post(route('bookings.store', $this->ride), [
                'seats_requested' => 1,
            ]);

        $response->assertSessionHasErrors('seats_requested');

        $this->assertDatabaseMissing('bookings', [
            'ride_id' => $this->ride->id,
            'passenger_id' => $this->passenger->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Test Helpers
    |--------------------------------------------------------------------------
    */

    private function createVerifiedStudent(): User
    {
        $user = User::factory()->create([
            'role' => 'student',
            'is_active' => true,
        ]);

        StudentProfile::create([
            'user_id' => $user->id,
            'enrollment_number' => 'TEST' . $user->id,
            'department' => 'Computer Science',
            'program' => 'MCA',
            'verification_status' => 'verified',
            'verified_at' => now(),
        ]);

        return $user;
    }

    private function createTestVehicle(User $driver): Vehicle
    {
        return Vehicle::create([
            'user_id' => $driver->id,
            'registration_number' => 'TEST' . $driver->id,
            'vehicle_type' => 'Car',
            'make' => 'Test Make',
            'model' => 'Test Model',
            'color' => 'White',
            'seat_capacity' => 4,
        ]);
    }

    private function createTestRide(User $driver, Vehicle $vehicle): Ride
    {
        return Ride::create([
            'driver_id' => $driver->id,
            'vehicle_id' => $vehicle->id,
            'origin' => 'Rajkot',
            'destination' => 'Saurashtra University',
            'departure_at' => now()->addDay(),
            'seats_offered' => 3,
            'distance_km' => 20,
            'cost_per_km' => 10,
            'total_cost' => 200,
            'cost_per_seat' => 200,
            'status' => 'scheduled',
        ]);
    }

    private function createPendingBooking(): Booking
    {
        return Booking::create([
            'ride_id' => $this->ride->id,
            'passenger_id' => $this->passenger->id,
            'seats_requested' => 1,
            'status' => 'pending',
        ]);
    }
}
