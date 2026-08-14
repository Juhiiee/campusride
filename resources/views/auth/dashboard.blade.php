@extends('layouts.app')

@section('content')

<div class="min-h-[calc(100vh-72px)] bg-[#F4F1E7]">

    <div class="mx-auto max-w-7xl px-5 py-8 sm:px-7 lg:px-10">

        {{-- =====================================================
             WELCOME
        ====================================================== --}}

        <section class="mb-9">

            <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-[#61745F]">
                Student dashboard
            </p>

            <div class="mt-2 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">

                <div>

                    <h1 class="font-serif text-4xl leading-tight tracking-[-0.025em] text-[#17342C] sm:text-5xl">
                        Welcome back,
                        <span class="italic text-[#61745F]">
                            {{ auth()->user()->name }}
                        </span>
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-[#687568]">
                        Find your way around campus, share a seat,
                        and travel together.
                    </p>

                </div>

                <div class="hidden text-right sm:block">

                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#8A948B]">
                        Student ID
                    </p>

                    <p class="mt-1 text-sm font-medium text-[#526159]">
                        {{ auth()->user()->student_id }}
                    </p>

                </div>

            </div>

        </section>


        {{-- =====================================================
             MAIN ACTIONS
        ====================================================== --}}

        <section class="mb-9">

            <div class="mb-5">

                <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-[#61745F]">
                    CampusRide
                </p>

                <h2 class="mt-1 font-serif text-2xl text-[#17342C] sm:text-3xl">
                    Where are you going?
                </h2>

            </div>


            <div class="grid gap-4 md:grid-cols-3">


                {{-- FIND A RIDE --}}
                <a
                    href="#"
                    class="group relative min-h-[190px] overflow-hidden rounded-[22px] bg-[#61745F] p-6 text-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                >

                    <div class="flex h-full flex-col justify-between">

                        <div>

                            <div class="mb-6 flex h-10 w-10 items-center justify-center rounded-full bg-white/15">

                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <circle
                                        cx="11"
                                        cy="11"
                                        r="6.5"
                                        stroke-width="1.8"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-width="1.8"
                                        d="m16 16 4 4"
                                    />

                                </svg>

                            </div>

                            <h3 class="font-serif text-2xl">
                                Find a Ride
                            </h3>

                            <p class="mt-2 max-w-xs text-sm leading-5 text-white/75">
                                Find students travelling your way.
                            </p>

                        </div>


                        <div class="flex items-center justify-between">

                            <span class="text-xs font-semibold">
                                Find a ride
                            </span>

                            <span class="text-xl transition-transform duration-300 group-hover:translate-x-1">
                                →
                            </span>

                        </div>

                    </div>

                </a>


                {{-- OFFER A RIDE --}}
                <a
                    href="#"
                    class="group relative min-h-[190px] overflow-hidden rounded-[22px] bg-[#AAB9A3] p-6 text-[#26382E] shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                >

                    <div class="flex h-full flex-col justify-between">

                        <div>

                            <div class="mb-6 flex h-10 w-10 items-center justify-center rounded-full bg-white/45">

                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >

                                    <path
                                        d="M5 17h14M6 17l1-5h10l1 5M8 12l1.5-4h5L16 12"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                    <circle cx="8" cy="18.5" r="1.5" />
                                    <circle cx="16" cy="18.5" r="1.5" />

                                </svg>

                            </div>

                            <h3 class="font-serif text-2xl">
                                Offer a Ride
                            </h3>

                            <p class="mt-2 max-w-xs text-sm leading-5 text-[#405044]/75">
                                Have an empty seat? Share your journey.
                            </p>

                        </div>


                        <div class="flex items-center justify-between">

                            <span class="text-xs font-semibold">
                                Offer a ride
                            </span>

                            <span class="text-xl transition-transform duration-300 group-hover:translate-x-1">
                                →
                            </span>

                        </div>

                    </div>

                </a>


                {{-- BOOKINGS --}}
                <a
                    href="#"
                    class="group relative min-h-[190px] overflow-hidden rounded-[22px] border border-[#D8D3C3] bg-[#FFFDF9] p-6 text-[#26382E] shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                >

                    <div class="flex h-full flex-col justify-between">

                        <div>

                            <div class="mb-6 flex h-10 w-10 items-center justify-center rounded-full bg-[#DCE4D4]">

                                <svg
                                    class="h-5 w-5 text-[#61745F]"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >

                                    <rect
                                        x="4"
                                        y="5"
                                        width="16"
                                        height="15"
                                        rx="2"
                                        stroke-width="1.8"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-width="1.8"
                                        d="M8 3v4M16 3v4M4 10h16"
                                    />

                                </svg>

                            </div>

                            <h3 class="font-serif text-2xl">
                                My Bookings
                            </h3>

                            <p class="mt-2 max-w-xs text-sm leading-5 text-[#687568]">
                                Keep track of your upcoming journeys.
                            </p>

                        </div>


                        <div class="flex items-center justify-between">

                            <span class="text-xs font-semibold text-[#61745F]">
                                View bookings
                            </span>

                            <span class="text-xl text-[#61745F] transition-transform duration-300 group-hover:translate-x-1">
                                →
                            </span>

                        </div>

                    </div>

                </a>

            </div>

        </section>


        {{-- =====================================================
             UPCOMING RIDE
        ====================================================== --}}

        @php
            $upcomingRide = \App\Models\Ride::where('user_id', auth()->id())
                ->whereDate('travel_date', '>=', now()->toDateString())
                ->where('status', 'active')
                ->orderBy('travel_date')
                ->orderBy('departure_time')
                ->first();
        @endphp


        <section class="mb-9">

            <div class="mb-4 flex items-end justify-between">

                <div>

                    <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-[#61745F]">
                        Your journey
                    </p>

                    <h2 class="mt-1 font-serif text-2xl text-[#17342C]">
                        Upcoming ride
                    </h2>

                </div>

                <a
                    href="#"
                    class="text-xs font-semibold text-[#61745F] hover:text-[#17342C]"
                >
                    View all
                </a>

            </div>


            @if ($upcomingRide)

                <div class="rounded-[22px] border border-[#D8D3C3] bg-[#FFFDF9] p-6 shadow-sm">

                    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

                        <div>

                            <div class="flex flex-wrap items-center gap-3">

                                <span class="rounded-full bg-[#DCE4D4] px-3 py-1 text-[10px] font-semibold text-[#52654E]">
                                    Active
                                </span>

                                <span class="text-xs text-[#7A857D]">
                                    {{ \Carbon\Carbon::parse($upcomingRide->travel_date)->format('D, d M Y') }}
                                </span>

                                <span class="text-xs text-[#7A857D]">
                                    {{ \Carbon\Carbon::parse($upcomingRide->departure_time)->format('h:i A') }}
                                </span>

                            </div>


                            <div class="mt-4 flex flex-wrap items-center gap-3">

                                <span class="font-serif text-xl text-[#17342C]">
                                    {{ $upcomingRide->pickup_location }}
                                </span>

                                <span class="text-[#61745F]">
                                    →
                                </span>

                                <span class="font-serif text-xl text-[#17342C]">
                                    {{ $upcomingRide->destination }}
                                </span>

                            </div>


                            @if ($upcomingRide->notes)

                                <p class="mt-3 text-xs text-[#7A857D]">
                                    {{ $upcomingRide->notes }}
                                </p>

                            @endif

                        </div>


                        <div class="flex items-center gap-6">

                            <div>

                                <p class="text-[10px] uppercase tracking-wider text-[#8A948B]">
                                    Seats
                                </p>

                                <p class="mt-1 text-sm font-semibold text-[#26382E]">
                                    {{ $upcomingRide->available_seats }}
                                    available
                                </p>

                            </div>

                            <a
                                href="#"
                                class="rounded-xl bg-[#61745F] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#50634F]"
                            >
                                View ride
                            </a>

                        </div>

                    </div>

                </div>

            @else

                <div class="rounded-[22px] border border-dashed border-[#CFCABB] bg-[#FFFDF9]/60 px-6 py-10 text-center">

                    <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-[#DCE4D4] text-[#61745F]">

                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 6v12M6 12h12"
                            />
                        </svg>

                    </div>

                    <h3 class="mt-4 font-serif text-xl text-[#17342C]">
                        No upcoming rides
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm text-[#687568]">
                        Find a ride to campus or offer one to other students.
                    </p>

                </div>

            @endif

        </section>


        {{-- =====================================================
             QUICK OVERVIEW
        ====================================================== --}}

        <section>

            <div class="grid gap-4 sm:grid-cols-3">


                {{-- Vehicles --}}
                <div class="rounded-[20px] bg-[#D8D3C3] p-5">

                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#61745F]">
                        Your vehicles
                    </p>

                    <p class="mt-2 font-serif text-3xl text-[#17342C]">
                        {{ auth()->user()->vehicles()->count() }}
                    </p>

                    <p class="mt-1 text-xs text-[#687568]">
                        Registered vehicles
                    </p>

                </div>


                {{-- Rides --}}
                <div class="rounded-[20px] bg-[#DCE4D4] p-5">

                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#61745F]">
                        Rides offered
                    </p>

                    <p class="mt-2 font-serif text-3xl text-[#17342C]">
                        {{ auth()->user()->rides()->count() }}
                    </p>

                    <p class="mt-1 text-xs text-[#687568]">
                        Rides you've created
                    </p>

                </div>


                {{-- Bookings --}}
                <div class="rounded-[20px] bg-[#FFFDF9] p-5 ring-1 ring-[#D8D3C3]">

                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#61745F]">
                        Bookings
                    </p>

                    <p class="mt-2 font-serif text-3xl text-[#17342C]">
                        {{ auth()->user()->rideBookings()->count() }}
                    </p>

                    <p class="mt-1 text-xs text-[#687568]">
                        Your ride bookings
                    </p>

                </div>

            </div>

        </section>

    </div>

</div>

@endsection