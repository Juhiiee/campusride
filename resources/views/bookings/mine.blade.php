@extends('layouts.app')

@section('title', 'My Bookings | CampusRide')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#7A8460]">Passenger area</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#283618]">My Bookings</h1>
            <p class="mt-2 text-sm text-[#737866]">
                Track your ride requests and confirmed bookings.
            </p>
        </div>

        <a href="{{ route('rides.search') }}"
           class="inline-flex items-center justify-center rounded-xl bg-[#606C38] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#4F5A2E] focus:outline-none focus:ring-2 focus:ring-[#606C38] focus:ring-offset-2">
            Find a Ride
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700" role="alert">
            <p class="mb-2 font-semibold">Please review the following:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @forelse($bookings as $booking)

        @php
            $ride = $booking->ride;

            $passengerContribution = $booking->contributions->first();
            $driverContribution = $ride->contributions->first();

            $statusStyles = [
                'pending' => 'border-yellow-200 bg-yellow-50 text-yellow-800',
                'confirmed' => 'border-green-200 bg-green-50 text-green-800',
                'rejected' => 'border-red-200 bg-red-50 text-red-700',
                'cancelled' => 'border-[#D6CFC0] bg-[#F1F0EA] text-[#66695E]',
            ];

            $statusStyle = $statusStyles[$booking->status]
                ?? 'border-gray-200 bg-gray-50 text-gray-700';

            $canCancel = in_array($booking->status, ['pending', 'confirmed'], true)
                && $ride->status === 'scheduled'
                && $ride->departure_at
                && $ride->departure_at->isFuture();
        @endphp

        <section class="mb-6 overflow-hidden rounded-2xl border border-[#D6CFC0] bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E8E4D9] bg-[#FCFBF7] px-5 py-5 sm:px-6">
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#858978]">
                        Booking #{{ $booking->id }}
                    </p>
                    <h2 class="mt-1 break-words text-lg font-bold text-[#283618]">
                        {{ $ride->origin }} <span class="mx-1 text-[#A3B18A]">→</span> {{ $ride->destination }}
                    </h2>
                </div>

                <span class="inline-flex shrink-0 items-center rounded-full border px-3 py-1.5 text-xs font-bold uppercase tracking-wide {{ $statusStyle }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

            <div class="grid gap-8 p-5 sm:p-6 lg:grid-cols-2">

                <div>
                    <h3 class="mb-4 text-xs font-bold uppercase tracking-[0.16em] text-[#606C38]">
                        Ride Details
                    </h3>

                    <dl class="space-y-3 text-sm">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-[#858978]">Driver</dt>
                            <dd class="text-right font-semibold text-[#283618]">{{ $ride->driver->name }}</dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-[#858978]">Vehicle</dt>
                            <dd class="text-right font-semibold text-[#283618]">
                                {{ $ride->vehicle->make ?? '' }}
                                {{ $ride->vehicle->model ?? $ride->vehicle->vehicle_type }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-[#858978]">Registration</dt>
                            <dd class="text-right font-semibold text-[#283618]">{{ $ride->vehicle->registration_number }}</dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-[#858978]">Departure</dt>
                            <dd class="text-right font-semibold text-[#283618]">
                                {{ $ride->departure_at->format('d M Y, h:i A') }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-[#858978]">Seats requested</dt>
                            <dd class="text-right font-semibold text-[#283618]">{{ $booking->seats_requested }}</dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-[#858978]">Route distance</dt>
                            <dd class="text-right font-semibold text-[#283618]">
                                {{ $ride->distance_km !== null
                                    ? number_format((float) $ride->distance_km, 2) . ' km'
                                    : 'Not available' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h3 class="mb-4 text-xs font-bold uppercase tracking-[0.16em] text-[#606C38]">
                        Cost Contribution
                    </h3>

                    @if($booking->status === 'confirmed' && $passengerContribution)
                        <div class="rounded-xl border border-[#E5E2D7] bg-[#F7F5EB] p-4 sm:p-5">
                            <div class="flex items-center justify-between gap-4 border-b border-[#D6CFC0] pb-4">
                                <span class="text-sm font-medium text-[#66695E]">Your contribution</span>
                                <span class="text-xl font-bold tabular-nums text-[#606C38]">
                                    ₹{{ number_format($passengerContribution->amount_paise / 100, 2) }}
                                </span>
                            </div>

                            @if($driverContribution)
                                <div class="flex items-center justify-between gap-4 pt-4">
                                    <span class="text-sm text-[#66695E]">Driver's contribution</span>
                                    <span class="font-semibold tabular-nums text-[#283618]">
                                        ₹{{ number_format($driverContribution->amount_paise / 100, 2) }}
                                    </span>
                                </div>
                            @endif

                            <p class="mt-4 text-xs leading-5 text-[#737866]">
                                This is an estimated cost-sharing contribution based on the confirmed ride participants and occupied seats.
                            </p>
                        </div>

                    @elseif($booking->status === 'pending')
                        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4 text-sm leading-6 text-yellow-900">
                            <p class="font-semibold">Awaiting driver approval</p>
                            <p class="mt-1">Your request is pending. Your contribution will be calculated after the driver confirms it.</p>
                        </div>

                    @elseif($booking->status === 'cancelled')
                        <div class="rounded-xl border border-[#D6CFC0] bg-[#F5F4EF] p-4 text-sm leading-6 text-[#66695E]">
                            This booking has been cancelled. Its previous contribution allocation is no longer current.
                        </div>

                    @elseif($booking->status === 'rejected')
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm leading-6 text-red-800">
                            The driver did not approve this booking request.
                        </div>

                    @else
                        <div class="rounded-xl border border-[#D6CFC0] bg-[#F5F4EF] p-4 text-sm leading-6 text-[#66695E]">
                            No current contribution is available for this booking.
                        </div>
                    @endif
                </div>

            </div>

            @if($canCancel)
                <div class="flex justify-end border-t border-[#E8E4D9] bg-[#FCFBF7] px-5 py-4 sm:px-6">
                    <form action="{{ route('bookings.cancel', $booking) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300 focus:ring-offset-2">
                            Cancel Booking
                        </button>
                    </form>
                </div>
            @endif

        </section>

    @empty
        <div class="rounded-2xl border border-[#D6CFC0] bg-white px-6 py-16 text-center shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EEF0E7] text-[#606C38]">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5V7.8A1.8 1.8 0 0 1 4.8 6h14.4A1.8 1.8 0 0 1 21 7.8v5.7M3 13.5h18M3 13.5l1.2 4.2A1.8 1.8 0 0 0 6 19h12a1.8 1.8 0 0 0 1.8-1.3l1.2-4.2M7 10h.01M17 10h.01"/>
                </svg>
            </div>
            <h2 class="mt-5 text-xl font-bold text-[#283618]">No bookings yet</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#737866]">
                You haven't requested a seat on any rides yet. Find a ride to get started.
            </p>
            <a href="{{ route('rides.search') }}"
               class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#606C38] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#4F5A2E] focus:outline-none focus:ring-2 focus:ring-[#606C38] focus:ring-offset-2">
                Explore Available Rides
            </a>
        </div>
    @endforelse

    @if($bookings->hasPages())
        <div class="mt-8">
            {{ $bookings->links() }}
        </div>
    @endif

</main>
@endsection