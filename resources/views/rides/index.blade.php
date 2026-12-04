@extends('layouts.app')

@section('title', 'My Rides | CampusRide')

@section('content')
    <main class="mx-auto max-w-7xl px-5 py-10">

        {{-- Page Header --}}
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="mb-2 text-sm font-semibold tracking-wide text-[#606C38]">
                    DRIVER PORTAL
                </p>

                <h1 class="text-3xl font-bold text-[#283618]">
                    My Rides
                </h1>

                <p class="mt-2 text-[#727665]">
                    Manage the rides you have published.
                </p>
            </div>

            <a href="{{ route('rides.create') }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#606C38] px-6 py-3 font-semibold text-white transition hover:bg-[#48552A]">
                + Publish a Ride
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="mb-2 font-semibold">
                    Please correct the following:
                </p>

                <ul class="list-disc space-y-1 pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Rides --}}
        @if ($rides->isEmpty())

            {{-- Empty State --}}
            <div class="rounded-2xl border border-[#D6CFC0] bg-white p-10 text-center shadow-sm">
                <div class="mb-5 text-5xl">🚗</div>

                <h2 class="mb-2 text-xl font-bold text-[#283618]">
                    No rides published yet
                </h2>

                <p class="mb-6 text-[#727665]">
                    Start sharing your journey with fellow
                    Saurashtra University students.
                </p>

                <a href="{{ route('rides.create') }}"
                    class="inline-block rounded-xl bg-[#606C38] px-6 py-3 font-semibold text-white transition hover:bg-[#48552A]">
                    Publish Your First Ride
                </a>
            </div>
        @else
            {{-- Ride Cards --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                @foreach ($rides as $ride)
                    @php
                        $canStart =
                            $ride->status === 'scheduled' &&
                            $ride->departure_at->isPast() &&
                            (int) $ride->pending_bookings_count === 0;

                        $canComplete = $ride->status === 'started';
                    @endphp

                    <article class="rounded-2xl border border-[#D6CFC0] bg-white p-6 shadow-sm">

                        {{-- Route Header --}}
                        <div class="mb-5 flex items-start justify-between gap-3">

                            <div class="min-w-0">

                                {{-- Ride Status --}}
                                @if ($ride->status === 'completed')
                                    <span
                                        class="inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-green-800">
                                        Completed
                                    </span>
                                @elseif ($ride->status === 'started')
                                    <span
                                        class="inline-block rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-blue-800">
                                        In Progress
                                    </span>
                                @elseif ($ride->status === 'cancelled')
                                    <span
                                        class="inline-block rounded-full bg-red-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-red-800">
                                        Cancelled
                                    </span>
                                @else
                                    <span
                                        class="inline-block rounded-full bg-[#F5EBD2] px-3 py-1 text-xs font-semibold uppercase tracking-wide text-[#8A6425]">
                                        Scheduled
                                    </span>
                                @endif

                                <h2 class="mt-2 break-words text-lg font-bold text-[#283618]">
                                    {{ $ride->origin }}

                                    <span class="text-[#606C38]">→</span>

                                    {{ $ride->destination }}
                                </h2>
                            </div>

                            <span class="whitespace-nowrap rounded-full bg-[#F7F5EB] px-3 py-1 text-xs text-[#727665]">
                                Ride #{{ $ride->id }}
                            </span>

                        </div>

                        {{-- Ride Information --}}
                        <div class="space-y-4 text-sm">

                            <div class="flex justify-between gap-4">
                                <span class="text-[#858978]">Departure</span>

                                <span class="text-right font-medium text-[#283618]">
                                    {{ $ride->departure_at->format('d M Y, h:i A') }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-[#858978]">Vehicle</span>

                                <span class="text-right font-medium text-[#283618]">
                                    {{ $ride->vehicle->registration_number ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-[#858978]">Passenger seats offered</span>

                                <span class="font-medium text-[#283618]">
                                    {{ $ride->seats_offered }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-[#858978]">Route distance</span>

                                <span class="font-medium text-[#283618]">
                                    {{ $ride->distance_km !== null ? number_format((float) $ride->distance_km, 3) . ' km' : 'Not available' }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-[#858978]">Cost per kilometre</span>

                                <span class="font-medium text-[#283618]">
                                    {{ $ride->cost_per_km !== null ? '₹' . number_format((float) $ride->cost_per_km, 2) : 'Not available' }}
                                </span>
                            </div>

                            {{-- Total Trip Cost --}}
                            <div class="mt-2 border-t border-[#D6CFC0] pt-4">

                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-[#283618]">
                                            Estimated total trip cost
                                        </p>

                                        <p class="mt-1 text-xs text-[#858978]">
                                            Distance × cost per kilometre
                                        </p>
                                    </div>

                                    <span class="whitespace-nowrap text-xl font-bold text-[#606C38]">
                                        ₹{{ number_format((float) $ride->total_cost, 2) }}
                                    </span>
                                </div>

                            </div>

                        </div>

                        {{-- Additional Information --}}
                        @if ($ride->notes)
                            <div class="mt-5 border-t border-[#D6CFC0] pt-4">
                                <p class="mb-2 text-xs font-semibold text-[#858978]">
                                    Additional Information
                                </p>

                                <p class="text-sm leading-6 text-[#727665]">
                                    {{ $ride->notes }}
                                </p>
                            </div>
                        @endif

                        {{-- Booking Requests Information --}}
                        @if ($ride->status === 'scheduled' && $ride->pending_bookings_count > 0)
                            <div class="mt-5 rounded-xl border border-yellow-200 bg-yellow-50 p-4">

                                <p class="text-sm font-semibold text-yellow-800">
                                    {{ $ride->pending_bookings_count }}
                                    pending booking request(s)
                                </p>

                                <p class="mt-1 text-xs text-yellow-700">
                                    Confirm or reject all pending requests before starting this ride.
                                </p>

                                <a href="{{ route('driver.bookings.index') }}"
                                    class="mt-3 inline-block text-sm font-semibold text-[#606C38] hover:underline">
                                    Manage booking requests →
                                </a>

                            </div>
                        @endif

                        {{-- Start Ride Action --}}
                        @if ($canStart)
                            <div class="mt-5 border-t border-[#D6CFC0] pt-5">

                                <p class="mb-3 text-sm text-[#727665]">
                                    Departure time has arrived and all pending booking requests have been resolved.
                                </p>

                                <form action="{{ route('rides.start', $ride) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to start this ride?')">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="w-full rounded-xl bg-[#606C38] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#48552A]">
                                        Start Ride
                                    </button>

                                </form>

                            </div>
                        @elseif ($ride->status === 'scheduled' && $ride->departure_at->isFuture())
                            <div class="mt-5 border-t border-[#D6CFC0] pt-4">
                                <p class="text-xs text-[#858978]">
                                    You can start this ride once its departure time arrives.
                                </p>
                            </div>
                        @elseif ($ride->status === 'scheduled' && $ride->pending_bookings_count > 0)
                            <div class="mt-5 border-t border-[#D6CFC0] pt-4">
                                <p class="text-xs text-[#858978]">
                                    Resolve all pending booking requests before starting this ride.
                                </p>
                            </div>
                        @endif

                        {{-- Complete Ride Action --}}
                        @if ($canComplete)
                            <div class="mt-5 border-t border-[#D6CFC0] pt-5">

                                <p class="mb-3 text-sm text-[#727665]">
                                    This ride is in progress. Mark it as completed when the journey has finished.
                                </p>

                                <form action="{{ route('rides.complete', $ride) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to mark this ride as completed? This action cannot be undone.')">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="w-full rounded-xl bg-green-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-800">
                                        Mark as Completed
                                    </button>

                                </form>

                            </div>
                        @endif

                        {{-- Completed Ride Information --}}
                        @if ($ride->status === 'completed')
                            <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4">
                                <p class="text-sm font-semibold text-green-800">
                                    This ride has been completed.
                                </p>

                                <p class="mt-1 text-xs text-green-700">
                                    Its cost contribution records have been preserved.
                                </p>
                            </div>
                        @endif

                    </article>
                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $rides->links() }}
            </div>

        @endif

    </main>
@endsection
