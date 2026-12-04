@php
    $user = Auth::user();
    $verificationStatus = $user?->studentProfile?->verification_status;
@endphp

<header class="sticky top-0 z-50 border-b border-[#D6CFC0] bg-[#F7F5EB]/95 backdrop-blur">

    <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6">

        {{-- CampusRide Brand --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#606C38] text-xl font-bold text-white">
                C
            </div>

            <div>
                <span class="block text-xl font-bold tracking-tight text-[#283618]">
                    CampusRide
                </span>

                <span class="block text-xs text-[#7B806A]">
                    Saurashtra University
                </span>
            </div>

        </a>

        {{-- Desktop Navigation --}}
        <div class="hidden items-center gap-5 text-sm font-medium lg:flex">

            @guest

                <a href="{{ route('home') }}" class="transition hover:text-[#606C38]">
                    Home
                </a>

                <a href="{{ route('home') }}#about" class="transition hover:text-[#606C38]">
                    About
                </a>

                <a href="{{ route('home') }}#how-it-works" class="transition hover:text-[#606C38]">
                    How it Works
                </a>

                <a href="{{ route('home') }}#features" class="transition hover:text-[#606C38]">
                    Features
                </a>

            @endguest

            @auth

                @if ($user->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="transition hover:text-[#606C38]">
                        Admin Dashboard
                    </a>
                @elseif ($user->role === 'student')
                    @if ($verificationStatus === 'verified')
                        <a href="{{ route('student.dashboard') }}" class="transition hover:text-[#606C38]">
                            Dashboard
                        </a>

                        <a href="{{ route('rides.search') }}" class="transition hover:text-[#606C38]">
                            Find a Ride
                        </a>

                        <a href="{{ route('rides.create') }}" class="transition hover:text-[#606C38]">
                            Offer a Ride
                        </a>

                        <a href="{{ route('bookings.mine') }}" class="transition hover:text-[#606C38]">
                            My Bookings
                        </a>

                        <a href="{{ route('rides.index') }}" class="transition hover:text-[#606C38]">
                            My Rides
                        </a>

                        <a href="{{ route('driver.bookings.index') }}" class="transition hover:text-[#606C38]">
                            Booking Requests
                        </a>

                        <a href="{{ route('vehicles.index') }}" class="transition hover:text-[#606C38]">
                            My Vehicles
                        </a>
                    @elseif ($verificationStatus === 'pending')
                        <a href="{{ route('verification.pending') }}" class="transition hover:text-[#606C38]">
                            Verification Status
                        </a>
                    @elseif ($verificationStatus === 'rejected')
                        <a href="{{ route('verification.rejected') }}" class="transition hover:text-[#606C38]">
                            Review Application
                        </a>
                    @else
                        <a href="{{ route('home') }}" class="transition hover:text-[#606C38]">
                            Home
                        </a>
                    @endif
                @endif

            @endauth

        </div>

        {{-- Account Actions --}}
        <div class="flex w-full min-w-0 items-center justify-end gap-3 sm:w-auto sm:shrink-0">

            @guest

                <a href="{{ route('login') }}"
                    class="hidden rounded-lg px-3 py-2 text-sm font-semibold text-[#606C38] transition hover:bg-[#E9E8D8] sm:inline-block">
                    Log in
                </a>

                <a href="{{ route('register') }}"
                    class="rounded-lg bg-[#606C38] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#48552A]">
                    Register
                </a>
            @else
                <span
                    class="min-w-0 max-w-[8rem] whitespace-normal break-words text-right text-xs font-medium leading-tight text-[#48552A] sm:max-w-40 sm:text-sm">
                    {{ $user->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf

                    <button type="submit"
                        class="rounded-lg border border-[#D6CFC0] px-3 py-2 text-sm font-semibold text-[#48552A] transition hover:bg-[#E9E8D8]">
                        Log out
                    </button>
                </form>

            @endguest

        </div>

    </nav>

    {{-- Mobile Navigation --}}
    <div class="border-t border-[#E0DDCF] px-4 py-2 lg:hidden">

        <details class="group">

            <summary
                class="flex cursor-pointer list-none items-center justify-between py-2 text-sm font-semibold text-[#606C38]">

                <span>Menu</span>

                <svg class="h-4 w-4 transition-transform group-open:rotate-180" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />

                </svg>

            </summary>

            <div
                class="grid grid-cols-2 gap-x-4 gap-y-4 border-t border-[#E0DDCF] py-4 text-sm font-medium sm:grid-cols-3">

                @guest

                    <a href="{{ route('home') }}" class="hover:text-[#606C38]">
                        Home
                    </a>

                    <a href="{{ route('home') }}#about" class="hover:text-[#606C38]">
                        About
                    </a>

                    <a href="{{ route('home') }}#how-it-works" class="hover:text-[#606C38]">
                        How it Works
                    </a>

                    <a href="{{ route('home') }}#features" class="hover:text-[#606C38]">
                        Features
                    </a>

                    <a href="{{ route('login') }}" class="hover:text-[#606C38]">
                        Log in
                    </a>

                    <a href="{{ route('register') }}" class="hover:text-[#606C38]">
                        Register
                    </a>

                @endguest

                @auth

                    @if ($user->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="`hover:text-ripe-olive">
                            Admin Dashboard
                        </a>
                    @elseif ($user->role === 'student')
                        @if ($verificationStatus === 'verified')
                            <a href="{{ route('student.dashboard') }}" class="hover:text-[#606C38]">
                                Dashboard
                            </a>

                            <a href="{{ route('rides.search') }}" class="hover:text-[#606C38]">
                                Find a Ride
                            </a>

                            <a href="{{ route('rides.create') }}" class="hover:text-[#606C38]">
                                Offer a Ride
                            </a>

                            <a href="{{ route('bookings.mine') }}" class="hover:text-[#606C38]">
                                My Bookings
                            </a>

                            <a href="{{ route('rides.index') }}" class="hover:text-[#606C38]">
                                My Rides
                            </a>

                            <a href="{{ route('driver.bookings.index') }}" class="hover:text-[#606C38]">
                                Booking Requests
                            </a>

                            <a href="{{ route('vehicles.index') }}" class="hover:text-[#606C38]">
                                My Vehicles
                            </a>
                        @elseif ($verificationStatus === 'pending')
                            <a href="{{ route('verification.pending') }}" class="hover:text-[#606C38]">
                                Verification Status
                            </a>
                        @elseif ($verificationStatus === 'rejected')
                            <a href="{{ route('verification.rejected') }}" class="hover:text-[#606C38]">
                                Review Application
                            </a>
                        @endif
                    @endif

                @endauth

            </div>

        </details>

    </div>

</header>
