@extends('layouts.app')

@section('title', 'Verification Pending | CampusRide')

@section('content')
    <main class="flex min-h-[75vh] items-center justify-center px-6 py-16">
        <div class="w-full max-w-lg rounded-3xl border border-[#E0DDCF] bg-white p-8 text-center shadow-sm md:p-12">

            {{-- Status Icon --}}
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-[#F5EBD2] text-4xl">
                ⏳
            </div>

            {{-- Status Badge --}}
            <span class="mt-6 inline-block rounded-full bg-[#F5EBD2] px-4 py-2 text-sm font-semibold text-[#8A6425]">
                Verification Pending
            </span>

            {{-- Main Message --}}
            <h1 class="mt-6 text-3xl font-bold text-[#283618]">
                Your application is under review.
            </h1>

            <p class="mt-4 leading-7 text-[#727665]">
                Your CampusRide account has been created successfully.
                Our administrator will review your student details before
                granting access to ride-sharing features.
            </p>

            {{-- Next Steps --}}
            <div class="mt-8 rounded-xl bg-[#F7F5EB] p-5 text-left">
                <p class="font-semibold text-[#283618]">
                    What happens next?
                </p>

                <ul class="mt-3 list-inside list-disc space-y-2 text-sm text-[#727665]">
                    <li>Your student details will be reviewed.</li>
                    <li>The administrator will approve or reject your application.</li>
                    <li>You can access ride-sharing features after approval.</li>
                </ul>
            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf

                <button
                    type="submit"
                    class="rounded-xl bg-[#606C38] px-7 py-3 font-semibold text-white transition hover:bg-[#48552A]">
                    Log out
                </button>
            </form>

        </div>
    </main>
@endsection