@extends('layouts.app')

@section('title', 'CampusRide | Saurashtra University')

@section('content')

{{-- Hero Section --}}
<section class="relative overflow-hidden">

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 md:grid-cols-2 md:py-28">

        {{-- Hero Content --}}
        <div>

            <span class="mb-6 inline-flex items-center gap-2 rounded-full border border-[#A3B18A] bg-[#E9EEDC] px-4 py-2 text-sm font-medium text-[#48552A]">
                <span class="h-2 w-2 rounded-full bg-[#606C38]"></span>
                Made for Saurashtra University students
            </span>

            <h1 class="max-w-xl text-5xl font-extrabold leading-tight tracking-tight md:text-6xl">
                Your campus.
                <span class="text-[#606C38]">Your people.</span>
                One ride.
            </h1>

            <p class="mt-6 max-w-lg text-lg leading-8 text-[#727665]">
                Make your daily commute easier. Connect with fellow
                university students, share rides and travel together.
            </p>

            {{-- Guest Actions --}}
            @guest
                <div class="mt-9 flex flex-wrap gap-4">

                    <a href="{{ route('login') }}"
                       class="rounded-xl bg-[#606C38] px-7 py-3.5 font-semibold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-[#48552A]">
                        Find a Ride
                    </a>

                    <a href="{{ route('login') }}"
                       class="rounded-xl border border-[#C7C8B5] bg-white px-7 py-3.5 font-semibold text-[#48552A] transition hover:bg-[#E9E8D8]">
                        Share a Ride
                    </a>

                </div>

                <p class="mt-5 text-sm text-[#858978]">
                    New to CampusRide?
                    <a href="{{ route('register') }}"
                       class="font-semibold text-[#606C38] hover:underline">
                        Create an account
                    </a>
                </p>
            @endguest


            {{-- Authenticated User Actions --}}
            @auth

                @php
                    $user = Auth::user();
                    $profile = $user->studentProfile;
                    $status = $profile?->verification_status;
                @endphp

                <div class="mt-9 rounded-2xl border border-[#D6CFC0] bg-white p-6 shadow-sm">

                    <h2 class="text-xl font-bold">
                        Welcome back, {{ $user->name }}!
                    </h2>

                    @if ($user->role === 'admin')

                        <p class="mt-2 text-sm leading-6 text-[#727665]">
                            You are logged in as a CampusRide administrator.
                        </p>

                        <a href="{{ route('admin.dashboard') }}"
                           class="mt-5 inline-flex rounded-lg bg-[#606C38] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#48552A]">
                            Go to Admin Dashboard →
                        </a>

                    @elseif ($user->role === 'student' && $status === 'verified')

                        <p class="mt-2 text-sm leading-6 text-[#727665]">
                            Your student account is verified. You can now find
                            rides and share your journeys.
                        </p>

                        <a href="{{ route('student.dashboard') }}"
                           class="mt-5 inline-flex rounded-lg bg-[#606C38] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#48552A]">
                            Go to Student Dashboard →
                        </a>

                    @elseif ($user->role === 'student' && $status === 'pending')

                        <div class="mt-3 inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-sm font-semibold text-amber-800">
                            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                            Verification Pending
                        </div>

                        <p class="mt-3 text-sm leading-6 text-[#727665]">
                            Your student application is being reviewed by
                            the CampusRide administrator.
                        </p>

                        <a href="{{ route('verification.pending') }}"
                           class="mt-4 inline-block text-sm font-semibold text-[#606C38] hover:underline">
                            View Verification Status →
                        </a>

                    @elseif ($user->role === 'student' && $status === 'rejected')

                        <div class="mt-3 inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-sm font-semibold text-red-700">
                            <span class="h-2 w-2 rounded-full bg-red-500"></span>
                            Application Requires Attention
                        </div>

                        <p class="mt-3 text-sm leading-6 text-[#727665]">
                            Please review the administrator's feedback
                            and follow the resubmission instructions.
                        </p>

                        <a href="{{ route('verification.rejected') }}"
                           class="mt-4 inline-block text-sm font-semibold text-[#606C38] hover:underline">
                            Review Application →
                        </a>

                    @else

                        <p class="mt-3 text-sm leading-6 text-[#727665]">
                            Your account information could not be verified.
                            Please contact the administrator.
                        </p>

                    @endif

                </div>

            @endauth

            <p class="mt-6 text-sm text-[#858978]">
                Exclusively for Saurashtra University students.
            </p>

        </div>


        {{-- Hero Illustration --}}
        <div class="relative">

            <div class="absolute -right-8 -top-8 h-40 w-40 rounded-full bg-[#DDE4C9] blur-2xl"></div>
            <div class="absolute -bottom-8 -left-8 h-40 w-40 rounded-full bg-[#E8DCCB] blur-2xl"></div>

            <div class="relative rounded-3xl border border-[#E0DDCF] bg-[#E9E8D8] p-8 shadow-sm md:p-12">

                <div class="rounded-2xl bg-[#F7F5EB] p-6 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm font-medium text-[#858978]">
                                Your daily commute
                            </p>

                            <h2 class="mt-1 text-xl font-bold">
                                Travel together
                            </h2>
                        </div>

                        <div class="rounded-xl bg-[#DDE4C9] p-3 text-2xl">
                            🚗
                        </div>

                    </div>

                    <div class="my-8 space-y-6">

                        <div class="flex items-center gap-4">

                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#DDE4C9]">
                                <span class="h-3 w-3 rounded-full bg-[#606C38]"></span>
                            </div>

                            <div>
                                <p class="text-xs text-[#858978]">Starting point</p>
                                <p class="font-semibold">Your location</p>
                            </div>

                        </div>

                        <div class="ml-5 h-9 border-l-2 border-dashed border-[#A3B18A]"></div>

                        <div class="flex items-center gap-4">

                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#E8DCCB]">
                                <span class="text-lg">📍</span>
                            </div>

                            <div>
                                <p class="text-xs text-[#858978]">Destination</p>
                                <p class="font-semibold">University campus</p>
                            </div>

                        </div>

                    </div>

                    <div class="rounded-xl bg-[#606C38] p-4 text-white">

                        <div class="flex items-center justify-between">

                            <div>
                                <p class="text-sm text-[#E5E9D8]">Better journeys</p>
                                <p class="font-semibold">Shared with students</p>
                            </div>

                            <span class="text-3xl">🤝</span>

                        </div>

                    </div>

                </div>

                <p class="mt-5 text-center text-sm font-medium text-[#606C38]">
                    One university community, many shared journeys.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- About Section --}}
