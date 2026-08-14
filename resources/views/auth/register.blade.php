@extends('layouts.app')

@section('content')

<div class="min-h-[calc(100vh-5rem)] bg-[#F4F1E7] px-4 py-8 sm:px-6 lg:px-8">

    {{-- Background decoration --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -left-32 top-20 h-72 w-72 rounded-full bg-[#DCE4D4]/50 blur-3xl"></div>
        <div class="absolute -right-32 bottom-0 h-80 w-80 rounded-full bg-[#DDD8C8]/40 blur-3xl"></div>
    </div>


    {{-- Registration Card --}}
    <div class="relative mx-auto flex min-h-[520px] w-full max-w-4xl overflow-hidden rounded-[24px] border border-[#DDD8C8] bg-white shadow-[0_16px_45px_rgba(47,65,51,0.10)]">

        <div class="grid w-full lg:grid-cols-[1.05fr_0.95fr]">


            {{-- ================================================= --}}
            {{-- LEFT SIDE                                        --}}
            {{-- ================================================= --}}

            <section class="relative overflow-hidden bg-[#E8ECDF] px-7 py-8 sm:px-9 lg:px-10">

                {{-- Decorative circles --}}
                <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-[#D2DCCB]/60"></div>

                <div class="absolute -bottom-20 -left-20 h-56 w-56 rounded-full bg-[#D7DFD0]/50"></div>


                {{-- Brand --}}
                <div class="relative z-10">

                    <a href="{{ url('/') }}" class="inline-block">

                        <div class="text-2xl font-bold tracking-tight text-[#17342C]">
                            CampusRide
                        </div>

                        <div class="mt-1 text-[9px] font-medium uppercase tracking-[0.28em] text-[#667765]">
                            University Carpool
                        </div>

                    </a>

                </div>


                {{-- Main message --}}
                <div class="relative z-10 mt-10 max-w-sm">

                    <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-[#65755F]">
                        Join the campus community
                    </p>

                    <h2 class="mt-3 font-serif text-3xl leading-tight text-[#17342C] sm:text-4xl">
                        Your journey
                        <br>
                        <span class="italic text-[#71816C]">
                            starts here.
                        </span>
                    </h2>

                    <p class="mt-4 max-w-xs text-sm leading-6 text-[#5F6D61]">
                        Create your CampusRide account and connect
                        with students travelling to and from campus.
                    </p>

                </div>


                {{-- ================================================= --}}
                {{-- SIMPLE ROUTE ILLUSTRATION                         --}}
                {{-- ================================================= --}}

                <div class="relative z-10 mt-9">

                    <div class="relative h-28 w-full max-w-sm">

                        <svg
                            viewBox="0 0 400 120"
                            class="absolute inset-0 h-full w-full"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >

                            {{-- Route shadow --}}
                            <path
                                d="M35 82
                                   C95 20, 125 25, 175 58
                                   C220 88, 255 92, 300 45
                                   C325 20, 350 27, 370 38"
                                stroke="#C2CCBC"
                                stroke-width="10"
                                stroke-linecap="round"
                                opacity="0.45"
                            />

                            {{-- Route --}}
                            <path
                                d="M35 82
                                   C95 20, 125 25, 175 58
                                   C220 88, 255 92, 300 45
                                   C325 20, 350 27, 370 38"
                                stroke="#61745F"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-dasharray="7 8"
                            />

                        </svg>


                        {{-- Starting point --}}
                        <div class="absolute bottom-5 left-5 flex flex-col items-center">

                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#61745F] shadow-sm">
                                <div class="h-2.5 w-2.5 rounded-full bg-white"></div>
                            </div>

                            <span class="mt-2 text-[10px] font-medium text-[#536252]">
                                Your location
                            </span>

                        </div>


                        {{-- Destination --}}
                        <div class="absolute right-3 top-2 flex flex-col items-center">

                            <div class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#61745F] bg-[#F4F1E7] shadow-sm">

                                <svg
                                    class="h-4 w-4 text-[#536252]"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"
                                    />

                                    <circle
                                        cx="12"
                                        cy="9"
                                        r="2.3"
                                    />

                                </svg>

                            </div>

                            <span class="mt-2 text-[10px] font-medium text-[#536252]">
                                Campus
                            </span>

                        </div>

                    </div>

                </div>


                {{-- Bottom message --}}
                <div class="absolute bottom-7 left-7 hidden text-xs italic text-[#71816C] sm:block lg:left-10">
                    Better journeys begin together.
                </div>

            </section>



            {{-- ================================================= --}}
            {{-- RIGHT SIDE — REGISTER FORM                       --}}
            {{-- ================================================= --}}

            <section class="flex items-center justify-center bg-[#FFFDF9] px-7 py-8 sm:px-9 lg:px-10">

                <div class="w-full max-w-sm">


                    {{-- Back to login --}}
                    <div class="mb-5">

                        <a
                            href="{{ route('login') }}"
                            class="text-xs font-medium text-[#61745F] transition hover:text-[#17342C]"
                        >
                            ← Back to login
                        </a>

                    </div>


                    {{-- Heading --}}
                    <div class="mb-5">

                        <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-[#71816C]">
                            New here?
                        </p>

                        <h1 class="mt-2 font-serif text-3xl leading-tight text-[#17342C]">
                            Create your account
                        </h1>

                        <p class="mt-2 text-sm leading-5 text-[#687568]">
                            Join your university ride-sharing community.
                        </p>

                    </div>


                    {{-- Validation errors --}}
                    @if ($errors->any())

                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">

                            <ul class="space-y-1">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    {{-- Registration form --}}
                    <form
                        method="POST"
                        action="{{ route('register') }}"
                        class="space-y-3.5"
                    >

                        @csrf


                        {{-- Full Name --}}
                        <div>

                            <label
                                for="name"
                                class="mb-1.5 block text-xs font-semibold text-[#26382E]"
                            >
                                Full Name
                            </label>

                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Your full name"
                                class="w-full rounded-xl border border-[#D9D5C8] bg-[#F8F6EF] px-3.5 py-3 text-sm text-[#26382E] outline-none transition placeholder:text-[#A6AAA2] focus:border-[#61745F] focus:bg-white focus:ring-2 focus:ring-[#DCE4D4]"
                            >

                        </div>


                        {{-- Student ID --}}
                        <div>

                            <label
                                for="student_id"
                                class="mb-1.5 block text-xs font-semibold text-[#26382E]"
                            >
                                Student ID
                            </label>

                            <input
                                id="student_id"
                                name="student_id"
                                type="text"
                                value="{{ old('student_id') }}"
                                required
                                autocomplete="off"
                                placeholder="e.g. 25CS301PG00001"
                                class="w-full rounded-xl border border-[#D9D5C8] bg-[#F8F6EF] px-3.5 py-3 text-sm text-[#26382E] outline-none transition placeholder:text-[#A6AAA2] focus:border-[#61745F] focus:bg-white focus:ring-2 focus:ring-[#DCE4D4]"
                            >

                        </div>


                        {{-- University Email --}}
                        <div>

                            <label
                                for="email"
                                class="mb-1.5 block text-xs font-semibold text-[#26382E]"
                            >
                                University Email
                            </label>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="you@university.edu"
                                class="w-full rounded-xl border border-[#D9D5C8] bg-[#F8F6EF] px-3.5 py-3 text-sm text-[#26382E] outline-none transition placeholder:text-[#A6AAA2] focus:border-[#61745F] focus:bg-white focus:ring-2 focus:ring-[#DCE4D4]"
                            >

                        </div>


                        {{-- Password --}}
                        <div>

                            <label
                                for="password"
                                class="mb-1.5 block text-xs font-semibold text-[#26382E]"
                            >
                                Password
                            </label>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="new-password"
                                placeholder="Create a password"
                                class="w-full rounded-xl border border-[#D9D5C8] bg-[#F8F6EF] px-3.5 py-3 text-sm text-[#26382E] outline-none transition placeholder:text-[#A6AAA2] focus:border-[#61745F] focus:bg-white focus:ring-2 focus:ring-[#DCE4D4]"
                            >

                        </div>


                        {{-- Confirm Password --}}
                        <div>

                            <label
                                for="password_confirmation"
                                class="mb-1.5 block text-xs font-semibold text-[#26382E]"
                            >
                                Confirm Password
                            </label>

                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                autocomplete="new-password"
                                placeholder="Repeat your password"
                                class="w-full rounded-xl border border-[#D9D5C8] bg-[#F8F6EF] px-3.5 py-3 text-sm text-[#26382E] outline-none transition placeholder:text-[#A6AAA2] focus:border-[#61745F] focus:bg-white focus:ring-2 focus:ring-[#DCE4D4]"
                            >

                        </div>


                        {{-- Create Account --}}
                        <button
                            type="submit"
                            class="mt-1 w-full rounded-xl bg-[#61745F] px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-[#50634F] focus:outline-none focus:ring-2 focus:ring-[#61745F] focus:ring-offset-2"
                        >
                            Create account
                        </button>

                    </form>


                    {{-- Login link --}}
                    <div class="mt-5 border-t border-[#E5E0D4] pt-5 text-center">

                        <p class="text-xs text-[#687568]">

                            Already have an account?

                            <a
                                href="{{ route('login') }}"
                                class="ml-1 font-semibold text-[#61745F] transition hover:text-[#17342C]"
                            >
                                Sign in
                            </a>

                        </p>

                    </div>


                    {{-- Tagline --}}
                    <p class="mt-5 text-center font-serif text-xs italic text-[#899287]">
                        Find your way. Share the journey.
                    </p>

                </div>

            </section>

        </div>

    </div>

</div>

@endsection