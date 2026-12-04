<?php

namespace Tests\Feature;

use App\Models\Ride;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\RideCostAllocationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class RideCostAllocationTest extends TestCase
{
    use RefreshDatabase;

    protected RideCostAllocationService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(RideCostAllocationService::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Trip Cost Calculation Tests
    |--------------------------------------------------------------------------
    */

    public function test_calculates_trip_cost_correctly(): void
    {
        $result = $this->service->calculateTripCost(20, 10);

        $this->assertSame(20000, $result);
    }

    public function test_calculates_decimal_distance_correctly(): void
    {
        $result = $this->service->calculateTripCost(12.5, 10);

        $this->assertSame(12500, $result);
    }

    public function test_rejects_zero_distance(): void
    {
        $this->expectException(RuntimeException::class);

        $this->service->calculateTripCost(0, 10);
    }

    public function test_rejects_zero_cost_per_kilometre(): void
    {
        $this->expectException(RuntimeException::class);

        $this->service->calculateTripCost(20, 0);
    }

    public function test_rejects_negative_distance(): void
    {
        $this->expectException(RuntimeException::class);

        $this->service->calculateTripCost(-5, 10);
    }

    /*
    |--------------------------------------------------------------------------
    | Database Tests
    |--------------------------------------------------------------------------
    */

    public function test_uses_isolated_sqlite_database(): void
    {
        $this->assertSame('sqlite', config('database.default'));

        $this->assertSame(
            ':memory:',
            config('database.connections.sqlite.database')
        );
    }

    public function test_database_migrations_run_successfully(): void
    {
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasTable('vehicles'));
        $this->assertTrue(Schema::hasTable('rides'));
        $this->assertTrue(Schema::hasTable('bookings'));

        $this->assertTrue(
            Schema::hasTable('ride_participant_contributions')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Cost Allocation Tests
    |--------------------------------------------------------------------------
    */

    public function test_driver_pays_full_cost_when_there_are_no_confirmed_passengers(): void
    {
        $driver = $this->createVerifiedStudent();
        $vehicle = $this->createTestVehicle($driver);
        $ride = $this->createTestRide($driver, $vehicle);

        $this->service->recalculate($ride);

        $contribution = $ride->contributions()
            ->where('participant_id', $driver->id)
            ->where('status', 'current')
            ->first();

        $this->assertNotNull($contribution);
        $this->assertSame('driver', $contribution->participant_role);
        $this->assertSame(1, $contribution->places_count);
        $this->assertSame(20000, $contribution->amount_paise);
    }

    /*
    |--------------------------------------------------------------------------
    | Test Helper Methods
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


public function test_pending_bookings_are_excluded_from_cost_allocation(): void
{
    $driver = $this->createVerifiedStudent();
    $passenger = $this->createVerifiedStudent();

    $vehicle = $this->createTestVehicle($driver);
    $ride = $this->createTestRide($driver, $vehicle);

    \App\Models\Booking::create([
        'ride_id' => $ride->id,
        'passenger_id' => $passenger->id,
        'seats_requested' => 1,
        'status' => 'pending',
    ]);

    $this->service->recalculate($ride);

    $contributions = $ride->contributions()
        ->where('status', 'current')
        ->get();

    $this->assertCount(1, $contributions);

    $this->assertSame($driver->id, $contributions->first()->participant_id);
    $this->assertSame('driver', $contributions->first()->participant_role);
    $this->assertSame(20000, $contributions->first()->amount_paise);

    $this->assertDatabaseMissing('ride_participant_contributions', [
        'ride_id' => $ride->id,
        'participant_id' => $passenger->id,
        'status' => 'current',
    ]);
}


public function test_cancelling_confirmed_booking_recalculates_contributions(): void
{
    $driver = $this->createVerifiedStudent();
    $passenger = $this->createVerifiedStudent();

    $vehicle = $this->createTestVehicle($driver);
    $ride = $this->createTestRide($driver, $vehicle);

    $booking = \App\Models\Booking::create([
        'ride_id' => $ride->id,
        'passenger_id' => $passenger->id,
        'seats_requested' => 1,
        'status' => 'confirmed',
        'approved_at' => now(),
    ]);

    // First allocation: driver and passenger share ₹200.
    $this->service->recalculate($ride);

    $this->assertDatabaseHas('ride_participant_contributions', [
        'ride_id' => $ride->id,
        'participant_id' => $driver->id,
        'amount_paise' => 10000,
        'calculation_version' => 1,
        'status' => 'current',
    ]);

    $this->assertDatabaseHas('ride_participant_contributions', [
        'ride_id' => $ride->id,
        'participant_id' => $passenger->id,
        'amount_paise' => 10000,
        'calculation_version' => 1,
        'status' => 'current',
    ]);

    // Passenger cancels the booking.
    $booking->update([
        'status' => 'cancelled',
    ]);

    // Recalculate after cancellation.
    $this->service->recalculate($ride);

    // Previous allocation must be retained as history.
    $this->assertDatabaseHas('ride_participant_contributions', [
        'ride_id' => $ride->id,
        'participant_id' => $passenger->id,
        'calculation_version' => 1,
        'status' => 'superseded',
    ]);

    // Driver now pays the full ₹200.
    $this->assertDatabaseHas('ride_participant_contributions', [
        'ride_id' => $ride->id,
        'participant_id' => $driver->id,
        'amount_paise' => 20000,
        'calculation_version' => 2,
        'status' => 'current',
    ]);

    // Passenger has no current contribution.
    $this->assertDatabaseMissing('ride_participant_contributions', [
        'ride_id' => $ride->id,
        'participant_id' => $passenger->id,
        'status' => 'current',
    ]);
}


public function test_cost_is_shared_based_on_number_of_seats_booked(): void
{
    $driver = $this->createVerifiedStudent();
    $passenger = $this->createVerifiedStudent();

    $vehicle = $this->createTestVehicle($driver);
    $ride = $this->createTestRide($driver, $vehicle);

    \App\Models\Booking::create([
        'ride_id' => $ride->id,
        'passenger_id' => $passenger->id,
        'seats_requested' => 2,
        'status' => 'confirmed',
        'approved_at' => now(),
    ]);

    $this->service->recalculate($ride);

    $contributions = $ride->contributions()
        ->where('status', 'current')
        ->get()
        ->keyBy('participant_id');

    $this->assertSame(6667, $contributions[$driver->id]->amount_paise);
    $this->assertSame(13333, $contributions[$passenger->id]->amount_paise);

    $this->assertSame(1, $contributions[$driver->id]->places_count);
    $this->assertSame(2, $contributions[$passenger->id]->places_count);

    $this->assertSame(
        20000,
        $contributions->sum('amount_paise')
    );
}


public function test_completed_ride_cannot_be_recalculated(): void
{
    $driver = $this->createVerifiedStudent();
    $vehicle = $this->createTestVehicle($driver);
    $ride = $this->createTestRide($driver, $vehicle);

    $ride->update([
        'status' => 'completed',
    ]);

    $this->expectException(RuntimeException::class);

    $this->service->recalculate($ride);
}

}