<section id="about" class="scroll-mt-28 border-y border-[#E0DDCF] bg-white py-20">

    <div class="mx-auto max-w-4xl px-6 text-center">

        <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#606C38]">
            About CampusRide
        </p>

        <h2 class="mt-4 text-3xl font-bold md:text-4xl">
            Commute smarter, together.
        </h2>

        <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-[#727665]">
            CampusRide is a university-focused ride-sharing platform
            designed to connect students travelling towards similar
            destinations. It helps students discover available rides,
            offer empty seats and coordinate their journeys within
            the Saurashtra University community.
        </p>

    </div>

</section>


{{-- Features Section --}}
<section id="features" class="scroll-mt-28 py-20">

    <div class="mx-auto max-w-7xl px-6">

        <div class="text-center">

            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#606C38]">
                Why CampusRide?
            </p>

            <h2 class="mt-4 text-3xl font-bold md:text-4xl">
                Designed around student travel
            </h2>

            <p class="mt-4 text-[#727665]">
                Simple tools for more convenient daily journeys.
            </p>

        </div>


        <div class="mt-12 grid gap-6 md:grid-cols-3">

            <div class="rounded-2xl border border-[#E0DDCF] bg-white p-7 transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#E9EEDC] text-2xl">
                    🎓
                </div>

                <h3 class="mt-6 text-xl font-bold">
                    Student Community
                </h3>

                <p class="mt-3 leading-7 text-[#727665]">
                    A platform exclusively designed for verified
                    Saurashtra University students.
                </p>

            </div>


            <div class="rounded-2xl border border-[#E0DDCF] bg-white p-7 transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#F0E9DC] text-2xl">
                    🚘
                </div>

                <h3 class="mt-6 text-xl font-bold">
                    Share Your Ride
                </h3>

                <p class="mt-3 leading-7 text-[#727665]">
                    Offer available seats or find a ride with
                    fellow students travelling your way.
                </p>

            </div>


            <div class="rounded-2xl border border-[#E0DDCF] bg-white p-7 transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#E9E8D8] text-2xl">
                    💰
                </div>

                <h3 class="mt-6 text-xl font-bold">
                    Share Travel Costs
                </h3>

                <p class="mt-3 leading-7 text-[#727665]">
                    Make commuting more economical by sharing
                    journey expenses.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- How It Works --}}
