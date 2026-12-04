<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Ride;
use App\Services\RideCostAllocationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display booking requests received for the driver's rides.
     */
    public function index(): View
    {
        $bookings = Booking::query()
            ->whereHas('ride', function ($query) {
                $query->where('driver_id', auth()->id());
            })
            ->with(['ride', 'passenger'])
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Display bookings made by the logged-in passenger.
     */
    public function myBookings(): View
    {
        $bookings = Booking::query()
            ->where('passenger_id', auth()->id())
            ->with([
                'ride.driver',
                'ride.vehicle',

                // Latest active driver contribution for the ride.
                'ride.contributions' => function ($query) {
                    $query->where('status', 'current')
                        ->where('participant_role', 'driver');
                },

                // Latest active contribution for this passenger's booking.
                'contributions' => function ($query) {
                    $query->where('status', 'current');
                },
            ])
            ->latest()
            ->paginate(10);

        return view('bookings.mine', compact('bookings'));
    }

    /**
     * Request seats on a ride and save this passenger's requested journey.
     */
    public function store(Request $request, Ride $ride): RedirectResponse
    {
        $validated = $request->validate([
            'seats_requested' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],
            'pickup_location' => [
                'required',
                'string',
                'max:255',
            ],
            'pickup_latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
                'required_with:pickup_longitude',
            ],
            'pickup_longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
                'required_with:pickup_latitude',
            ],
            'dropoff_location' => [
                'required',
                'string',
                'max:255',
            ],
            'dropoff_latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
                'required_with:dropoff_longitude',
            ],
            'dropoff_longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
                'required_with:dropoff_latitude',
            ],
        ], [
            'pickup_location.required' => 'Please provide your requested pickup location.',
            'dropoff_location.required' => 'Please provide your requested drop-off location.',
            'pickup_latitude.required_with' => 'Please provide both pickup coordinates or leave both blank.',
            'pickup_longitude.required_with' => 'Please provide both pickup coordinates or leave both blank.',
            'dropoff_latitude.required_with' => 'Please provide both drop-off coordinates or leave both blank.',
            'dropoff_longitude.required_with' => 'Please provide both drop-off coordinates or leave both blank.',
        ]);

        DB::transaction(function () use ($request, $ride, $validated) {

            $ride = Ride::query()
                ->lockForUpdate()
                ->findOrFail($ride->id);

            if ($ride->driver_id === $request->user()->id) {
                throw ValidationException::withMessages([
                    'ride' => 'You cannot book your own ride.',
                ]);
            }

            if (
                $ride->status !== 'scheduled' ||
                $ride->departure_at->isPast()
            ) {
                throw ValidationException::withMessages([
                    'ride' => 'This ride is no longer available for booking.',
                ]);
            }

            $existingBooking = Booking::query()
                ->where('ride_id', $ride->id)
                ->where('passenger_id', $request->user()->id)
                ->exists();

            if ($existingBooking) {
                throw ValidationException::withMessages([
                    'ride' => 'You have already submitted a booking for this ride.',
                ]);
            }

            $confirmedSeats = $ride->bookings()
                ->where('status', 'confirmed')
                ->sum('seats_requested');

            $remainingSeats = $ride->seats_offered - $confirmedSeats;

            if ($validated['seats_requested'] > $remainingSeats) {
                throw ValidationException::withMessages([
                    'seats_requested' => 'Only '
                        . max(0, $remainingSeats)
                        . ' seat(s) are currently available.',
                ]);
            }

            $ride->bookings()->create([
                'passenger_id' => $request->user()->id,
                'seats_requested' => $validated['seats_requested'],
                'status' => 'pending',
                'pickup_location' => trim($validated['pickup_location']),
                'pickup_latitude' => $validated['pickup_latitude'] ?? null,
                'pickup_longitude' => $validated['pickup_longitude'] ?? null,
                'dropoff_location' => trim($validated['dropoff_location']),
                'dropoff_latitude' => $validated['dropoff_latitude'] ?? null,
                'dropoff_longitude' => $validated['dropoff_longitude'] ?? null,
            ]);
        });

        return back()->with(
            'success',
            'Your booking request has been submitted successfully.'
        );
    }

    /**
     * Confirm a passenger's booking.
     */
    public function confirm(
        Booking $booking,
        RideCostAllocationService $allocationService
    ): RedirectResponse {

        DB::transaction(function () use ($booking, $allocationService) {

            $ride = Ride::query()
                ->lockForUpdate()
                ->findOrFail($booking->ride_id);

            if ($ride->driver_id !== auth()->id()) {
                abort(403, 'You are not authorised to manage this booking.');
            }

            $booking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $ride->status !== 'scheduled' ||
                $ride->departure_at->isPast()
            ) {
                throw ValidationException::withMessages([
                    'booking' => 'This ride is no longer available.',
                ]);
            }

            if ($booking->status !== 'pending') {
                throw ValidationException::withMessages([
                    'booking' => 'Only pending bookings can be confirmed.',
                ]);
            }

            // Ensure the ride has valid cost information.
            if (
                $ride->distance_km === null ||
                (float) $ride->distance_km <= 0 ||
                $ride->cost_per_km === null ||
                (float) $ride->cost_per_km <= 0
            ) {
                throw ValidationException::withMessages([
                    'booking' => 'This ride does not have valid distance and cost information.',
                ]);
            }

            // Check remaining passenger seats.
            $confirmedSeats = $ride->bookings()
                ->where('status', 'confirmed')
                ->sum('seats_requested');

            $remainingSeats = $ride->seats_offered - $confirmedSeats;

            if ($booking->seats_requested > $remainingSeats) {
                throw ValidationException::withMessages([
                    'booking' => 'Not enough seats are available for this booking.',
                ]);
            }

            // Confirm the booking.
            $booking->update([
                'status' => 'confirmed',
                'approved_at' => now(),
            ]);

            // Recalculate participant contributions.
            $allocationService->recalculate($ride);
        });

        return back()->with(
            'success',
            'Booking confirmed and cost contributions recalculated.'
        );
    }

    /**
     * Reject a pending booking.
     */
    public function reject(Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($booking) {

            $ride = Ride::query()
                ->lockForUpdate()
                ->findOrFail($booking->ride_id);

            if ($ride->driver_id !== auth()->id()) {
                abort(403, 'You are not authorised to manage this booking.');
            }

            $booking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->status !== 'pending') {
                throw ValidationException::withMessages([
                    'booking' => 'Only pending bookings can be rejected.',
                ]);
            }

            $booking->update([
                'status' => 'rejected',
            ]);
        });

        return back()->with(
            'success',
            'Booking rejected successfully.'
        );
    }

    /**
     * Cancel a passenger's booking.
     */
    public function cancel(
        Booking $booking,
        RideCostAllocationService $allocationService
    ): RedirectResponse {

        DB::transaction(function () use ($booking, $allocationService) {

            $ride = Ride::query()
                ->lockForUpdate()
                ->findOrFail($booking->ride_id);

            $booking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only the passenger who made the booking can cancel it.
            if ($booking->passenger_id !== auth()->id()) {
                abort(403, 'You are not authorised to cancel this booking.');
            }

            if ($ride->status !== 'scheduled' || $ride->departure_at->isPast()) {
                throw ValidationException::withMessages([
                    'booking' => 'This ride can no longer be cancelled.',
                ]);
            }

            if (!in_array($booking->status, ['pending', 'confirmed'], true)) {
                throw ValidationException::withMessages([
                    'booking' => 'This booking cannot be cancelled.',
                ]);
            }

            $wasConfirmed = $booking->status === 'confirmed';

            $booking->update([
                'status' => 'cancelled',
            ]);

            // Recalculate only when a confirmed booking is cancelled.
            if ($wasConfirmed) {
                $allocationService->recalculate($ride);
            }
        });

        return back()->with(
            'success',
            'Your booking has been cancelled successfully.'
        );
    }
}
