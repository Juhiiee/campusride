@extends('layouts.app')

@section('title', 'Login | CampusRide')

@section('content')

    <main class="flex min-h-[75vh] items-center justify-center px-4 py-12">

        <div class="w-full max-w-md">

            {{-- Heading --}}
            <div class="mb-8 text-center">

                <div
                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#606C38] text-2xl font-bold text-white shadow-sm">
                    C
                </div>

                <h1 class="mt-4 text-3xl font-bold tracking-tight">
                    Welcome back
                </h1>

                <p class="mt-2 text-[#727665]">
                    Your campus. Your community. Your ride.
                </p>

            </div>


            {{-- Login Card --}}
            <section class="rounded-2xl border border-[#E0DDCF] bg-white p-6 shadow-sm sm:p-9">

                <h2 class="text-2xl font-bold">
                    Log in to CampusRide
                </h2>

                <p class="mb-7 mt-2 text-sm text-[#727665]">
                    Enter your account details to continue.
                </p>


                {{-- Success Message --}}
                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800"
                        role="status">
                        {{ session('status') }}
                    </div>
                @endif


                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">

                        <p class="mb-2 font-semibold">
                            Please check the following:
                        </p>

                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif


                {{-- Login Form --}}
                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">

                    @csrf

                    <div>

                        <label for="email" class="mb-2 block text-sm font-semibold">
                            Email address
                        </label>

                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            autocomplete="username" placeholder="Enter your email"
                            class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 outline-none transition placeholder:text-gray-400 focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">

                        @error('email')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <div>

                        <label for="password" class="mb-2 block text-sm font-semibold">
                            Password
                        </label>

                        <input type="password" id="password" name="password" required autocomplete="current-password"
                            placeholder="Enter your password"
                            class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 outline-none transition placeholder:text-gray-400 focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">

                        <div class="mt-2 text-right">
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-semibold text-[#606C38] hover:underline">
                                Forgot Password?
                            </a>
                        </div>

                        @error('password')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <button type="submit"
                        class="w-full rounded-xl bg-[#606C38] px-5 py-3.5 font-semibold text-white shadow-sm transition hover:bg-[#48552A] focus:outline-none focus:ring-2 focus:ring-[#606C38] focus:ring-offset-2">

                        Log in

                    </button>

                </form>


                {{-- Registration Link --}}
                <p class="mt-7 text-center text-sm text-[#727665]">

                    Don't have an account?

                    <a href="{{ route('register') }}" class="font-semibold text-[#606C38] hover:underline">
                        Register here
                    </a>

                </p>

            </section>


            <p class="mt-6 text-center text-xs text-[#858978]">
                Exclusively for Saurashtra University students.
            </p>

        </div>

    </main>

@endsection
