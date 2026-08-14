@extends('layouts.app')

@section('content')

<div class="min-h-[calc(100vh-5rem)] bg-alabaster px-5 py-7 sm:px-8">

    <div class="mx-auto max-w-7xl">

        {{-- Back --}}
        <a
            href="{{ route('dashboard') }}"
            class="mb-5 inline-flex items-center gap-2 text-sm text-muted hover:text-olive"
        >
            ← Back to dashboard
        </a>


        {{-- Header --}}
        <div class="mb-6 flex items-end justify-between">

            <div>
                <p class="text-xs font-medium uppercase tracking-[0.22em] text-olive">
                    Share your journey
                </p>

                <h1 class="mt-2 font-serif text-4xl text-ink">
                    Offer a Ride
                </h1>

                <p class="mt-2 text-sm text-muted">
                    Have an empty seat? Share your journey with students heading the same way.
                </p>
            </div>

            <div class="hidden text-right md:block">
                <p class="text-xs uppercase tracking-[0.18em] text-olive">
                    CampusRide
                </p>

                <p class="mt-1 text-sm text-muted">
                    Ride together. Travel greener.
                </p>
            </div>

        </div>


        {{-- Main content --}}
        <div class="grid items-start gap-5 lg:grid-cols-[430px_minmax(0,1fr)]">


            {{-- =====================================================
                 FORM
            ====================================================== --}}
            <div
                class="rounded-2xl border border-beige bg-white p-6 shadow-[0_8px_30px_rgba(38,50,41,0.06)]"
            >

                <div class="mb-5">

                    <h2 class="font-serif text-2xl text-ink">
                        Your ride
                    </h2>

                    <p class="mt-1 text-sm text-muted">
                        Enter where you're starting and where you're going.
                    </p>

                </div>


                {{-- Errors --}}
                @if ($errors->any())

                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach

                    </div>

                @endif


                {{-- Success --}}
                @if (session('success'))

                    <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>

                @endif


                <form
                    method="POST"
                    action="{{ route('rides.store') }}"
                    id="rideForm"
                    class="space-y-4"
                >

                    @csrf


                    {{-- =================================================
                         PICKUP
                    ================================================== --}}
                    <div class="relative">

                        <label
                            for="pickup_location"
                            class="mb-2 block text-sm font-medium text-ink"
                        >
                            Pickup location
                        </label>

                        <input
                            id="pickup_location"
                            name="pickup_location"
                            type="text"
                            value="{{ old('pickup_location') }}"
                            autocomplete="off"
                            required
                            placeholder="Where will you start?"
                            class="w-full rounded-xl border border-beige bg-alabaster px-4 py-3 text-sm text-ink outline-none focus:border-olive focus:bg-white focus:ring-2 focus:ring-sage/20"
                        >


                        {{-- Pickup suggestions --}}
                        <div
                            id="pickupSuggestions"
                            class="absolute left-0 right-0 top-[72px] z-[9999] hidden max-h-56 overflow-y-auto rounded-xl border border-beige bg-white shadow-xl"
                        ></div>

                    </div>


                    {{-- =================================================
                         DESTINATION
                    ================================================== --}}
                    <div class="relative">

                        <label
                            for="destination"
                            class="mb-2 block text-sm font-medium text-ink"
                        >
                            Destination
                        </label>

                        <input
                            id="destination"
                            name="destination"
                            type="text"
                            value="{{ old('destination') }}"
                            autocomplete="off"
                            required
                            placeholder="Where are you going?"
                            class="w-full rounded-xl border border-beige bg-alabaster px-4 py-3 text-sm text-ink outline-none focus:border-olive focus:bg-white focus:ring-2 focus:ring-sage/20"
                        >


                        {{-- Destination suggestions --}}
                        <div
                            id="destinationSuggestions"
                            class="absolute left-0 right-0 top-[72px] z-[9999] hidden max-h-56 overflow-y-auto rounded-xl border border-beige bg-white shadow-xl"
                        ></div>

                    </div>


                    {{-- =================================================
                         DATE / TIME
                    ================================================== --}}
                    <div class="grid grid-cols-2 gap-3">

                        <div>

                            <label
                                for="date"
                                class="mb-2 block text-sm font-medium text-ink"
                            >
                                Date
                            </label>

                            <input
                                id="date"
                                name="date"
                                type="date"
                                value="{{ old('date') }}"
                                required
                                class="w-full rounded-xl border border-beige bg-alabaster px-3 py-3 text-sm text-ink outline-none focus:border-olive focus:bg-white"
                            >

                        </div>


                        <div>

                            <label
                                for="time"
                                class="mb-2 block text-sm font-medium text-ink"
                            >
                                Time
                            </label>

                            <input
                                id="time"
                                name="time"
                                type="time"
                                value="{{ old('time') }}"
                                required
                                class="w-full rounded-xl border border-beige bg-alabaster px-3 py-3 text-sm text-ink outline-none focus:border-olive focus:bg-white"
                            >

                        </div>

                    </div>


                    {{-- =================================================
                         SEATS
                    ================================================== --}}
                    <div>

                        <label
                            for="available_seats"
                            class="mb-2 block text-sm font-medium text-ink"
                        >
                            Available seats
                        </label>

                        <select
                            id="available_seats"
                            name="available_seats"
                            required
                            class="w-full rounded-xl border border-beige bg-alabaster px-4 py-3 text-sm text-ink outline-none focus:border-olive focus:bg-white"
                        >

                            <option value="">Select seats</option>

                            <option value="1">
                                1 seat
                            </option>

                            <option value="2">
                                2 seats
                            </option>

                            <option value="3">
                                3 seats
                            </option>

                            <option value="4">
                                4 seats
                            </option>

                        </select>

                    </div>


                    {{-- =================================================
                         VEHICLE
                    ================================================== --}}
                    <div>

                        <label
                            for="vehicle_type"
                            class="mb-2 block text-sm font-medium text-ink"
                        >
                            Vehicle
                        </label>

                        <select
                            id="vehicle_type"
                            name="vehicle_type"
                            required
                            class="w-full rounded-xl border border-beige bg-alabaster px-4 py-3 text-sm text-ink outline-none focus:border-olive focus:bg-white"
                        >

                            <option value="">
                                Select vehicle
                            </option>

                            <option value="bike">
                                Bike
                            </option>

                            <option value="scooty">
                                Scooty
                            </option>

                        </select>

                    </div>


                    {{-- Coordinates --}}
                    <input
                        type="hidden"
                        id="pickup_latitude"
                        name="pickup_latitude"
                    >

                    <input
                        type="hidden"
                        id="pickup_longitude"
                        name="pickup_longitude"
                    >

                    <input
                        type="hidden"
                        id="destination_latitude"
                        name="destination_latitude"
                    >

                    <input
                        type="hidden"
                        id="destination_longitude"
                        name="destination_longitude"
                    >


                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-olive px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-ink"
                    >
                        Create Ride
                    </button>

                </form>

            </div>



            {{-- =====================================================
                 MAP
            ====================================================== --}}
            <div
                class="overflow-hidden rounded-2xl border border-beige bg-white shadow-[0_8px_30px_rgba(38,50,41,0.06)]"
            >

                {{-- Map header --}}
                <div class="flex items-center justify-between border-b border-beige px-5 py-4">

                    <div>

                        <h2 class="font-serif text-2xl text-ink">
                            Route preview
                        </h2>

                        <p class="mt-1 text-xs text-muted">
                            Select your pickup and destination
                        </p>

                    </div>

                    <div class="flex items-center gap-2 text-xs text-muted">

                        <span class="h-2 w-2 rounded-full bg-olive"></span>

                        OpenStreetMap

                    </div>

                </div>


                {{-- SMALL MAP --}}
                <div
                    id="map"
                    class="h-[260px] w-full sm:h-[280px]"
                ></div>


                {{-- Route details --}}
                <div
                    id="routeInfo"
                    class="hidden border-t border-beige bg-alabaster px-5 py-4"
                >

                    <div class="flex gap-10">

                        <div>
                            <p class="text-xs uppercase tracking-wider text-muted">
                                Distance
                            </p>

                            <p
                                id="routeDistance"
                                class="mt-1 font-serif text-xl text-ink"
                            >
                                —
                            </p>
                        </div>

                        <div>
                            <p class="text-xs uppercase tracking-wider text-muted">
                                Time
                            </p>

                            <p
                                id="routeDuration"
                                class="mt-1 font-serif text-xl text-ink"
                            >
                                —
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- =============================================================
     LEAFLET
