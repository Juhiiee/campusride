@extends('layouts.app')

@section('title', 'Verify Email | CampusRide')

@section('content')

    <main class="flex min-h-[75vh] items-center justify-center px-4 py-12">

        <div class="w-full max-w-md">

            <section class="rounded-2xl border border-[#E0DDCF] bg-white p-6 shadow-sm sm:p-9 text-center">

                <div
                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#606C38] text-2xl font-bold text-white shadow-sm">
                    C
                </div>

                <h1 class="mt-5 text-2xl font-bold">
                    Verify your email address
                </h1>

                <p class="mt-3 text-sm leading-6 text-[#727665]">
                    Thank you for registering with CampusRide.
                    Please click the verification link sent to your email address
                    to activate email verification.
                </p>

                @if (session('status'))
                    <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800"
                        role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (!auth()->user()->hasVerifiedEmail())
                    <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
                        @csrf

                        <button type="submit"
                            class="w-full rounded-xl bg-[#606C38] px-5 py-3.5 font-semibold text-white shadow-sm transition hover:bg-[#48552A]">
                            Resend verification email
                        </button>
                    </form>
                @else
                    <p class="mt-6 text-sm font-semibold text-green-700">
                        Your email address has been verified.
                    </p>

                    <a href="{{ route('login') }}" class="mt-5 inline-block font-semibold text-[#606C38] hover:underline">
                        Continue to login
                    </a>
                @endif

            </section>

        </div>

    </main>

@endsection
