<?php

namespace App\Services;

use App\Models\Ride;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RideCostAllocationService
{
    public function calculateTripCost(
        float $distanceKm,
        float $costPerKm
    ): int {
        if ($distanceKm <= 0 || $costPerKm <= 0) {
            throw new RuntimeException(
                'Distance and cost per kilometre must be greater than zero.'
            );
        }

        return (int) round($distanceKm * $costPerKm * 100);
    }

    public function recalculate(Ride $ride): void
    {
        DB::transaction(function () use ($ride) {
            $ride = Ride::query()
                ->lockForUpdate()
                ->findOrFail($ride->id);

            if ($ride->status === 'completed') {
                throw new RuntimeException(
                    'Completed rides cannot have their allocations recalculated.'
                );
            }

            $totalPaise = $this->calculateTripCost(
                (float) $ride->distance_km,
                (float) $ride->cost_per_km
            );

            $confirmedBookings = $ride->bookings()
                ->where('status', 'confirmed')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $participants = [
                [
                    'participant_id' => $ride->driver_id,
                    'booking_id' => null,
                    'participant_role' => 'driver',
                    'places_count' => 1,
                ],
            ];

            foreach ($confirmedBookings as $booking) {
                $participants[] = [
                    'participant_id' => $booking->passenger_id,
                    'booking_id' => $booking->id,
                    'participant_role' => 'passenger',
                    'places_count' => (int) $booking->seats_requested,
                ];
            }

            $totalPlaces = array_sum(
                array_column($participants, 'places_count')
            );

            if ($totalPlaces <= 0) {
                throw new RuntimeException(
                    'At least one occupied place is required.'
                );
            }

            $paisePerPlace = intdiv($totalPaise, $totalPlaces);
            $remainingPaise = $totalPaise % $totalPlaces;

            foreach ($participants as &$participant) {
                $participant['amount_paise'] =
                    $paisePerPlace * $participant['places_count'];

                $extraPaise = min(
                    $participant['places_count'],
                    $remainingPaise
                );

                $participant['amount_paise'] += $extraPaise;
                $remainingPaise -= $extraPaise;
            }
            unset($participant);

            if ($remainingPaise !== 0) {
                throw new RuntimeException(
                    'Unable to distribute the remaining contribution amount.'
                );
            }

            $ride->contributions()
                ->where('status', 'current')
                ->update(['status' => 'superseded']);

            $previousVersion = $ride->contributions()
                ->max('calculation_version') ?? 0;

            $newVersion = $previousVersion + 1;

            $ride->total_cost = number_format(
                $totalPaise / 100,
                2,
                '.',
                ''
            );

            $ride->save();

            foreach ($participants as $participant) {
                $ride->contributions()->create([
                    ...$participant,
                    'calculation_version' => $newVersion,
                    'status' => 'current',
                ]);
            }
        });
    }
}