============================================================= --}}

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
></script>


<style>

    #map {
        z-index: 1;
    }

    .leaflet-container {
        font-family: inherit;
        background: #f3f0e5;
    }

    .leaflet-control-zoom {
        border: none !important;
        box-shadow: 0 3px 12px rgba(38, 50, 41, 0.15) !important;
    }

    .leaflet-control-zoom a {
        color: #263229 !important;
    }

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    console.log('CampusRide map script loaded');


    /*
    |--------------------------------------------------------------------------
    | INPUTS
    |--------------------------------------------------------------------------
    */

    const pickupInput =
        document.getElementById('pickup_location');

    const destinationInput =
        document.getElementById('destination');


    const pickupSuggestions =
        document.getElementById('pickupSuggestions');

    const destinationSuggestions =
        document.getElementById('destinationSuggestions');


    const pickupLat =
        document.getElementById('pickup_latitude');

    const pickupLng =
        document.getElementById('pickup_longitude');

    const destinationLat =
        document.getElementById('destination_latitude');

    const destinationLng =
        document.getElementById('destination_longitude');


    const routeInfo =
        document.getElementById('routeInfo');

    const routeDistance =
        document.getElementById('routeDistance');

    const routeDuration =
        document.getElementById('routeDuration');


    /*
    |--------------------------------------------------------------------------
    | MAP
    |--------------------------------------------------------------------------
    |
    | Saurashtra University / Rajkot
    |
    */

    const map =
        L.map('map').setView(
            [22.2880, 70.7390],
            14
        );


    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom: 19,
            attribution:
                '&copy; OpenStreetMap contributors'
        }
    ).addTo(map);


    /*
    |--------------------------------------------------------------------------
    | VARIABLES
    |--------------------------------------------------------------------------
    */

    let pickupMarker = null;

    let destinationMarker = null;

    let routeLine = null;


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    async function searchLocation(query) {

    console.log('Searching:', query);

    if (query.trim().length < 2) {
        return [];
    }

    const url =
        'https://nominatim.openstreetmap.org/search?' +
        new URLSearchParams({
            q: query,
            format: 'json',
            addressdetails: '1',
            limit: '7',
            countrycodes: 'in'
        });

    try {

        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            console.error('Nominatim error:', response.status);
            return [];
        }

        const data = await response.json();

        /*
        | Prefer Rajkot / Saurashtra results
        */
        data.sort(function (a, b) {

            const aText =
                (a.display_name || '').toLowerCase();

            const bText =
                (b.display_name || '').toLowerCase();

            const aRajkot =
                aText.includes('rajkot');

            const bRajkot =
                bText.includes('rajkot');

            if (aRajkot && !bRajkot) return -1;
            if (!aRajkot && bRajkot) return 1;

            return 0;
        });

        console.log('Results:', data);

        return data;

    } catch (error) {

        console.error('Location search failed:', error);

        return [];

    }
}

    /*
    |--------------------------------------------------------------------------
    | SHOW SUGGESTIONS
    |--------------------------------------------------------------------------
    */

    function renderSuggestions(
        container,
        results,
        onSelect
    ) {

        container.innerHTML = '';


        if (results.length === 0) {

            container.innerHTML = `
                <div class="px-4 py-3 text-sm text-muted">
                    No locations found
                </div>
            `;

            container.classList.remove('hidden');

            return;

        }


        results.forEach(function (place) {

            const button =
                document.createElement('button');


            button.type =
                'button';


            button.className =
                'block w-full border-b border-beige px-4 py-3 text-left hover:bg-alabaster';


            const name =
                place.display_name;


            button.innerHTML = `

                <div class="text-sm font-medium text-ink">
                    ${escapeHtml(
                        name.split(',')[0]
                    )}
                </div>

                <div class="mt-1 text-xs text-muted">
                    ${escapeHtml(
                        name
                    )}
                </div>

            `;


            button.addEventListener(
                'click',
                function () {

                    onSelect(place);

                    container.classList.add(
                        'hidden'
                    );

                }
            );


            container.appendChild(
                button
            );

        });


        container.classList.remove(
            'hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | PICKUP INPUT
    |--------------------------------------------------------------------------
    */

    let pickupTimeout;


    pickupInput.addEventListener(
        'input',
        function () {

            clearTimeout(
                pickupTimeout
            );


            const value =
                pickupInput.value.trim();


            pickupLat.value = '';
            pickupLng.value = '';


            if (value.length < 3) {

                pickupSuggestions.classList.add(
                    'hidden'
                );

                return;

            }


            pickupSuggestions.innerHTML = `
                <div class="px-4 py-3 text-sm text-muted">
                    Searching...
                </div>
            `;


            pickupSuggestions.classList.remove(
                'hidden'
            );


            pickupTimeout =
                setTimeout(
                    async function () {

                        const results =
                            await searchLocation(
                                value
                            );


                        renderSuggestions(
                            pickupSuggestions,
                            results,
                            selectPickup
                        );

                    },
                    400
                );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | DESTINATION INPUT
    |--------------------------------------------------------------------------
    */

    let destinationTimeout;


    destinationInput.addEventListener(
        'input',
        function () {

            clearTimeout(
                destinationTimeout
            );


            const value =
                destinationInput.value.trim();


            destinationLat.value = '';
            destinationLng.value = '';


            if (value.length < 3) {

                destinationSuggestions.classList.add(
                    'hidden'
                );

                return;

            }


            destinationSuggestions.innerHTML = `
                <div class="px-4 py-3 text-sm text-muted">
                    Searching...
                </div>
            `;


            destinationSuggestions.classList.remove(
                'hidden'
            );


            destinationTimeout =
                setTimeout(
                    async function () {

                        const results =
                            await searchLocation(
                                value
                            );


                        renderSuggestions(
                            destinationSuggestions,
                            results,
                            selectDestination
                        );

                    },
                    400
                );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | SELECT PICKUP
    |--------------------------------------------------------------------------
    */

    function selectPickup(place) {

        const lat =
            parseFloat(place.lat);

        const lng =
            parseFloat(place.lon);


        pickupInput.value =
            place.display_name;


        pickupLat.value =
            lat;

        pickupLng.value =
            lng;


        if (pickupMarker) {

            map.removeLayer(
                pickupMarker
            );

        }


        pickupMarker =
            L.marker(
                [lat, lng]
            )
            .addTo(map)
            .bindPopup(
                '<strong>Pickup</strong>'
            );


        map.flyTo(
            [lat, lng],
            16,
            {
                duration: 1
            }
        );


        pickupMarker.openPopup();


        drawRoute();

    }


    /*
    |--------------------------------------------------------------------------
    | SELECT DESTINATION
    |--------------------------------------------------------------------------
    */

    function selectDestination(place) {

        const lat =
            parseFloat(place.lat);

        const lng =
            parseFloat(place.lon);


        destinationInput.value =
            place.display_name;


        destinationLat.value =
            lat;

        destinationLng.value =
            lng;


        if (destinationMarker) {

            map.removeLayer(
                destinationMarker
            );

        }


        destinationMarker =
            L.marker(
                [lat, lng]
            )
            .addTo(map)
            .bindPopup(
                '<strong>Destination</strong>'
            );


        map.flyTo(
            [lat, lng],
            16,
            {
                duration: 1
            }
        );


        destinationMarker.openPopup();


        drawRoute();

    }


    /*
    |--------------------------------------------------------------------------
    | ROUTE
    |--------------------------------------------------------------------------
    */

    async function drawRoute() {

        const pLat =
            parseFloat(
                pickupLat.value
            );

        const pLng =
            parseFloat(
                pickupLng.value
            );

        const dLat =
            parseFloat(
                destinationLat.value
            );

        const dLng =
            parseFloat(
                destinationLng.value
            );


        /*
        | Need both locations
        */

        if (
            !Number.isFinite(pLat) ||
            !Number.isFinite(pLng) ||
            !Number.isFinite(dLat) ||
            !Number.isFinite(dLng)
        ) {

            return;

        }


        if (routeLine) {

            map.removeLayer(
                routeLine
            );

        }


        try {

            const url =
                `https://router.project-osrm.org/route/v1/driving/` +
                `${pLng},${pLat};${dLng},${dLat}` +
                `?overview=full&geometries=geojson`;


            const response =
                await fetch(url);


            const data =
                await response.json();


            if (
                !data.routes ||
                data.routes.length === 0
            ) {

                return;

            }


            const route =
                data.routes[0];


            /*
            | Draw route
            */

            routeLine =
                L.geoJSON(
                    route.geometry,
                    {
                        style: {
                            color: '#5f735b',
                            weight: 5,
                            opacity: 0.85
                        }
                    }
                ).addTo(map);


            /*
            | Fit both locations
            */

            map.fitBounds(
                routeLine.getBounds(),
                {
                    padding: [25, 25]
                }
            );


            /*
            | Distance
            */

            const km =
                route.distance / 1000;


            routeDistance.textContent =
                km < 1
                    ? Math.round(
                        route.distance
                    ) + ' m'
                    : km.toFixed(1) + ' km';


            /*
            | Duration
            */

            const minutes =
                Math.round(
                    route.duration / 60
                );


            routeDuration.textContent =
                minutes < 60
                    ? minutes + ' min'
                    : Math.floor(
                        minutes / 60
                    ) + ' hr ' +
                    (
                        minutes % 60
                    ) + ' min';


            routeInfo.classList.remove(
                'hidden'
            );

        }
        catch (error) {

            console.error(
                'Route error:',
                error
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | HTML ESCAPE
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {

        return String(value)

            .replace(
                /&/g,
                '&amp;'
            )

            .replace(
                /</g,
                '&lt;'
            )

            .replace(
                />/g,
                '&gt;'
            )

            .replace(
                /"/g,
                '&quot;'
            )

            .replace(
                /'/g,
                '&#039;'
            );

    }


    /*
    |--------------------------------------------------------------------------
    | CLOSE SUGGESTIONS
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'click',
        function (event) {

            if (
                !pickupInput.contains(event.target) &&
                !pickupSuggestions.contains(event.target)
            ) {

                pickupSuggestions.classList.add(
                    'hidden'
                );

            }


            if (
                !destinationInput.contains(event.target) &&
                !destinationSuggestions.contains(event.target)
            ) {

                destinationSuggestions.classList.add(
                    'hidden'
                );

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Fix Leaflet rendering
    |--------------------------------------------------------------------------
    */

    setTimeout(
        function () {

            map.invalidateSize();

        },
        500
    );

});

</script>

@endsection