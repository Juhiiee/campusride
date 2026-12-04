@extends('layouts.app')

@section('title', 'Find a Ride | CampusRide')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #find-ride-map {
            position: relative;
            width: 100%;
            height: 320px;
            min-height: 320px;
            overflow: hidden;
            isolation: isolate;
            z-index: 0;
            border: 1px solid #D6CFC0;
            border-radius: 12px;
            background: #e9e7df;
        }

        #find-ride-map .leaflet-tile,
        #find-ride-map img.leaflet-tile,
        #find-ride-map .leaflet-marker-icon,
        #find-ride-map .leaflet-marker-shadow {
            max-width: none !important;
            max-height: none !important;
        }

        #find-ride-map .leaflet-pane,
        #find-ride-map .leaflet-tile,
        #find-ride-map .leaflet-marker-icon,
        #find-ride-map .leaflet-marker-shadow {
            position: absolute;
        }

        #find-ride-map .leaflet-container {
            outline: 0;
        }

        @media (max-width: 767px) {
            #find-ride-map {
                height: 260px;
                min-height: 260px;
            }
        }
    </style>
@endpush

@section('content')
    <main class="mx-auto max-w-7xl px-5 py-6">

        {{-- Compact Page Header --}}
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="mb-1 text-xs font-semibold tracking-wide text-[#606C38]">
                    PASSENGER PORTAL
                </p>
                <h1 class="text-2xl font-bold text-[#283618]">
                    Find a Ride
                </h1>
                <p class="mt-1 text-sm text-[#727665]">
                    Find and request rides with fellow Saurashtra University students.
                </p>
            </div>
        </div>

        {{-- Feedback Messages --}}
        @if (session('success'))
            <div class="mb-4 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-red-700">
                <p class="mb-1 font-semibold">Please correct the following:</p>
                <ul class="list-disc space-y-1 pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Search and Map: compact two-column layout --}}
        <section class="mb-6 rounded-2xl border border-[#D6CFC0] bg-white p-4 shadow-sm">
            <div class="mb-3">
                <h2 class="text-base font-bold text-[#283618]">
                    Search available rides
                </h2>
                <p class="mt-1 text-xs text-[#858978]">
                    Enter your journey and preview the locations on the map.
                </p>
            </div>

            <form action="{{ route('rides.search') }}#available-rides" method="GET" id="find-ride-search-form">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:items-start">

                    <div class="space-y-3">
                        <div class="relative">
                            <label for="pickup" class="mb-1.5 block text-sm font-semibold text-[#283618]">
                                Pickup location
                            </label>
                            <input type="text" id="pickup" name="pickup" value="{{ $pickup }}"
                                placeholder="Search pickup location..." maxlength="255" autocomplete="off"
                                class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2.5 text-sm text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]">
                            <div id="pickup-suggestions"
                                class="absolute left-0 right-0 top-full z-[1000] mt-1 hidden max-h-52 overflow-y-auto rounded-lg border border-[#D6CFC0] bg-white shadow-lg">
                            </div>
                            <input type="hidden" id="pickup_latitude" name="pickup_latitude"
                                value="{{ request('pickup_latitude') }}">
                            <input type="hidden" id="pickup_longitude" name="pickup_longitude"
                                value="{{ request('pickup_longitude') }}">
                            <button type="button" id="choose-pickup-on-map"
                                class="mt-1.5 text-xs font-semibold text-[#606C38] underline underline-offset-2">
                                Choose pickup on map
                            </button>
                            <p id="pickup-location-status" class="mt-1 text-xs text-[#858978]">Search and select a
                                suggestion, or choose a point on the map.</p>
                        </div>

                        <div class="relative">
                            <label for="destination" class="mb-1.5 block text-sm font-semibold text-[#283618]">
                                Destination
                            </label>
                            <input type="text" id="destination" name="destination" value="{{ $destination }}"
                                placeholder="Search destination..." maxlength="255" autocomplete="off"
                                class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2.5 text-sm text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]">
                            <div id="destination-suggestions"
                                class="absolute left-0 right-0 top-full z-[1000] mt-1 hidden max-h-52 overflow-y-auto rounded-lg border border-[#D6CFC0] bg-white shadow-lg">
                            </div>
                            <input type="hidden" id="destination_latitude" name="destination_latitude"
                                value="{{ request('destination_latitude') }}">
                            <input type="hidden" id="destination_longitude" name="destination_longitude"
                                value="{{ request('destination_longitude') }}">
                            <button type="button" id="choose-destination-on-map"
                                class="mt-1.5 text-xs font-semibold text-[#606C38] underline underline-offset-2">
                                Choose destination on map
                            </button>
                            <p id="destination-location-status" class="mt-1 text-xs text-[#858978]">Search and select a
                                suggestion, or choose a point on the map.</p>
                        </div>

                        <div>
                            <label for="departure_date" class="mb-1.5 block text-sm font-semibold text-[#283618]">
                                Departure date
                            </label>
                            <input type="date" id="departure_date" name="departure_date" value="{{ $departureDate }}"
                                min="{{ now()->toDateString() }}"
                                class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2.5 text-sm text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]">
                        </div>

                        <div class="flex flex-wrap gap-2 pt-1">
                            <button type="submit"
                                class="rounded-lg bg-[#606C38] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#48552A]">
                                Search Rides
                            </button>
                            <a href="{{ route('rides.search') }}"
                                class="rounded-lg border border-[#D6CFC0] px-5 py-2.5 text-center text-sm font-semibold text-[#48552A] transition hover:bg-[#F7F5EB]">
                                Clear Filters
                            </a>
                        </div>

                        <p class="text-xs leading-5 text-[#858978]">
                            You can choose locations by typing or directly on the map. Nearby rides are checked against the
                            driver's driving route and a maximum 3 km additional driving distance.
                        </p>
                    </div>

                    <div class="min-w-0">
                        <div class="mb-2 flex items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-[#283618]">Journey map</h3>
                                <p class="text-xs text-[#858978]">Preview your pickup and destination.</p>
                            </div>
                            <button type="button" id="preview-find-route"
                                class="shrink-0 rounded-lg border border-[#D6CFC0] bg-[#F7F5EB] px-3 py-2 text-xs font-semibold text-[#48552A] transition hover:bg-[#E9EEDC]">
                                Preview route
                            </button>
                        </div>

                        <div id="find-ride-map" aria-label="Map preview of pickup and destination"></div>

                        <div id="find-route-status" class="mt-2 min-h-5 text-xs text-[#727665]" aria-live="polite">
                            Select pickup and destination by search or map; the route will appear automatically.
                        </div>
                    </div>

                </div>
            </form>
        </section>

        {{-- Search Results Header --}}
        <div id="available-rides" class="mb-4 scroll-mt-24 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-[#283618]">
                    Available Rides
                </h2>

                <p class="mt-1 text-sm text-[#858978]">
                    Choose a ride that matches your journey.
                </p>
            </div>

            <span class="rounded-full bg-white px-4 py-2 text-sm font-medium text-[#727665] ring-1 ring-[#D6CFC0]">
                {{ $rides->total() }}
                {{ $rides->total() === 1 ? 'ride' : 'rides' }} found
            </span>
        </div>

        {{-- Ride Results --}}
        @if ($rides->isEmpty())

            <section class="rounded-2xl border border-[#D6CFC0] bg-white p-10 text-center shadow-sm">
                <div class="mb-5 text-5xl">🔍</div>

                <h2 class="mb-2 text-xl font-bold text-[#283618]">
                    No rides found
                </h2>

                <p class="mb-6 text-[#727665]">
                    We couldn't find any scheduled rides matching your search.
                    Try changing your filters or view all available rides.
                </p>

                <a href="{{ route('rides.search') }}"
                    class="inline-block rounded-xl bg-[#606C38] px-6 py-3 font-semibold text-white transition hover:bg-[#48552A]">
                    View All Available Rides
                </a>
            </section>
        @else
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

                @foreach ($rides as $ride)
                    @php
                        $confirmedSeats = (int) ($ride->confirmed_seats ?? 0);

                        $availableSeats = max(0, (int) $ride->seats_offered - $confirmedSeats);
                    @endphp

                    <article class="flex flex-col rounded-2xl border border-[#D6CFC0] bg-white p-6 shadow-sm">

                        {{-- Route and Status --}}
                        <div class="mb-5 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-green-800">
                                        Scheduled
                                    </span>

                                    @if (($ride->match_type ?? 'direct') === 'nearby')
                                        <span
                                            class="inline-flex rounded-full bg-[#E9EEDC] px-3 py-1 text-xs font-semibold text-[#48552A]">
                                            Nearby route · +{{ number_format((float) $ride->detour_km, 2) }} km detour
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex rounded-full bg-[#F7F5EB] px-3 py-1 text-xs font-semibold text-[#606C38]">
                                            Direct match
                                        </span>
                                    @endif
                                </div>

                                <h3 class="mt-3 break-words text-lg font-bold leading-snug text-[#283618]">
                                    {{ $ride->origin }}
                                    <span class="text-[#606C38]">→</span>
                                    {{ $ride->destination }}
                                </h3>
                            </div>

                            <span class="whitespace-nowrap rounded-full bg-[#F7F5EB] px-3 py-1 text-xs text-[#727665]">
                                Ride #{{ $ride->id }}
                            </span>
                        </div>

                        {{-- Driver Information --}}
                        <div class="mb-5 rounded-xl bg-[#F7F5EB] p-4">
                            <p class="mb-1 text-xs font-medium uppercase tracking-wide text-[#858978]">
                                Driver
                            </p>

                            <p class="font-semibold text-[#283618]">
                                {{ $ride->driver->name ?? 'Student driver' }}
                            </p>

                            <p class="mt-1 text-sm text-[#727665]">
                                Vehicle:
                                {{ $ride->vehicle->registration_number ?? 'N/A' }}
                            </p>
                        </div>

                        {{-- Ride Details --}}
                        <div class="space-y-4 text-sm">

                            <div class="flex justify-between gap-4">
                                <span class="text-[#858978]">Departure</span>

                                <span class="text-right font-medium text-[#283618]">
                                    {{ $ride->departure_at->format('d M Y, h:i A') }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-[#858978]">Route distance</span>

                                <span class="font-medium text-[#283618]">
                                    {{ number_format((float) $ride->distance_km, 3) }} km
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-[#858978]">Cost per kilometre</span>

                                <span class="font-medium text-[#283618]">
                                    ₹{{ number_format((float) $ride->cost_per_km, 2) }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-[#858978]">Available passenger seats</span>

                                <span class="font-semibold {{ $availableSeats > 0 ? 'text-green-700' : 'text-red-700' }}">
                                    {{ $availableSeats }}
                                </span>
                            </div>

                            {{-- Total Trip Cost --}}
                            <div class="mt-2 border-t border-[#D6CFC0] pt-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-[#283618]">
                                            Estimated total trip cost
                                        </p>

                                        <p class="mt-1 text-xs text-[#858978]">
                                            Shared expense estimate for the whole trip
                                        </p>
                                    </div>

                                    <span class="whitespace-nowrap text-xl font-bold text-[#606C38]">
                                        ₹{{ number_format((float) $ride->total_cost, 2) }}
                                    </span>
                                </div>

                                <p class="mt-3 text-xs leading-5 text-[#858978]">
                                    This is not an individual passenger fare.
                                    Your estimated contribution depends on the confirmed participants and seats.
                                </p>
                            </div>

                        </div>

                        {{-- Additional Information --}}
                        @if ($ride->notes)
                            <div class="mt-5 border-t border-[#D6CFC0] pt-4">
                                <p class="mb-2 text-xs font-semibold text-[#858978]">
                                    Additional Information
                                </p>

                                <p class="text-sm leading-6 text-[#727665]">
                                    {{ $ride->notes }}
                                </p>
                            </div>
                        @endif

                        {{-- Booking Request --}}
                        <form action="{{ route('bookings.store', $ride) }}" method="POST"
                            class="mt-auto border-t border-[#D6CFC0] pt-5 mt-6">
                            @csrf

                            {{-- Passenger-specific journey details saved with this booking. --}}
                            <input type="hidden" name="pickup_location"
                                value="{{ old('pickup_location', $pickup ?? request('pickup')) }}">
                            <input type="hidden" name="pickup_latitude"
                                value="{{ old('pickup_latitude', request('pickup_latitude')) }}">
                            <input type="hidden" name="pickup_longitude"
                                value="{{ old('pickup_longitude', request('pickup_longitude')) }}">
                            <input type="hidden" name="dropoff_location"
                                value="{{ old('dropoff_location', $destination ?? request('destination')) }}">
                            <input type="hidden" name="dropoff_latitude"
                                value="{{ old('dropoff_latitude', request('destination_latitude')) }}">
                            <input type="hidden" name="dropoff_longitude"
                                value="{{ old('dropoff_longitude', request('destination_longitude')) }}">

                            <div class="mb-4 rounded-xl border border-[#E0DDCF] bg-[#F7F5EB] p-3">
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#858978]">
                                    Your requested journey
                                </p>
                                <p class="text-sm text-[#283618]">
                                    <span class="font-semibold">Pickup:</span>
                                    {{ $pickup ?: 'Not selected' }}
                                </p>
                                <p class="mt-1 text-sm text-[#283618]">
                                    <span class="font-semibold">Drop-off:</span>
                                    {{ $destination ?: 'Not selected' }}
                                </p>
                            </div>

                            <label for="seats-{{ $ride->id }}"
                                class="mb-2 block text-sm font-semibold text-[#283618]">
                                Number of seats
                            </label>

                            <div class="flex gap-3">
                                <input type="number" id="seats-{{ $ride->id }}" name="seats_requested"
                                    value="{{ old('seats_requested', 1) }}" min="1" max="{{ $availableSeats }}"
                                    required
                                    class="w-24 rounded-xl border border-[#D6CFC0] p-3 text-sm text-[#283618] outline-none focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]"
                                    @disabled($availableSeats < 1)>

                                <button type="submit"
                                    class="flex-1 rounded-xl bg-[#606C38] px-4 py-3 font-semibold text-white transition hover:bg-[#48552A] disabled:cursor-not-allowed disabled:opacity-50"
                                    @disabled($availableSeats < 1)>
                                    {{ $availableSeats > 0 ? 'Request Booking' : 'No Seats Available' }}
                                </button>
                            </div>

                            <p class="mt-3 text-xs leading-5 text-[#858978]">
                                Your booking will remain pending until the driver confirms it.
                            </p>
                        </form>

                    </article>
                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $rides->links() }}
            </div>

        @endif

    </main>

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const mapElement = document.getElementById('find-ride-map');
                const form = document.getElementById('find-ride-search-form');
                const previewButton = document.getElementById('preview-find-route');
                const statusElement = document.getElementById('find-route-status');

                const fields = {
                    pickup: {
                        input: document.getElementById('pickup'),
                        latitude: document.getElementById('pickup_latitude'),
                        longitude: document.getElementById('pickup_longitude'),
                        suggestions: document.getElementById('pickup-suggestions'),
                        status: document.getElementById('pickup-location-status'),
                        chooseButton: document.getElementById('choose-pickup-on-map'),
                        marker: null,
                        timer: null,
                        controller: null,
                        selected: null
                    },
                    destination: {
                        input: document.getElementById('destination'),
                        latitude: document.getElementById('destination_latitude'),
                        longitude: document.getElementById('destination_longitude'),
                        suggestions: document.getElementById('destination-suggestions'),
                        status: document.getElementById('destination-location-status'),
                        chooseButton: document.getElementById('choose-destination-on-map'),
                        marker: null,
                        timer: null,
                        controller: null,
                        selected: null
                    }
                };

                if (!mapElement || typeof L === 'undefined') {
                    statusElement.textContent = 'The map library could not be loaded. Please refresh the page.';
                    return;
                }

                const map = L.map(mapElement, {
                    scrollWheelZoom: true
                }).setView([22.3039, 70.8022], 12);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                let routeLayer = null;
                let activeMapField = null;
                let reverseRequestController = null;

                function setStatus(message, isError = false) {
                    statusElement.textContent = message;
                    statusElement.className = 'mt-2 min-h-5 text-xs ' +
                        (isError ? 'text-red-700' : 'text-[#727665]');
                }

                function clearSuggestions(field) {
                    field.suggestions.innerHTML = '';
                    field.suggestions.classList.add('hidden');
                }

                function clearRoute() {
                    if (routeLayer) {
                        map.removeLayer(routeLayer);
                        routeLayer = null;
                    }
                }

                function setFieldLocation(name, location, sourceLabel) {
                    const field = fields[name];

                    field.selected = {
                        lat: Number(location.lat),
                        lon: Number(location.lon),
                        label: location.label || sourceLabel
                    };

                    field.input.value = field.selected.label;
                    field.latitude.value = field.selected.lat;
                    field.longitude.value = field.selected.lon;

                    if (field.marker) {
                        map.removeLayer(field.marker);
                    }

                    field.marker = L.marker([field.selected.lat, field.selected.lon])
                        .addTo(map)
                        .bindPopup((name === 'pickup' ? 'Pickup: ' : 'Destination: ') + field.selected.label);

                    field.status.textContent = 'Location selected.';
                    clearSuggestions(field);
                    clearRoute();

                    const selectedPoints = Object.values(fields)
                        .filter(item => item.selected)
                        .map(item => [item.selected.lat, item.selected.lon]);

                    if (selectedPoints.length === 1) {
                        map.setView(selectedPoints[0], 15);
                    } else if (selectedPoints.length === 2) {
                        map.fitBounds(L.latLngBounds(selectedPoints), {
                            padding: [30, 30]
                        });
                        setStatus('Both locations selected. Calculating your route...');

                        // Automatically draw the route after the user selects both locations.
                        // Internal coordinate restoration/resolution does not trigger this.
                        if (sourceLabel === 'map' || sourceLabel === 'suggestion') {
                            previewRoute();
                        }
                    }
                }

                function invalidateField(name) {
                    const field = fields[name];
                    field.selected = null;
                    field.latitude.value = '';
                    field.longitude.value = '';

                    if (field.marker) {
                        map.removeLayer(field.marker);
                        field.marker = null;
                    }

                    clearRoute();
                }

                function showSuggestions(name, features) {
                    const field = fields[name];
                    field.suggestions.innerHTML = '';

                    if (!features.length) {
                        field.status.textContent = 'No matching locations found. Try a more specific search.';
                        clearSuggestions(field);
                        return;
                    }

                    features.forEach(feature => {
                        const coordinates = feature.geometry.coordinates;
                        const properties = feature.properties || {};
                        const label = [
                            properties.name,
                            properties.street,
                            properties.city,
                            properties.state,
                            properties.country
                        ].filter((value, index, array) => value && array.indexOf(value) === index).join(
                            ', ');

                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className =
                            'block w-full border-b border-[#E0DDCF] px-3 py-2.5 text-left text-xs text-[#283618] last:border-b-0 hover:bg-[#F7F5EB]';
                        button.textContent = label || properties.label || 'Selected location';

                        button.addEventListener('click', function() {
                            setFieldLocation(name, {
                                lat: coordinates[1],
                                lon: coordinates[0],
                                label: button.textContent
                            }, 'suggestion');
                        });

                        field.suggestions.appendChild(button);
                    });

                    field.suggestions.classList.remove('hidden');
                    field.status.textContent = 'Choose the correct location from the suggestions.';
                }

                async function searchLocations(name, query) {
                    const field = fields[name];

                    if (field.controller) {
                        field.controller.abort();
                    }

                    const controller = new AbortController();
                    field.controller = controller;
                    field.status.textContent = 'Searching locations...';

                    try {
                        const url = new URL('https://photon.komoot.io/api/');
                        url.searchParams.set('q', query);
                        url.searchParams.set('limit', '7');
                        url.searchParams.set('lang', 'en');
                        url.searchParams.set('lat', '22.3039');
                        url.searchParams.set('lon', '70.8022');
                        url.searchParams.set('zoom', '11');
                        url.searchParams.set('location_bias_scale', '0.2');
                        url.searchParams.set('countrycode', 'IN');
                        url.searchParams.set('bbox', '70.0,21.5,71.5,23.0');

                        const response = await fetch(url, {
                            headers: {
                                'Accept': 'application/json'
                            },
                            signal: controller.signal
                        });

                        if (!response.ok) {
                            throw new Error('Location search is temporarily unavailable.');
                        }

                        const data = await response.json();

                        if (field.controller !== controller) {
                            return;
                        }

                        showSuggestions(name, data.features || []);
                    } catch (error) {
                        if (error.name !== 'AbortError') {
                            field.status.textContent = error.message || 'Could not search locations.';
                        }
                    }
                }

                function enableMapSelection(name) {
                    activeMapField = name;

                    Object.entries(fields).forEach(([fieldName, field]) => {
                        const isActive = fieldName === name;
                        field.chooseButton.classList.toggle('rounded-md', isActive);
                        field.chooseButton.classList.toggle('bg-[#E9EEDC]', isActive);
                        field.chooseButton.classList.toggle('px-2', isActive);
                        field.chooseButton.classList.toggle('py-1', isActive);
                        field.chooseButton.textContent = isActive ?
                            'Click a point on the map...' :
                            'Choose ' + fieldName + ' on map';
                    });

                    setStatus('Map selection active: click the map to set your ' + name + '.');
                }

                async function reverseGeocode(lat, lon) {
                    if (reverseRequestController) {
                        reverseRequestController.abort();
                    }

                    const controller = new AbortController();
                    reverseRequestController = controller;

                    const url = new URL('https://nominatim.openstreetmap.org/reverse');
                    url.searchParams.set('lat', lat);
                    url.searchParams.set('lon', lon);
                    url.searchParams.set('format', 'jsonv2');
                    url.searchParams.set('zoom', '18');

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    });

                    if (!response.ok) {
                        throw new Error('Could not identify this map location. Please try again.');
                    }

                    const result = await response.json();

                    if (!result.display_name) {
                        throw new Error('No address was found at this map point.');
                    }

                    return result.display_name;
                }

                map.on('click', async function(event) {
                    if (!activeMapField) {
                        setStatus(
                            'Choose “Choose pickup on map” or “Choose destination on map” before clicking the map.'
                        );
                        return;
                    }

                    const selectedFieldName = activeMapField;
                    const selectedField = fields[selectedFieldName];
                    const lat = event.latlng.lat;
                    const lon = event.latlng.lng;

                    selectedField.status.textContent = 'Identifying selected map location...';
                    setStatus('Looking up the selected map point...');

                    try {
                        const label = await reverseGeocode(lat, lon);

                        if (activeMapField !== selectedFieldName) {
                            return;
                        }

                        setFieldLocation(selectedFieldName, {
                            lat,
                            lon,
                            label
                        }, 'map');
                        activeMapField = null;

                        Object.entries(fields).forEach(([fieldName, field]) => {
                            field.chooseButton.textContent = 'Choose ' + fieldName + ' on map';
                            field.chooseButton.classList.remove('rounded-md', 'bg-[#E9EEDC]',
                                'px-2', 'py-1');
                        });

                        setStatus(selectedFieldName === 'pickup' ?
                            'Pickup selected from the map. Now select your destination.' :
                            'Destination selected from the map.');
                    } catch (error) {
                        if (error.name !== 'AbortError') {
                            selectedField.status.textContent = error.message;
                            setStatus(error.message, true);
                        }
                    }
                });

                Object.entries(fields).forEach(([name, field]) => {
                    field.input.addEventListener('input', function() {
                        invalidateField(name);
                        clearSuggestions(field);

                        const query = field.input.value.trim();

                        if (query.length < 3) {
                            field.status.textContent = 'Type at least 3 characters to search.';
                            return;
                        }

                        clearTimeout(field.timer);
                        field.timer = setTimeout(() => searchLocations(name, query), 350);
                    });

                    field.chooseButton.addEventListener('click', function() {
                        enableMapSelection(name);
                    });

                    field.input.addEventListener('focus', function() {
                        if (field.input.value.trim().length >= 3 && !field.selected) {
                            searchLocations(name, field.input.value.trim());
                        }
                    });
                });

                async function resolveFieldLocation(name) {
                    const field = fields[name];

                    if (field.selected) {
                        return field.selected;
                    }

                    const query = field.input.value.trim();

                    if (!query) {
                        throw new Error('Please select both pickup and destination locations.');
                    }

                    const url = new URL('https://photon.komoot.io/api/');
                    url.searchParams.set('q', query);
                    url.searchParams.set('limit', '1');
                    url.searchParams.set('lang', 'en');
                    url.searchParams.set('lat', '22.3039');
                    url.searchParams.set('lon', '70.8022');
                    url.searchParams.set('countrycode', 'IN');

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    if (!response.ok) {
                        throw new Error('Could not find ' + name + ' location.');
                    }

                    const data = await response.json();
                    const feature = (data.features || [])[0];

                    if (!feature) {
                        throw new Error('Could not find ' + name +
                            '. Select a suggestion or choose it on the map.');
                    }

                    const coordinates = feature.geometry.coordinates;
                    const properties = feature.properties || {};
                    const label = [
                        properties.name,
                        properties.street,
                        properties.city,
                        properties.state,
                        properties.country
                    ].filter((value, index, array) => value && array.indexOf(value) === index).join(', ');

                    setFieldLocation(name, {
                        lat: coordinates[1],
                        lon: coordinates[0],
                        label: label || query
                    }, 'resolved');

                    return field.selected;
                }

                async function previewRoute() {
                    previewButton.disabled = true;
                    previewButton.textContent = 'Loading...';
                    setStatus('Calculating the route...');

                    try {
                        const pickup = await resolveFieldLocation('pickup');
                        const destination = await resolveFieldLocation('destination');

                        const routeUrl =
                            'https://router.project-osrm.org/route/v1/driving/' +
                            pickup.lon + ',' + pickup.lat + ';' +
                            destination.lon + ',' + destination.lat;

                        const response = await fetch(
                            routeUrl + '?overview=full&geometries=geojson&alternatives=false&steps=false'
                        );

                        if (!response.ok) {
                            throw new Error('The route service is temporarily unavailable.');
                        }

                        const data = await response.json();

                        if (data.code !== 'Ok' || !data.routes || !data.routes.length) {
                            throw new Error('No driving route was found between these locations.');
                        }

                        const route = data.routes[0];
                        const coordinates = route.geometry.coordinates.map(point => [point[1], point[0]]);

                        clearRoute();

                        routeLayer = L.polyline(coordinates, {
                            color: '#606C38',
                            weight: 5,
                            opacity: 0.85
                        }).addTo(map);

                        map.fitBounds(routeLayer.getBounds(), {
                            padding: [28, 28]
                        });

                        const distanceKm = (route.distance / 1000).toFixed(1);
                        const durationMinutes = Math.round(route.duration / 60);
                        const hours = Math.floor(durationMinutes / 60);
                        const minutes = durationMinutes % 60;
                        const durationText = hours > 0 ?
                            hours + ' hr ' + minutes + ' min' :
                            minutes + ' min';

                        setStatus('Preview route: ' + distanceKm + ' km · Approx. ' + durationText +
                            '. Route-based ride matching is a separate upcoming feature.');
                    } catch (error) {
                        setStatus(error.message || 'Unable to preview this route.', true);
                    } finally {
                        previewButton.disabled = false;
                        previewButton.textContent = 'Preview route';
                    }
                }

                previewButton.addEventListener('click', previewRoute);

                form.addEventListener('submit', function(event) {
                    const pickupChosen = fields.pickup.selected ||
                        (fields.pickup.latitude.value && fields.pickup.longitude.value);
                    const destinationChosen = fields.destination.selected ||
                        (fields.destination.latitude.value && fields.destination.longitude.value);

                    // Keep the existing text-filter search usable, but require a deliberate
                    // selection if the user has started interacting with map coordinates.
                    if ((fields.pickup.latitude.value && !pickupChosen) ||
                        (fields.destination.latitude.value && !destinationChosen)) {
                        event.preventDefault();
                        setStatus('Please reselect the changed location before searching.', true);
                    }
                });

                setTimeout(() => map.invalidateSize(), 250);

                // Restore coordinate-backed selections after a filtered page reload.
                ['pickup', 'destination'].forEach(name => {
                    const field = fields[name];
                    const lat = Number(field.latitude.value);
                    const lon = Number(field.longitude.value);

                    if (field.input.value.trim() && Number.isFinite(lat) && Number.isFinite(lon) && lat &&
                        lon) {
                        setFieldLocation(name, {
                            lat,
                            lon,
                            label: field.input.value.trim()
                        }, 'restored');
                    }
                });
            });
        </script>
    @endpush

@endsection
