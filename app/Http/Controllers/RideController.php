<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\Client\ConnectionException;
use App\Models\Ride;

class RideController extends Controller
{
    /**
     * Display rides created by the authenticated student.
     */
    /**
     * Display rides created by the authenticated student.
     */
    public function index(): View
    {
        $rides = auth()->user()
            ->rides()
            ->with('vehicle')
            ->withCount([
                'bookings as pending_bookings_count' => function ($query) {
                    $query->where('status', 'pending');
                },
            ])
            ->latest('departure_at')
            ->paginate(10);

        return view('rides.index', compact('rides'));
    }


    /**
     * Search direct rides first, then rides whose saved driving route can
     * accommodate the passenger's pickup and drop-off within the detour limit.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'pickup' => ['nullable', 'string', 'max:255'],
            'destination' => ['nullable', 'string', 'max:255'],
            'departure_date' => ['nullable', 'date', 'after_or_equal:today'],
            'pickup_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'pickup_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'destination_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'destination_longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $pickup = trim($validated['pickup'] ?? '');
        $destination = trim($validated['destination'] ?? '');
        $departureDate = $validated['departure_date'] ?? '';

        $pickupLocality = $this->firstAddressComponent($pickup);
        $destinationLocality = $this->firstAddressComponent($destination);

        $coordinatesProvided = isset(
            $validated['pickup_latitude'],
            $validated['pickup_longitude'],
            $validated['destination_latitude'],
            $validated['destination_longitude']
        );

        $passengerPickup = $coordinatesProvided ? [
            'lat' => (float) $validated['pickup_latitude'],
            'lon' => (float) $validated['pickup_longitude'],
        ] : null;

        $passengerDestination = $coordinatesProvided ? [
            'lat' => (float) $validated['destination_latitude'],
            'lon' => (float) $validated['destination_longitude'],
        ] : null;

        // Keep database filtering cheap. Route geometry and OSRM checks happen
        // only for a bounded set of otherwise eligible rides.
        $candidates = Ride::query()
            ->with(['driver', 'vehicle'])
            ->withSum('confirmedBookings as confirmed_seats', 'seats_requested')
            ->where('rides.status', 'scheduled')
            ->where('rides.departure_at', '>', now())
            ->where('rides.driver_id', '!=', auth()->id())
            ->whereRaw(
                'rides.seats_offered > COALESCE(
                    (
                        SELECT SUM(bookings.seats_requested)
                        FROM bookings
                        WHERE bookings.ride_id = rides.id
                        AND bookings.status = ?
                    ), 0
                )',
                ['confirmed']
            )
            ->when($departureDate !== '', function ($query) use ($departureDate) {
                $query->whereDate('rides.departure_at', $departureDate);
            })
            ->orderBy('rides.departure_at')
            ->limit(50)
            ->get();

        $matches = collect();

        foreach ($candidates as $ride) {
            $directPickupMatch = $pickup === '' || $this->addressMatches(
                (string) $ride->origin,
                $pickup,
                $pickupLocality
            );

            $directDestinationMatch = $destination === '' || $this->addressMatches(
                (string) $ride->destination,
                $destination,
                $destinationLocality
            );

            if ($directPickupMatch && $directDestinationMatch) {
                $ride->match_type = 'direct';
                $ride->detour_km = 0.0;
                $matches->push($ride);
                continue;
            }

            // Text-only searches retain the existing direct/locality behaviour.
            if (!$coordinatesProvided) {
                continue;
            }

            $geometry = $this->getRideRouteGeometry($ride);

            if (!$geometry) {
                continue;
            }

            $routeCoordinates = $geometry['coordinates'] ?? null;

            if (!is_array($routeCoordinates) || count($routeCoordinates) < 2) {
                continue;
            }

            $pickupProjection = $this->projectPointOntoRoute(
                $passengerPickup['lat'],
                $passengerPickup['lon'],
                $routeCoordinates
            );

            $destinationProjection = $this->projectPointOntoRoute(
                $passengerDestination['lat'],
                $passengerDestination['lon'],
                $routeCoordinates
            );

            // Both passenger locations must be near the driver's route and
            // appear in the same direction/order as the driver's journey.
            $routeLengthKm = $this->polylineLengthKm($routeCoordinates);

            if (
                $pickupProjection['distance_km'] > 1.5 ||
                $destinationProjection['distance_km'] > 1.5 ||
                $pickupProjection['progress_km'] >= $destinationProjection['progress_km'] ||
                $destinationProjection['progress_km'] < ($routeLengthKm - 2.0)
            ) {
                continue;
            }

            $detourKm = $this->calculateDrivingDetourKm(
                $ride,
                $passengerPickup,
                $passengerDestination
            );

            if ($detourKm === null || $detourKm > 3.0) {
                continue;
            }

            $ride->match_type = 'nearby';
            $ride->detour_km = round($detourKm, 2);
            $matches->push($ride);
        }

        // Direct matches first; nearby matches ordered by smallest road detour.
        $matches = $matches->sort(function ($a, $b) {
            $typeOrder = ['direct' => 0, 'nearby' => 1];

            $typeComparison = ($typeOrder[$a->match_type] ?? 2)
                <=> ($typeOrder[$b->match_type] ?? 2);

            if ($typeComparison !== 0) {
                return $typeComparison;
            }

            $detourComparison = ((float) $a->detour_km)
                <=> ((float) $b->detour_km);

            if ($detourComparison !== 0) {
                return $detourComparison;
            }

            return $a->departure_at <=> $b->departure_at;
        })->values();

        $perPage = 10;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $rides = new LengthAwarePaginator(
            $matches->forPage($page, $perPage)->values(),
            $matches->count(),
            $perPage,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        return view('rides.search', compact(
            'rides',
            'pickup',
            'destination',
            'departureDate'
        ));
    }



    /**
     * Start a scheduled ride.
     */
    public function start(Ride $ride): RedirectResponse
    {
        DB::transaction(function () use ($ride) {

            $ride = Ride::query()
                ->lockForUpdate()
                ->findOrFail($ride->id);

            // Only the assigned driver can start the ride.
            if ($ride->driver_id !== auth()->id()) {
                abort(403, 'You are not authorised to start this ride.');
            }

            if ($ride->status !== 'scheduled') {
                throw ValidationException::withMessages([
                    'ride' => 'Only scheduled rides can be started.',
                ]);
            }

            if ($ride->departure_at->isFuture()) {
                throw ValidationException::withMessages([
                    'ride' => 'You cannot start this ride before its departure time.',
                ]);
            }

            // Resolve all pending booking requests.
            if ($ride->bookings()->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages([
                    'ride' => 'Please confirm or reject all pending bookings before starting the ride.',
                ]);
            }

            $ride->update([
                'status' => 'started',
                'started_at' => now(),
            ]);
        });

        return redirect()
            ->route('rides.index')
            ->with('success', 'Your ride has started successfully.');
    }