<section id="how-it-works" class="scroll-mt-28 bg-[#E9E8D8] py-20">

    <div class="mx-auto max-w-7xl px-6">

        <div class="text-center">

            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#606C38]">
                Get Started
            </p>

            <h2 class="mt-4 text-3xl font-bold md:text-4xl">
                How CampusRide Works
            </h2>

        </div>


        <div class="mt-12 grid gap-8 md:grid-cols-3">

            <div class="text-center">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#606C38] text-xl font-bold text-white">
                    01
                </div>

                <h3 class="mt-5 text-xl font-bold">
                    Create an Account
                </h3>

                <p class="mt-3 leading-7 text-[#727665]">
                    Register using your university enrollment details.
                </p>

            </div>


            <div class="text-center">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#606C38] text-xl font-bold text-white">
                    02
                </div>

                <h3 class="mt-5 text-xl font-bold">
                    Get Verified
                </h3>

                <p class="mt-3 leading-7 text-[#727665]">
                    Wait for the administrator to review and verify
                    your student account.
                </p>

            </div>


            <div class="text-center">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#606C38] text-xl font-bold text-white">
                    03
                </div>

                <h3 class="mt-5 text-xl font-bold">
                    Share Your Journey
                </h3>

                <p class="mt-3 leading-7 text-[#727665]">
                    Once verified, find rides or offer available
                    seats to other students.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- Final Call to Action --}}
<section class="px-6 py-20">

    <div class="mx-auto max-w-5xl rounded-3xl bg-[#606C38] px-8 py-14 text-center text-white md:px-16">

        <h2 class="text-3xl font-bold md:text-4xl">
            Your next journey starts here.
        </h2>

        <p class="mx-auto mt-5 max-w-xl leading-7 text-[#E5E9D8]">
            Join your university community and make everyday
            commuting a shared experience.
        </p>

        @guest

            <a href="{{ route('register') }}"
               class="mt-8 inline-block rounded-xl bg-[#F7F5EB] px-7 py-3.5 font-bold text-[#48552A] transition hover:bg-white">
                Join CampusRide
            </a>

        @endguest

        @auth

            @if (Auth::user()->role === 'admin')

                <a href="{{ route('admin.dashboard') }}"
                   class="mt-8 inline-block rounded-xl bg-[#F7F5EB] px-7 py-3.5 font-bold text-[#48552A] transition hover:bg-white">
                    Admin Dashboard
                </a>

            @elseif (Auth::user()->role === 'student' && Auth::user()->studentProfile?->verification_status === 'verified')

                <a href="{{ route('student.dashboard') }}"
                   class="mt-8 inline-block rounded-xl bg-[#F7F5EB] px-7 py-3.5 font-bold text-[#48552A] transition hover:bg-white">
                    Student Dashboard
                </a>

            @elseif (Auth::user()->role === 'student' && Auth::user()->studentProfile?->verification_status === 'pending')

                <a href="{{ route('verification.pending') }}"
                   class="mt-8 inline-block rounded-xl bg-[#F7F5EB] px-7 py-3.5 font-bold text-[#48552A] transition hover:bg-white">
                    Check Verification Status
                </a>

            @elseif (Auth::user()->role === 'student' && Auth::user()->studentProfile?->verification_status === 'rejected')

                <a href="{{ route('verification.rejected') }}"
                   class="mt-8 inline-block rounded-xl bg-[#F7F5EB] px-7 py-3.5 font-bold text-[#48552A] transition hover:bg-white">
                    Review Application
                </a>

            @endif

        @endauth

    </div>

</section>

@endsection
