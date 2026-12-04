@extends('layouts.app')

@section('title', 'Publish a Ride | CampusRide')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        /*
                 * Keep the map in its own containing block. These critical Leaflet
                 * rules also protect tile positioning if the CDN stylesheet is late
                 * or unavailable.
                 */
        #ride-map {
            position: relative;
            display: block;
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

        #ride-map.leaflet-container {
            position: relative;
            overflow: hidden;
            outline: 0;
        }

        #ride-map .leaflet-pane,
        #ride-map .leaflet-tile,
        #ride-map .leaflet-marker-icon,
        #ride-map .leaflet-marker-shadow {
            position: absolute;
            left: 0;
            top: 0;
        }

        #ride-map .leaflet-pane {
            z-index: 400;
        }

        #ride-map .leaflet-tile-pane {
            z-index: 200;
        }

        #ride-map .leaflet-overlay-pane {
            z-index: 400;
        }

        #ride-map .leaflet-shadow-pane {
            z-index: 500;
        }

        #ride-map .leaflet-marker-pane {
            z-index: 600;
        }

        #ride-map .leaflet-tooltip-pane {
            z-index: 650;
        }

        #ride-map .leaflet-popup-pane {
            z-index: 700;
        }

        #ride-map .leaflet-tile {
            max-width: none !important;
            max-height: none !important;
        }

        #ride-map img.leaflet-tile,
        #ride-map .leaflet-marker-icon,
        #ride-map .leaflet-marker-shadow {
            max-width: none !important;
            max-height: none !important;
        }

        #ride-map .leaflet-container img {
            max-width: none !important;
            max-height: none !important;
        }

        @media (max-width: 640px) {
            #ride-map {
                height: 260px;
                min-height: 260px;
            }
        }

        .suggestion-item {
            display: block;
            width: 100%;
            padding: 11px 14px;
            text-align: left;
            font-size: 14px;
            border-bottom: 1px solid #eee;
            background: white;
        }

        .suggestion-item:hover,
        .suggestion-item:focus {
            background: #F7F5EB;
        }

        .suggestion-list {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 1000;
            max-height: 220px;
            overflow-y: auto;
            border: 1px solid #D6CFC0;
            border-radius: 10px;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
    </style>
@endpush

@section('content')
    <main class="mx-auto max-w-7xl px-5 py-6 lg:py-7">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="mb-1 text-xs font-semibold tracking-wide text-[#606C38]">DRIVER PORTAL</p>
                <h1 class="text-2xl font-bold text-[#283618]">Publish a Ride</h1>
                <p class="mt-1 text-sm text-[#727665]">Share your journey with fellow Saurashtra University students.</p>
            </div>
            <a href="{{ route('rides.index') }}" class="text-sm font-semibold text-[#606C38] hover:underline">My rides</a>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                <p class="mb-1 font-semibold">Please correct the following:</p>
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="ride-form" action="{{ route('rides.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" id="selected_route_index" name="selected_route_index"
                value="{{ old('selected_route_index', '') }}">

            <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-2">
                <!-- LEFT: vehicle and journey inputs -->
                <div class="space-y-4">
                    <section class="rounded-xl border border-[#D6CFC0] bg-white p-4 shadow-sm">
                        <div class="mb-3 flex items-center justify-between gap-2">
                            <h2 class="text-base font-bold text-[#283618]">Vehicle details</h2>
                            @if ($vehicles->isEmpty())
                                <a href="{{ route('vehicles.create') }}"
                                    class="text-xs font-semibold text-[#606C38] underline">Register vehicle</a>
                            @endif
                        </div>
                        <label for="vehicle_id" class="mb-1.5 block text-sm font-medium text-[#283618]">Select your
                            vehicle</label>
                        <select id="vehicle_id" name="vehicle_id" required
                            class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2.5 text-sm text-[#283618] outline-none focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]">
                            <option value="">Choose a registered vehicle</option>
                            @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" data-capacity="{{ $vehicle->seat_capacity }}"
                                    {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->registration_number }} — {{ $vehicle->make }} {{ $vehicle->model }}
                                    ({{ $vehicle->vehicle_type }})
                                </option>
                            @endforeach
                        </select>
                        @if ($vehicles->isEmpty())
                            <p class="mt-2 text-xs text-red-600">You haven't registered a vehicle yet. Register one before
                                publishing a ride.</p>
                        @endif
                    </section>

                    <section class="rounded-xl border border-[#D6CFC0] bg-white p-4 shadow-sm">
                        <h2 class="mb-1 text-base font-bold text-[#283618]">Journey details</h2>
                        <p class="mb-3 text-xs text-[#727665]">Search and select both locations. The route will appear on
                            the map.</p>

                        <div class="relative mb-3">
                            <label for="origin" class="mb-1.5 block text-sm font-medium text-[#283618]">Pickup
                                location</label>
                            <input type="text" id="origin" name="origin" value="{{ old('origin') }}"
                                placeholder="Search pickup location..." autocomplete="off" required
                                class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2.5 text-sm text-[#283618] outline-none focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]">
                            <div id="origin-suggestions" class="suggestion-list hidden"></div>
                            <p id="origin-status" class="mt-1.5 text-xs text-[#858978]">Example: Panchayat Chowk, Rajkot</p>
                            <input type="hidden" id="origin_latitude" name="origin_latitude"
                                value="{{ old('origin_latitude') }}">
                            <input type="hidden" id="origin_longitude" name="origin_longitude"
                                value="{{ old('origin_longitude') }}">
                        </div>

                        <div class="relative">
                            <label for="destination"
                                class="mb-1.5 block text-sm font-medium text-[#283618]">Destination</label>
                            <input type="text" id="destination" name="destination" value="{{ old('destination') }}"
                                placeholder="Search destination..." autocomplete="off" required
                                class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2.5 text-sm text-[#283618] outline-none focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]">
                            <div id="destination-suggestions" class="suggestion-list hidden"></div>
                            <p id="destination-status" class="mt-1.5 text-xs text-[#858978]">Start typing to find your
                                destination.</p>
                            <input type="hidden" id="destination_latitude" name="destination_latitude"
                                value="{{ old('destination_latitude') }}">
                            <input type="hidden" id="destination_longitude" name="destination_longitude"
                                value="{{ old('destination_longitude') }}">
                        </div>
                    </section>

                    <section class="rounded-xl border border-[#D6CFC0] bg-white p-4 shadow-sm">
                        <h2 class="mb-3 text-base font-bold text-[#283618]">Departure and seats</h2>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label for="departure_at" class="mb-1.5 block text-sm font-medium text-[#283618]">Departure
                                    date and time</label>
                                <input type="datetime-local" id="departure_at" name="departure_at"
                                    value="{{ old('departure_at') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required
                                    class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2.5 text-sm text-[#283618] outline-none focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]">
                            </div>
                            <div>
                                <label for="seats_offered" class="mb-1.5 block text-sm font-medium text-[#283618]">Passenger
                                    seats</label>
                                <input type="number" id="seats_offered" name="seats_offered"
                                    value="{{ old('seats_offered', 1) }}" min="1" required
                                    class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2.5 text-sm text-[#283618] outline-none focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]">
                                <p id="capacity-message" class="mt-1.5 text-xs text-[#858978]">Select a vehicle to see its
                                    passenger capacity.</p>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- RIGHT: compact map and route details -->
                <section class="rounded-xl border border-[#D6CFC0] bg-white p-4 shadow-sm lg:sticky lg:top-4">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-bold text-[#283618]">Your route on the map</h2>
                            <p class="mt-0.5 text-xs text-[#727665]">Select pickup and destination to preview the route.
                            </p>
                        </div>
                        <span class="rounded-full bg-[#F7F5EB] px-2.5 py-1 text-xs font-medium text-[#606C38]">Map
                            preview</span>
                    </div>
                    <div class="mb-2 flex flex-wrap gap-2">
                        <button type="button" id="map-pickup-mode"
                            class="rounded-lg border border-[#D6CFC0] bg-white px-3 py-2 text-xs font-semibold text-[#48552A] transition hover:bg-[#F7F5EB]">
                            Choose pickup on map
                        </button>
                        <button type="button" id="map-destination-mode"
                            class="rounded-lg border border-[#D6CFC0] bg-white px-3 py-2 text-xs font-semibold text-[#48552A] transition hover:bg-[#F7F5EB]">
                            Choose destination on map
                        </button>
                        <span id="map-selection-status" class="self-center text-xs text-[#858978]" aria-live="polite">
                            Or click a button, then select a point on the map.
                        </span>
                    </div>

                    <div id="ride-map" class="border border-[#D6CFC0]"></div>

                    <div id="route-options" class="hidden mt-3">
                        <h3 class="mb-2 text-sm font-semibold text-[#283618]">Choose your preferred route</h3>
                        <div id="route-options-list" class="space-y-2"></div>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2 rounded-lg bg-[#F7F5EB] p-3">
                        <div>
                            <p class="text-xs text-[#727665]">Selected distance</p>
                            <p id="route-distance" class="text-sm font-semibold text-[#283618]">Not calculated</p>
                        </div>
                        <div>
                            <p class="text-xs text-[#727665]">Estimated time</p>
                            <p id="route-duration" class="text-sm font-semibold text-[#283618]">Not calculated</p>
                        </div>
                        <p id="route-status" class="col-span-2 text-xs text-[#858978]">Select both locations to calculate
                            your route.</p>
                    </div>

                    <div class="mt-3 rounded-lg border border-[#E0DDCF] p-3">
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <h3 class="text-sm font-semibold text-[#283618]">Cost estimate</h3>
                            <span class="text-xs text-[#858978]">Shared expense, not a fare</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="cost_per_km" class="mb-1 block text-xs font-medium text-[#283618]">Cost per km
                                    (₹)</label>
                                <input type="number" id="cost_per_km" name="cost_per_km"
                                    value="{{ old('cost_per_km', config('campusride.suggested_cost_per_km', 10)) }}"
                                    min="0.01" max="99999.99" step="0.01" required
                                    class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2 text-sm text-[#283618] outline-none focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]">
                            </div>
                            <div>
                                <p class="mb-1 text-xs font-medium text-[#283618]">Estimated total cost</p>
                                <p class="pt-1 text-xl font-bold text-[#606C38]">₹<span
                                        id="estimated-total-cost">0.00</span></p>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-[#858978]">Selected route distance × cost per kilometre. Final
                            allocation may change based on actual boarding.</p>
                        <span id="cost-distance" class="hidden">Not calculated</span>
                    </div>
                </section>
            </div>

            <section class="rounded-xl border border-[#D6CFC0] bg-white p-4 shadow-sm">
                <label for="notes" class="mb-2 block text-sm font-bold text-[#283618]">Additional information <span
                        class="font-normal text-[#858978]">(optional)</span></label>
                <textarea id="notes" name="notes" rows="2" maxlength="2000"
                    placeholder="Add useful information about your ride..."
                    class="w-full rounded-lg border border-[#D6CFC0] bg-white p-3 text-sm text-[#283618] outline-none focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]">{{ old('notes') }}</textarea>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('rides.index') }}"
                    class="rounded-xl border border-[#D6CFC0] px-6 py-2.5 text-center text-sm font-semibold text-[#48552A] hover:bg-white">Cancel</a>
                <button type="submit" id="publish-button"
                    class="rounded-xl bg-[#606C38] px-8 py-2.5 text-sm font-semibold text-white transition hover:bg-[#48552A] disabled:opacity-50"
                    {{ $vehicles->isEmpty() ? 'disabled' : '' }}>Publish Ride</button>
            </div>
        </form>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ================================================
            // MAP INITIALIZATION
            // ================================================

            const mapElement = document.getElementById('ride-map');

            const map = L.map(mapElement, {
                zoomControl: true,
                scrollWheelZoom: true,
                trackResize: true
            }).setView(
                [22.3039, 70.8022],
                12
            );

            // Leaflet must measure the final rendered container dimensions.
            // The page can resize when the responsive navbar or DevTools changes.
            function refreshMapSize() {
                requestAnimationFrame(() => {
                    map.invalidateSize({
                        pan: false,
                        debounceMoveend: true
                    });
                });
            }

            window.addEventListener('load', refreshMapSize);
            window.addEventListener('resize', refreshMapSize);

            if ('ResizeObserver' in window) {
                const mapResizeObserver = new ResizeObserver(refreshMapSize);
                mapResizeObserver.observe(mapElement);
            }

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }
            ).addTo(map);

            let originMarker = null;
            let destinationMarker = null;

            let routeLayers = [];
            let availableRoutes = [];

            let selectedRouteIndex = 0;
            let routeRequest = null;
            let mapSelectionMode = null;

            const pickupMapButton = document.getElementById('map-pickup-mode');
            const destinationMapButton = document.getElementById('map-destination-mode');
            const mapSelectionStatus = document.getElementById('map-selection-status');

            function setMapSelectionMode(mode) {
                mapSelectionMode = mode;

                pickupMapButton.classList.toggle('bg-[#E9EEDC]', mode === 'origin');
                pickupMapButton.classList.toggle('border-[#606C38]', mode === 'origin');
                destinationMapButton.classList.toggle('bg-[#E9EEDC]', mode === 'destination');
                destinationMapButton.classList.toggle('border-[#606C38]', mode === 'destination');

                mapSelectionStatus.textContent = mode === 'origin' ?
                    'Click the map to set your pickup location.' :
                    mode === 'destination' ?
                    'Click the map to set your destination.' :
                    'Or click a button, then select a point on the map.';
            }

            pickupMapButton.addEventListener('click', () => setMapSelectionMode('origin'));
            destinationMapButton.addEventListener('click', () => setMapSelectionMode('destination'));

            const fields = {
                origin: {
                    input: document.getElementById('origin'),
                    latitude: document.getElementById('origin_latitude'),
                    longitude: document.getElementById('origin_longitude'),
                    suggestions: document.getElementById('origin-suggestions'),
                    status: document.getElementById('origin-status'),
                    marker: null,
                    timer: null,
                    controller: null
                },

                destination: {
                    input: document.getElementById('destination'),
                    latitude: document.getElementById('destination_latitude'),
                    longitude: document.getElementById('destination_longitude'),
                    suggestions: document.getElementById('destination-suggestions'),
                    status: document.getElementById('destination-status'),
                    marker: null,
                    timer: null,
                    controller: null
                }
            };

            // ================================================
            // DIRECT MAP LOCATION SELECTION
            // ================================================

            map.on('click', async function(event) {
                if (!mapSelectionMode) {
                    return;
                }

                const name = mapSelectionMode;
                const field = fields[name];
                const latitude = event.latlng.lat;
                const longitude = event.latlng.lng;

                mapSelectionStatus.textContent = 'Resolving selected map location...';

                // Use reverse geocoding for a readable address. Coordinates remain
                // usable if the reverse-geocoding service is unavailable.
                let displayName = `Map location (${latitude.toFixed(5)}, ${longitude.toFixed(5)})`;

                try {
                    const url = new URL('https://photon.komoot.io/reverse');
                    url.searchParams.set('lat', latitude);
                    url.searchParams.set('lon', longitude);

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    if (response.ok) {
                        const result = await response.json();
                        const feature = result.features?.[0];
                        if (feature) {
                            const properties = feature.properties || {};
                            displayName = [
                                properties.name,
                                properties.street,
                                properties.suburb,
                                properties.city,
                                properties.state
                            ].filter((value, index, values) => value && values.indexOf(value) ===
                                index).join(', ') || displayName;
                        }
                    }
                } catch (error) {
                    // Keep the coordinate-based label if reverse geocoding fails.
                }

                selectLocation(name, {
                    lat: latitude,
                    lon: longitude,
                    display_name: displayName
                });

                setMapSelectionMode(null);
                mapSelectionStatus.textContent = name === 'origin' ?
                    'Pickup location selected from the map.' :
                    'Destination selected from the map.';
            });

            // ================================================
            // LOCATION AUTOCOMPLETE
            // ================================================

            function clearSuggestions(field) {
                field.suggestions.innerHTML = '';
                field.suggestions.classList.add('hidden');
            }

            function invalidateLocation(name) {

                const field = fields[name];

                field.latitude.value = '';
                field.longitude.value = '';

                if (field.marker) {
                    map.removeLayer(field.marker);
                    field.marker = null;
                }

                if (name === 'origin') {
                    originMarker = null;
                } else {
                    destinationMarker = null;
                }

                clearRoute();
            }

            function showSuggestions(name, places) {

                const field = fields[name];

                field.suggestions.innerHTML = '';

                if (!places.length) {

                    field.status.textContent =
                        'No matching locations found. Try another search.';

                    clearSuggestions(field);
                    return;
                }

                places.forEach(place => {

                    const button = document.createElement('button');

                    button.type = 'button';
                    button.className = 'suggestion-item';
                    button.textContent = place.display_name;

                    button.addEventListener('click', function() {
                        selectLocation(name, place);
                    });

                    field.suggestions.appendChild(button);
                });

                field.suggestions.classList.remove('hidden');

                field.status.textContent =
                    'Choose the correct location from the suggestions.';
            }

            // ================================================
            // PHOTON LOCATION SEARCH
            // ================================================


            async function searchLocation(name, query) {

                const field = fields[name];

                if (field.controller) {
                    field.controller.abort();
                }

                const controller = new AbortController();
                field.controller = controller;

                field.status.textContent =
                    'Searching Rajkot and nearby locations...';

                try {

                    // First try the user's exact search.
                    // If no results are found, try adding Rajkot context.
                    const searchQueries = [
                        query,
                        `${query}, Rajkot, Gujarat, India`
                    ];

                    let places = [];

                    for (const searchQuery of searchQueries) {

                        const url = new URL(
                            'https://photon.komoot.io/api/'
                        );

                        url.searchParams.set('q', searchQuery);
                        url.searchParams.set('limit', '7');
                        url.searchParams.set('lang', 'en');

                        // Prefer Rajkot results.
                        url.searchParams.set('lat', '22.3039');
                        url.searchParams.set('lon', '70.8022');
                        url.searchParams.set('zoom', '11');
                        url.searchParams.set('location_bias_scale', '0.2');

                        // Restrict results to India.
                        url.searchParams.set('countrycode', 'IN');

                        // Rajkot and nearby areas.
                        url.searchParams.set(
                            'bbox',
                            '70.0,21.5,71.5,23.0'
                        );

                        const response = await fetch(url, {
                            headers: {
                                'Accept': 'application/json'
                            },
                            signal: controller.signal
                        });

                        if (!response.ok) {
                            throw new Error('Location search failed.');
                        }

                        const data = await response.json();

                        if (field.controller !== controller) {
                            return;
                        }

                        places = (data.features || []).map(feature => {

                            const coordinates =
                                feature.geometry.coordinates;

                            const p = feature.properties;

                            const displayName = [
                                    p.name,
                                    p.housenumber,
                                    p.street,
                                    p.suburb,
                                    p.district,
                                    p.city,
                                    p.county,
                                    p.state
                                ]
                                .filter((value, index, array) =>
                                    value &&
                                    array.indexOf(value) === index
                                )
                                .join(', ');

                            return {
                                lat: coordinates[1],
                                lon: coordinates[0],
                                display_name: displayName || 'Unnamed location'
                            };

                        });

                        // Stop searching once we have matching results.
                        if (places.length > 0) {
                            break;
                        }
                    }

                    if (field.controller !== controller) {
                        return;
                    }

                    showSuggestions(name, places);

                } catch (error) {

                    if (error.name === 'AbortError') {
                        return;
                    }

                    field.status.textContent =
                        'Location search is temporarily unavailable. Please try again.';

                    clearSuggestions(field);

                } finally {

                    if (field.controller === controller) {
                        field.controller = null;
                    }
                }
            }

            // ================================================
            // SEARCH INPUT EVENTS
            // ================================================

            let lastSearchTime = 0;

            Object.entries(fields).forEach(([name, field]) => {

                field.input.addEventListener('input', function() {

                    if (mapSelectionMode === name) {
                        setMapSelectionMode(null);
                    }

                    invalidateLocation(name);
                    clearSuggestions(field);

                    const query = field.input.value.trim();

                    if (query.length < 3) {

                        field.status.textContent =
                            'Enter at least 3 characters to search.';

                        return;
                    }

                    if (field.timer) {
                        clearTimeout(field.timer);
                    }

                    field.timer = setTimeout(async function() {

                        // Avoid sending excessive requests.
                        const elapsed = Date.now() - lastSearchTime;
                        const wait = Math.max(0, 1100 - elapsed);

                        await new Promise(resolve =>
                            setTimeout(resolve, wait)
                        );

                        // Ignore if the user has changed the text.
                        if (field.input.value.trim() !== query) {
                            return;
                        }

                        lastSearchTime = Date.now();

                        searchLocation(name, query);

                    }, 900);

                });

            });

            // ================================================
            // SELECT LOCATION
            // ================================================

            function selectLocation(name, place) {

                const field = fields[name];

                field.input.value = place.display_name;

                field.latitude.value = place.lat;
                field.longitude.value = place.lon;

                clearSuggestions(field);

                field.status.textContent =
                    'Location selected successfully.';

                const position = [
                    parseFloat(place.lat),
                    parseFloat(place.lon)
                ];

                if (field.marker) {
                    map.removeLayer(field.marker);
                }

                field.marker = L.marker(position).addTo(map);

                field.marker.bindPopup(
                    name === 'origin' ?
                    'Pickup location' :
                    'Destination'
                );

                field.marker.openPopup();

                if (name === 'origin') {
                    originMarker = field.marker;
                } else {
                    destinationMarker = field.marker;
                }

                map.setView(position, 14);

                calculateRoute();
            }

            // ================================================
            // CLEAR ROUTE DATA
            // ================================================

            function clearRoute() {

                if (routeRequest) {
                    routeRequest.abort();
                    routeRequest = null;
                }

                routeLayers.forEach(layer => {
                    map.removeLayer(layer);
                });

                routeLayers = [];
                availableRoutes = [];

                selectedRouteIndex = 0;

                document.getElementById('selected_route_index').value = '';

                document.getElementById('cost-distance').textContent =
                    'Not calculated';

                document.getElementById('estimated-total-cost').textContent =
                    '0.00';

                document.getElementById('route-options')
                    .classList.add('hidden');

                document.getElementById('route-options-list')
                    .innerHTML = '';

                document.getElementById('route-distance')
                    .textContent = 'Not calculated';

                document.getElementById('route-duration')
                    .textContent = 'Not calculated';

                document.getElementById('route-status')
                    .textContent =
                    'Select both locations to calculate your route.';
            }

            // ================================================
            // CALCULATE ALTERNATIVE ROUTES
            // ================================================

            async function calculateRoute() {

                const originLat = fields.origin.latitude.value;
                const originLng = fields.origin.longitude.value;

                const destinationLat =
                    fields.destination.latitude.value;

                const destinationLng =
                    fields.destination.longitude.value;

                if (!originLat || !originLng ||
                    !destinationLat || !destinationLng) {

                    return;
                }

                if (
                    originLat === destinationLat &&
                    originLng === destinationLng
                ) {

                    document.getElementById('route-status')
                        .textContent =
                        'Pickup and destination cannot be the same location.';

                    return;
                }

                if (routeRequest) {
                    routeRequest.abort();
                }

                // Clear old routes before drawing new ones.
                routeLayers.forEach(layer => {
                    map.removeLayer(layer);
                });

                routeLayers = [];
                availableRoutes = [];

                document.getElementById('route-options')
                    .classList.add('hidden');

                document.getElementById('route-options-list')
                    .innerHTML = '';

                const controller = new AbortController();
                routeRequest = controller;

                document.getElementById('route-status')
                    .textContent = 'Finding available routes...';

                const url =
                    `https://router.project-osrm.org/route/v1/driving/` +
                    `${originLng},${originLat};${destinationLng},${destinationLat}` +
                    `?overview=full&geometries=geojson&alternatives=2`;

                try {

                    const response = await fetch(url, {
                        signal: controller.signal
                    });

                    if (!response.ok) {
                        throw new Error('Route service unavailable.');
                    }

                    const data = await response.json();

                    // Prevent old requests from overwriting new results.
                    if (routeRequest !== controller) {
                        return;
                    }

                    if (!data.routes || data.routes.length === 0) {
                        throw new Error('No route found.');
                    }

                    availableRoutes = data.routes;

                    // Find the fastest available route.
                    selectedRouteIndex = availableRoutes.reduce(
                        (bestIndex, route, index, routes) => {

                            return route.duration <
                                routes[bestIndex].duration ?
                                index :
                                bestIndex;

                        },
                        0
                    );

                    // Draw all routes on the map.
                    availableRoutes.forEach((route, index) => {

                        const layer = L.geoJSON(route.geometry, {

                            style: {
                                color: '#A3B18A',
                                weight: 4,
                                opacity: 0.7
                            }

                        }).addTo(map);

                        routeLayers.push(layer);

                    });

                    displayRouteOptions();

                    selectRoute(selectedRouteIndex);

                    document.getElementById('route-status')
                        .textContent =
                        `${availableRoutes.length} route option(s) found. Select your preferred route.`;

                } catch (error) {

                    if (error.name === 'AbortError') {
                        return;
                    }

                    if (routeRequest !== controller) {
                        return;
                    }

                    document.getElementById('route-status')
                        .textContent =
                        'Unable to calculate routes. Please try again.';

                } finally {

                    if (routeRequest === controller) {
                        routeRequest = null;
                    }
                }
            }

            // ================================================
            // DISPLAY ROUTE OPTIONS
            // ================================================

            function displayRouteOptions() {

                const container =
                    document.getElementById('route-options');

                const list =
                    document.getElementById('route-options-list');

                list.innerHTML = '';

                availableRoutes.forEach((route, index) => {

                    const distanceKm = route.distance / 1000;

                    const durationMinutes =
                        Math.round(route.duration / 60);

                    const card = document.createElement('button');

                    card.type = 'button';

                    card.className =
                        'w-full rounded-xl border border-accessible-beige p-4 text-left transition hover:bg-alabaster';

                    const heading = document.createElement('div');

                    heading.className =
                        'flex justify-between items-center gap-3';

                    const title = document.createElement('span');

                    title.className = 'font-semibold';
                    title.textContent = `Route ${index + 1}`;

                    const distance = document.createElement('span');

                    distance.className =
                        'text-sm font-bold text-ripe-olive';

                    distance.textContent =
                        `${distanceKm.toFixed(2)} km`;

                    heading.appendChild(title);
                    heading.appendChild(distance);

                    const duration = document.createElement('p');

                    duration.className =
                        'text-sm text-gray-600 mt-2';

                    duration.textContent =
                        `Estimated time: ${durationMinutes} minutes`;

                    const label = document.createElement('p');

                    label.className =
                        'text-xs text-ripe-olive mt-2 route-label';

                    card.appendChild(heading);
                    card.appendChild(duration);
                    card.appendChild(label);

                    card.addEventListener('click', function() {
                        selectRoute(index);
                    });

                    list.appendChild(card);

                });

                container.classList.remove('hidden');
            }

            // ================================================
            // SELECT ROUTE
            // ================================================

            function selectRoute(index) {

                if (!availableRoutes[index] ||
                    !routeLayers[index]) {

                    return;
                }

                selectedRouteIndex = index;

                document.getElementById('selected_route_index').value = index;

                routeLayers.forEach((layer, layerIndex) => {

                    const isSelected = layerIndex === index;

                    layer.setStyle({

                        color: isSelected ?
                            '#606C38' : '#A3B18A',

                        weight: isSelected ? 7 : 4,

                        opacity: isSelected ? 1 : 0.65

                    });

                    if (isSelected) {
                        layer.bringToFront();
                    }
                });

                const options = document.querySelectorAll(
                    '#route-options-list button'
                );

                options.forEach((option, optionIndex) => {

                    const isSelected = optionIndex === index;

                    option.classList.toggle(
                        'border-ripe-olive',
                        isSelected
                    );

                    option.classList.toggle(
                        'bg-alabaster',
                        isSelected
                    );

                    option.classList.toggle(
                        'border-accessible-beige',
                        !isSelected
                    );

                    const label =
                        option.querySelector('.route-label');

                    label.textContent = isSelected ?
                        '✓ Selected route' :
                        'Select this route';
                });

                // Read actual metrics from the selected OSRM route.
                const route = availableRoutes[index];

                const distanceKm = route.distance / 1000;

                const durationMinutes =
                    Math.round(route.duration / 60);

                document.getElementById('cost-distance').textContent =
                    `${distanceKm.toFixed(2)} km`;

                updateTripCost(distanceKm);

                document.getElementById('route-distance')
                    .textContent =
                    `${distanceKm.toFixed(2)} km`;

                document.getElementById('route-duration')
                    .textContent =
                    `${durationMinutes} minutes`;

                // Fit the map to the selected route.
                // Refresh dimensions before fitting route bounds. This avoids
                // calculating the visible map area from stale container sizes.
                refreshMapSize();

                requestAnimationFrame(() => {
                    map.fitBounds(
                        routeLayers[index].getBounds(), {
                            padding: [35, 35],
                            maxZoom: 14,
                            animate: false
                        }
                    );
                });
            }

            // ================================================
            // RESTORE LOCATIONS AFTER VALIDATION REDIRECT
            // ================================================

            function restoreLocation(name) {

                const field = fields[name];

                if (!field.latitude.value ||
                    !field.longitude.value) {

                    return;
                }

                const position = [
                    parseFloat(field.latitude.value),
                    parseFloat(field.longitude.value)
                ];

                field.marker = L.marker(position).addTo(map);

                field.marker.bindPopup(
                    name === 'origin' ?
                    'Pickup location' :
                    'Destination'
                );

                if (name === 'origin') {
                    originMarker = field.marker;
                } else {
                    destinationMarker = field.marker;
                }

            }

            restoreLocation('origin');
            restoreLocation('destination');

            if (originMarker && destinationMarker) {

                calculateRoute();

            } else if (originMarker) {

                map.setView(originMarker.getLatLng(), 14);

            } else if (destinationMarker) {

                map.setView(destinationMarker.getLatLng(), 14);
            }

            // ================================================
            // CLOSE SUGGESTIONS WHEN CLICKING OUTSIDE
            // ================================================

            document.addEventListener('click', function(event) {

                Object.values(fields).forEach(field => {

                    if (
                        !field.input.contains(event.target) &&
                        !field.suggestions.contains(event.target)
                    ) {
                        clearSuggestions(field);
                    }

                });

            });

            // ================================================
            // VEHICLE CAPACITY
            // ================================================

            const vehicleSelect =
                document.getElementById('vehicle_id');

            const seatsInput =
                document.getElementById('seats_offered');

            const capacityMessage =
                document.getElementById('capacity-message');

            function updateCapacity() {

                const option =
                    vehicleSelect.options[
                        vehicleSelect.selectedIndex
                    ];

                const capacity = option?.dataset.capacity;

                if (!capacity) {

                    seatsInput.removeAttribute('max');

                    capacityMessage.textContent =
                        'Select a vehicle to see its passenger capacity.';

                    return;
                }

                seatsInput.max = capacity;

                capacityMessage.textContent =
                    `This vehicle has a passenger capacity of ${capacity} seat(s).`;

                if (
                    parseInt(seatsInput.value) >
                    parseInt(capacity)
                ) {
                    seatsInput.value = capacity;
                }

            }

            vehicleSelect.addEventListener(
                'change',
                updateCapacity
            );

            updateCapacity();

            // ================================================
            // DISTANCE-BASED TRIP COST CALCULATOR
            // ================================================

            const costPerKmInput =
                document.getElementById('cost_per_km');

            const estimatedTotalCost =
                document.getElementById('estimated-total-cost');

            function updateTripCost(distanceKm = null) {

                const selectedRoute = availableRoutes[selectedRouteIndex];

                if (distanceKm === null && selectedRoute) {
                    distanceKm = selectedRoute.distance / 1000;
                }

                const rate = parseFloat(costPerKmInput.value) || 0;

                if (distanceKm === null || !Number.isFinite(distanceKm)) {
                    estimatedTotalCost.textContent = '0.00';
                    return;
                }

                const total = distanceKm * rate;

                estimatedTotalCost.textContent = total.toFixed(2);
            }

            costPerKmInput.addEventListener('input', function() {
                updateTripCost();
            });

            updateTripCost();

            // ================================================
            // FORM VALIDATION
            // ================================================

            document.getElementById('ride-form')
                .addEventListener('submit', function(event) {

                    const originSelected =
                        fields.origin.latitude.value &&
                        fields.origin.longitude.value;

                    const destinationSelected =
                        fields.destination.latitude.value &&
                        fields.destination.longitude.value;

                    if (!originSelected || !destinationSelected) {

                        event.preventDefault();

                        alert(
                            'Please search for and select both pickup and destination locations from the suggestions.'
                        );

                        return;
                    }

                    if (
                        fields.origin.latitude.value ===
                        fields.destination.latitude.value &&
                        fields.origin.longitude.value ===
                        fields.destination.longitude.value
                    ) {

                        event.preventDefault();

                        alert(
                            'Pickup and destination must be different locations.'
                        );

                        return;
                    }

                    if (availableRoutes.length === 0) {

                        event.preventDefault();

                        alert(
                            'Please wait until a valid route has been calculated.'
                        );

                        return;
                    }

                    const selectedIndex = Number(
                        document.getElementById('selected_route_index').value
                    );

                    if (
                        !Number.isInteger(selectedIndex) ||
                        !availableRoutes[selectedIndex]
                    ) {
                        event.preventDefault();

                        alert(
                            'Please select a valid route before publishing.'
                        );

                        return;
                    }

                });

            // Initial measurement after Blade content, styles and layout settle.
            refreshMapSize();
            setTimeout(refreshMapSize, 250);
            setTimeout(refreshMapSize, 800);

        });
    </script>

@endsection