    /**
     * Check whether the saved address contains the requested address/locality.
     */
    private function addressMatches(string $savedAddress, string $search, string $locality): bool
    {
        $saved = mb_strtolower($savedAddress);
        $search = mb_strtolower(trim($search));
        $locality = mb_strtolower(trim($locality));

        return ($search !== '' && str_contains($saved, $search))
            || ($locality !== '' && str_contains($saved, $locality));
    }

    /**
     * Retrieve stored route geometry. For older rides created before geometry
     * persistence was added, reconstruct a route from saved endpoint coordinates
     * and persist the best distance-matching OSRM route for future searches.
     */
    private function getRideRouteGeometry(Ride $ride): ?array
    {
        $stored = $ride->route_geometry;

        if (
            is_array($stored) &&
            ($stored['type'] ?? null) === 'LineString' &&
            !empty($stored['coordinates']) &&
            is_array($stored['coordinates'])
        ) {
            return $stored;
        }

        if (
            $ride->origin_latitude === null ||
            $ride->origin_longitude === null ||
            $ride->destination_latitude === null ||
            $ride->destination_longitude === null
        ) {
            return null;
        }

        $cacheKey = 'campusride:legacy-route-geometry:' . $ride->id;

        return Cache::remember($cacheKey, now()->addHours(12), function () use ($ride) {
            $coordinates = sprintf(
                '%.7F,%.7F;%.7F,%.7F',
                (float) $ride->origin_longitude,
                (float) $ride->origin_latitude,
                (float) $ride->destination_longitude,
                (float) $ride->destination_latitude
            );

            try {
                $response = Http::acceptJson()
                    ->timeout(10)
                    ->get('https://router.project-osrm.org/route/v1/driving/' . $coordinates, [
                        'overview' => 'full',
                        'geometries' => 'geojson',
                        'alternatives' => '2',
                        'steps' => 'false',
                    ]);
            } catch (ConnectionException $exception) {
                return null;
            }

            if (!$response->successful()) {
                return null;
            }

            $routes = $response->json('routes', []);

            if (!is_array($routes) || count($routes) === 0) {
                return null;
            }

            // Legacy rows did not retain the selected alternative index.
            // Choose the route whose distance most closely matches the stored
            // ride distance; this is a reconstruction, not proof of the exact
            // alternative originally selected by the driver.
            $targetMeters = (float) $ride->distance_km * 1000;

            usort($routes, function ($a, $b) use ($targetMeters) {
                return abs((float) ($a['distance'] ?? PHP_FLOAT_MAX) - $targetMeters)
                    <=> abs((float) ($b['distance'] ?? PHP_FLOAT_MAX) - $targetMeters);
            });

            $geometry = $routes[0]['geometry'] ?? null;

            if (
                !is_array($geometry) ||
                ($geometry['type'] ?? null) !== 'LineString' ||
                empty($geometry['coordinates']) ||
                !is_array($geometry['coordinates'])
            ) {
                return null;
            }

            $ride->forceFill(['route_geometry' => $geometry])->save();

            return $geometry;
        });
    }

