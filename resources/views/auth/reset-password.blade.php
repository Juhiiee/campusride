@extends('layouts.app')

@section('title', 'Reset Password | CampusRide')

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
                    Create a new password
                </h1>

                <p class="mt-2 text-[#727665]">
                    Choose a secure password for your CampusRide account.
                </p>

            </div>


            {{-- Reset Password Card --}}
            <section class="rounded-2xl border border-[#E0DDCF] bg-white p-6 shadow-sm sm:p-9">

                <h2 class="text-2xl font-bold">
                    Reset Password
                </h2>

                <p class="mb-7 mt-2 text-sm text-[#727665]">
                    Enter your new password below.
                </p>


                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">

                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif


                {{-- Reset Password Form --}}
                <form method="POST" action="{{ route('password.update') }}" class="space-y-5">

                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>

                        <label for="email" class="mb-2 block text-sm font-semibold">
                            Email address
                        </label>

                        <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required
                            autocomplete="email" placeholder="Enter your email"
                            class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 outline-none transition placeholder:text-gray-400 focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">

                    </div>


                    <div>

                        <label for="password" class="mb-2 block text-sm font-semibold">
                            New password
                        </label>

                        <input type="password" id="password" name="password" required autocomplete="new-password"
                            placeholder="Enter your new password"
                            class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 outline-none transition placeholder:text-gray-400 focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">

                    </div>


                    <div>

                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold">
                            Confirm new password
                        </label>

                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            autocomplete="new-password" placeholder="Re-enter your new password"
                            class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 outline-none transition placeholder:text-gray-400 focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">

                    </div>


                    <button type="submit"
                        class="w-full rounded-xl bg-[#606C38] px-5 py-3.5 font-semibold text-white shadow-sm transition hover:bg-[#48552A] focus:outline-none focus:ring-2 focus:ring-[#606C38] focus:ring-offset-2">

                        Reset Password

                    </button>

                </form>

            </section>


            <p class="mt-6 text-center text-xs text-[#858978]">
                Exclusively for Saurashtra University students.
            </p>

        </div>

    </main>

@endsection
