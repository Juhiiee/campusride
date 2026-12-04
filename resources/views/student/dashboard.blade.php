@extends('layouts.app')

@section('title', 'Student Dashboard | CampusRide')

@section('content')

@php
    $student = Auth::user();
    $profile = $student->studentProfile;
@endphp

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

    {{-- Welcome section --}}
    <section class="mb-10">

        <p class="text-sm font-semibold uppercase tracking-wider text-[#7B806A]">
            Student Dashboard
        </p>

        <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
            Welcome back, {{ $student->name }}!
        </h1>

        <p class="mt-3 max-w-2xl text-[#727665]">
            Your university community, connected through shared journeys.
        </p>

        <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-[#A3B18A] bg-[#E9EEDC] px-4 py-2 text-sm font-semibold text-[#48552A]">
            <span class="h-2 w-2 rounded-full bg-[#606C38]"></span>
            Verified Student
        </div>

    </section>


    {{-- Quick actions --}}
    <section>

        <div class="mb-6">
            <h2 class="text-2xl font-bold">Your CampusRide</h2>

            <p class="mt-1 text-sm text-[#727665]">
                Choose what you want to do today.
            </p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Find a Ride --}}
            <a href="{{ route('rides.search') }}"
               class="group rounded-2xl border border-[#D6CFC0] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#E9EEDC] text-2xl">
                    🔍
                </div>

                <h3 class="mt-6 text-xl font-bold">Find a Ride</h3>

                <p class="mt-2 text-sm leading-6 text-[#727665]">
                    Discover available rides offered by fellow university students.
                </p>

                <span class="mt-5 inline-block text-sm font-semibold text-[#606C38] group-hover:underline">
                    Explore rides →
                </span>

            </a>


            {{-- Offer a Ride --}}
            <a href="{{ route('rides.create') }}"
               class="group rounded-2xl border border-[#D6CFC0] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#E9EEDC] text-2xl">
                    🚗
                </div>

                <h3 class="mt-6 text-xl font-bold">Offer a Ride</h3>

                <p class="mt-2 text-sm leading-6 text-[#727665]">
                    Have an empty seat? Share your journey with other students.
                </p>

                <span class="mt-5 inline-block text-sm font-semibold text-[#606C38] group-hover:underline">
                    Create a ride →
                </span>

            </a>


            {{-- My Bookings --}}
            <a href="{{ route('bookings.mine') }}"
               class="group rounded-2xl border border-[#D6CFC0] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#F0E9DC] text-2xl">
                    📅
                </div>

                <h3 class="mt-6 text-xl font-bold">My Bookings</h3>

                <p class="mt-2 text-sm leading-6 text-[#727665]">
                    View your ride requests and booking confirmation status.
                </p>

                <span class="mt-5 inline-block text-sm font-semibold text-[#606C38] group-hover:underline">
                    View bookings →
                </span>

            </a>


            {{-- My Rides --}}
            <a href="{{ route('rides.index') }}"
               class="group rounded-2xl border border-[#D6CFC0] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#F0E9DC] text-2xl">
                    🛣️
                </div>

                <h3 class="mt-6 text-xl font-bold">My Rides</h3>

                <p class="mt-2 text-sm leading-6 text-[#727665]">
                    Manage the rides you have created and offered to students.
                </p>

                <span class="mt-5 inline-block text-sm font-semibold text-[#606C38] group-hover:underline">
                    Manage rides →
                </span>

            </a>

        </div>

    </section>


    {{-- Student information --}}
    <section class="mt-12 rounded-2xl border border-[#D6CFC0] bg-white p-6 shadow-sm sm:p-8">

        <div>
            <h2 class="text-xl font-bold">Your Student Information</h2>

            <p class="mt-1 text-sm text-[#727665]">
                Your verified university registration details.
            </p>
        </div>

        <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#858978]">
                    Student Name
                </p>

                <p class="mt-2 font-semibold">
                    {{ $student->name }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#858978]">
                    Enrollment Number
                </p>

                <p class="mt-2 font-semibold">
                    {{ $profile->enrollment_number }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#858978]">
                    Department
                </p>

                <p class="mt-2 font-semibold">
                    {{ $profile->department }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#858978]">
                    Programme
                </p>

                <p class="mt-2 font-semibold">
                    {{ $profile->program }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#858978]">
                    Verification Status
                </p>

                <p class="mt-2 font-semibold text-[#606C38]">
                    Verified
                </p>
            </div>

        </div>

    </section>

</div>

@endsection