    /**
     * Project a point onto a GeoJSON route polyline.
     * Returns perpendicular distance and progress along the route in kilometres.
     */
    private function projectPointOntoRoute(float $latitude, float $longitude, array $coordinates): array
    {
        $bestDistance = PHP_FLOAT_MAX;
        $bestProgress = 0.0;
        $progressBeforeSegment = 0.0;

        for ($i = 0, $count = count($coordinates) - 1; $i < $count; $i++) {
            $a = $coordinates[$i];
            $b = $coordinates[$i + 1];

            if (!isset($a[0], $a[1], $b[0], $b[1])) {
                continue;
            }

            $segmentLength = $this->haversineKm(
                (float) $a[1],
                (float) $a[0],
                (float) $b[1],
                (float) $b[0]
            );

            $meanLatitude = deg2rad(($latitude + (float) $a[1] + (float) $b[1]) / 3);
            $scaleX = 111.320 * cos($meanLatitude);
            $scaleY = 110.574;

            $ax = ((float) $a[0] - $longitude) * $scaleX;
            $ay = ((float) $a[1] - $latitude) * $scaleY;
            $bx = ((float) $b[0] - $longitude) * $scaleX;
            $by = ((float) $b[1] - $latitude) * $scaleY;

            $dx = $bx - $ax;
            $dy = $by - $ay;
            $lengthSquared = ($dx * $dx) + ($dy * $dy);

            $t = $lengthSquared > 0
                ? max(0.0, min(1.0, - (($ax * $dx) + ($ay * $dy)) / $lengthSquared))
                : 0.0;

            $projectedX = $ax + ($t * $dx);
            $projectedY = $ay + ($t * $dy);
            $distance = sqrt(($projectedX * $projectedX) + ($projectedY * $projectedY));

            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $bestProgress = $progressBeforeSegment + ($segmentLength * $t);
            }

            $progressBeforeSegment += $segmentLength;
        }

        return [
            'distance_km' => $bestDistance,
            'progress_km' => $bestProgress,
        ];
    }

    private function polylineLengthKm(array $coordinates): float
    {
        $total = 0.0;

        for ($i = 0, $count = count($coordinates) - 1; $i < $count; $i++) {
            if (!isset($coordinates[$i][0], $coordinates[$i][1], $coordinates[$i + 1][0], $coordinates[$i + 1][1])) {
                continue;
            }

            $total += $this->haversineKm(
                (float) $coordinates[$i][1],
                (float) $coordinates[$i][0],
                (float) $coordinates[$i + 1][1],
                (float) $coordinates[$i + 1][0]
            );
        }

        return $total;
    }

    private function haversineKm(
        float $latitudeA,
        float $longitudeA,
        float $latitudeB,
        float $longitudeB
    ): float {
        $earthRadiusKm = 6371.0088;
        $latDelta = deg2rad($latitudeB - $latitudeA);
        $lonDelta = deg2rad($longitudeB - $longitudeA);

        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($latitudeA))
            * cos(deg2rad($latitudeB))
            * sin($lonDelta / 2) ** 2;

        return 2 * $earthRadiusKm * asin(min(1.0, sqrt($a)));
    }

    /**
     * Ask OSRM for the ordered road itinerary:
     * driver origin -> passenger pickup -> passenger drop-off -> driver destination.
     * The detour is itinerary distance minus the driver's stored route distance.
     */
    private function calculateDrivingDetourKm(
        Ride $ride,
        array $passengerPickup,
        array $passengerDestination
    ): ?float {
        $waypoints = [
            [(float) $ride->origin_longitude, (float) $ride->origin_latitude],
            [$passengerPickup['lon'], $passengerPickup['lat']],
            [$passengerDestination['lon'], $passengerDestination['lat']],
            [(float) $ride->destination_longitude, (float) $ride->destination_latitude],
        ];

        // Remove consecutive duplicate/near-identical waypoints.
        $ordered = [];

        foreach ($waypoints as $point) {
            $last = end($ordered);

            if (
                $last === false ||
                $this->haversineKm($last[1], $last[0], $point[1], $point[0]) > 0.03
            ) {
                $ordered[] = $point;
            }
        }

        if (count($ordered) < 2) {
            return 0.0;
        }

        $coordinateString = implode(';', array_map(
            static fn($point) => sprintf('%.7F,%.7F', $point[0], $point[1]),
            $ordered
        ));

        $cacheKey = 'campusride:detour:' . sha1(
            $ride->id . ':' . $coordinateString
        );

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($coordinateString, $ride) {
            try {
                $response = Http::acceptJson()
                    ->timeout(10)
                    ->get('https://router.project-osrm.org/route/v1/driving/' . $coordinateString, [
                        'overview' => 'false',
                        'steps' => 'false',
                    ]);
            } catch (ConnectionException $exception) {
                return null;
            }

            if (!$response->successful() || $response->json('code') !== 'Ok') {
                return null;
            }

            $itineraryMeters = $response->json('routes.0.distance');

            if (!is_numeric($itineraryMeters)) {
                return null;
            }

            $itineraryKm = ((float) $itineraryMeters) / 1000;
            $originalKm = (float) $ride->distance_km;

            return round(max(0.0, $itineraryKm - $originalKm), 3);
        });
    }

    /**
     * Return the first non-empty comma-separated component of a geocoded address.
     */
    private function firstAddressComponent(string $address): string
    {
        $parts = array_filter(
            array_map('trim', explode(',', $address)),
            static fn($part) => $part !== ''
        );

        return (string) (array_values($parts)[0] ?? '');
    }


    /**
     * Show the ride creation form.
     */
    public function create(): View
    {
        $vehicles = auth()->user()
            ->vehicles()
            ->orderBy('registration_number')
            ->get();

        return view('rides.create', compact('vehicles'));
    }

    /**
     * Retrieve available OSRM routes.
     *
     * The browser submits only the selected route index.
     * Route distances are always calculated again on the server.
     */
    private function calculateRoutes(
        float $originLatitude,
        float $originLongitude,
        float $destinationLatitude,
        float $destinationLongitude
    ): array {
        $coordinates = sprintf(
            '%.7F,%.7F;%.7F,%.7F',
            $originLongitude,
            $originLatitude,
            $destinationLongitude,
            $destinationLatitude
        );

        $url = 'https://router.project-osrm.org/route/v1/driving/'
            . $coordinates;

        try {
            $response = Http::acceptJson()
                ->timeout(15)
                ->get($url, [
                    'overview' => 'false',
                    'alternatives' => '2',
                    'steps' => 'false',
                ]);
        } catch (ConnectionException $exception) {
            throw ValidationException::withMessages([
                'destination' => 'The route service is temporarily unavailable. Please try again.',
            ]);
        }

        if (!$response->successful()) {
            throw ValidationException::withMessages([
                'destination' => 'Unable to calculate this route. Please select different locations.',
            ]);
        }

        $data = $response->json();

        if (
            ($data['code'] ?? null) !== 'Ok' ||
            empty($data['routes']) ||
            !is_array($data['routes'])
        ) {
            throw ValidationException::withMessages([
                'destination' => 'No driving route was found between these locations.',
            ]);
        }

        return $data['routes'];
    }

    /**
     * Store a newly created ride.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id' => [
                'required',
                'integer',
            ],

            'origin' => [
                'required',
                'string',
                'max:255',
            ],

            'destination' => [
                'required',
                'string',
                'max:255',
                'different:origin',
            ],

            'origin_latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'origin_longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'destination_latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'destination_longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'selected_route_index' => [
                'required',
                'integer',
                'between:0,2',
            ],

            'departure_at' => [
                'required',
                'date',
                'after:now',
            ],

            'seats_offered' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],

            'cost_per_km' => [
                'required',
                'numeric',
                'gt:0',
                'max:99999.99',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        // Calculate available routes on the server.
        $routes = $this->calculateRoutes(
            (float) $validated['origin_latitude'],
            (float) $validated['origin_longitude'],
            (float) $validated['destination_latitude'],
            (float) $validated['destination_longitude']
        );

        $selectedRouteIndex = (int) $validated['selected_route_index'];

        // Do not accept an index that OSRM did not return.
        if (!isset($routes[$selectedRouteIndex]['distance'])) {
            throw ValidationException::withMessages([
                'destination' => 'Your selected route is no longer available. Please select a route again.',
            ]);
        }

        // OSRM returns metres. Store kilometres to three decimals.
        $distanceKm = round(
            ((float) $routes[$selectedRouteIndex]['distance']) / 1000,
            3
        );

        if ($distanceKm <= 0) {
            throw ValidationException::withMessages([
                'destination' => 'The calculated route distance is invalid.',
            ]);
        }

        $costPerKm = round((float) $validated['cost_per_km'], 2);

        $totalCost = round(
            $distanceKm * $costPerKm,
            2
        );

        if ($totalCost > 99999999.99) {
            throw ValidationException::withMessages([
                'cost_per_km' => 'The calculated trip cost exceeds the supported limit.',
            ]);
        }

        DB::transaction(function () use (
            $request,
            $validated,
            $distanceKm,
            $costPerKm,
            $totalCost
        ) {
            // Verify that the selected vehicle belongs to this student.
            $vehicle = $request->user()
                ->vehicles()
                ->whereKey($validated['vehicle_id'])
                ->lockForUpdate()
                ->first();

            if (!$vehicle) {
                throw ValidationException::withMessages([
                    'vehicle_id' => 'Please select one of your registered vehicles.',
                ]);
            }

            if (
                (int) $validated['seats_offered'] >
                (int) $vehicle->seat_capacity
            ) {
                throw ValidationException::withMessages([
                    'seats_offered' => 'Available seats cannot exceed your vehicle passenger capacity of '
                        . $vehicle->seat_capacity . '.',
                ]);
            }

            // Retain the legacy field for existing application compatibility.
            $costPerSeat = round(
                $totalCost / (int) $validated['seats_offered'],
                2
            );

            $request->user()->rides()->create([
                'vehicle_id' => $vehicle->id,

                'origin' => trim($validated['origin']),
                'destination' => trim($validated['destination']),

                'origin_latitude' => $validated['origin_latitude'],
                'origin_longitude' => $validated['origin_longitude'],
                'destination_latitude' => $validated['destination_latitude'],
                'destination_longitude' => $validated['destination_longitude'],

                'distance_km' => $distanceKm,
                'cost_per_km' => $costPerKm,

                'departure_at' => $validated['departure_at'],
                'seats_offered' => (int) $validated['seats_offered'],

                'total_cost' => $totalCost,
                'cost_per_seat' => $costPerSeat,

                'notes' => $validated['notes'] ?? null,
                'status' => 'scheduled',
            ]);
        });

        return redirect()
            ->route('rides.index')
            ->with('success', 'Your ride has been published successfully.');
    }

    /**
     * Mark a started ride as completed.
     */
    public function complete(Ride $ride): RedirectResponse
    {
        DB::transaction(function () use ($ride) {

            // Lock the ride to prevent simultaneous status changes.
            $ride = Ride::query()
                ->lockForUpdate()
                ->findOrFail($ride->id);

            // Only the driver who created the ride can complete it.
            if ($ride->driver_id !== auth()->id()) {
                abort(403, 'You are not authorised to complete this ride.');
            }

            // A ride must be started before it can be completed.
            if ($ride->status !== 'started') {
                throw ValidationException::withMessages([
                    'ride' => 'Only started rides can be marked as completed.',
                ]);
            }

            // Record the completion timestamp and update the ride status.
            $ride->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
        });

        return redirect()
            ->route('rides.index')
            ->with('success', 'Your ride has been completed successfully.');
    }
}
