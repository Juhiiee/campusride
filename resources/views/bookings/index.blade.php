@extends('layouts.app')

@section('title', 'Booking Requests | CampusRide')

@section('content')
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#7A8460]">Driver area</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#283618]">Booking Requests</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-[#737866]">
                    Review and manage students requesting seats on your rides.
                </p>
            </div>

            <a href="{{ route('rides.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-[#D6CFC0] bg-white px-5 py-3 text-sm font-semibold text-[#606C38] transition hover:bg-[#F7F5EB] focus:outline-none focus:ring-2 focus:ring-[#606C38] focus:ring-offset-2">
                View My Rides
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700" role="alert">
                <p class="mb-2 font-semibold">Please review the following:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($bookings->isEmpty())
            <div class="rounded-2xl border border-[#D6CFC0] bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EEF0E7] text-[#606C38]">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 6h13M8 12h13M8 18h13M3.5 6h.01M3.5 12h.01M3.5 18h.01" />
                    </svg>
                </div>
                <h2 class="mt-5 text-xl font-bold text-[#283618]">No booking requests yet</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#737866]">
                    When students request seats on your published rides, their requests will appear here.
                </p>
                <a href="{{ route('rides.index') }}"
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#606C38] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#4F5A2E] focus:outline-none focus:ring-2 focus:ring-[#606C38] focus:ring-offset-2">
                    View My Rides
                </a>
            </div>
        @else
            <div class="space-y-5">
                @foreach ($bookings as $booking)
                    @php
                        $statusStyles = [
                            'pending' => 'border-yellow-200 bg-yellow-50 text-yellow-800',
                            'confirmed' => 'border-green-200 bg-green-50 text-green-800',
                            'rejected' => 'border-red-200 bg-red-50 text-red-700',
                            'cancelled' => 'border-[#D6CFC0] bg-[#F1F0EA] text-[#66695E]',
                        ];

                        $statusStyle = $statusStyles[$booking->status] ?? 'border-gray-200 bg-gray-50 text-gray-700';
                    @endphp

                    <article class="overflow-hidden rounded-2xl border border-[#D6CFC0] bg-white shadow-sm">
                        <div
                            class="flex flex-col gap-4 border-b border-[#E8E4D9] bg-[#FCFBF7] px-5 py-5 sm:flex-row sm:items-start sm:justify-between sm:px-6">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold uppercase tracking-wide text-[#858978]">
                                    Ride #{{ $booking->ride->id }}
                                </p>
                                <h2 class="mt-2 break-words text-lg font-bold text-[#283618]">
                                    {{ $booking->ride->origin }}
                                    <span class="mx-1 text-[#A3B18A]">→</span>
                                    {{ $booking->ride->destination }}
                                </h2>
                            </div>

                            <span
                                class="inline-flex shrink-0 self-start rounded-full border px-3 py-1.5 text-xs font-bold uppercase tracking-wide {{ $statusStyle }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>

                        <div class="grid gap-6 p-5 sm:grid-cols-2 sm:p-6">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#606C38]">Passenger</p>
                                <p class="mt-2 font-semibold text-[#283618]">
                                    {{ $booking->passenger->name ?? 'Unknown student' }}
                                </p>
                                @if ($booking->passenger?->email)
                                    <p class="mt-1 break-all text-sm text-[#858978]">
                                        {{ $booking->passenger->email }}
                                    </p>
                                @endif
                            </div>

                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#606C38]">Seats requested</p>
                                <p class="mt-2 font-semibold text-[#283618]">{{ $booking->seats_requested }}</p>
                            </div>

                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#606C38]">Departure</p>
                                <p class="mt-2 font-semibold text-[#283618]">
                                    {{ $booking->ride->departure_at->format('d M Y, h:i A') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#606C38]">Request submitted
                                </p>
                                <p class="mt-2 font-semibold text-[#283618]">
                                    {{ $booking->created_at->format('d M Y, h:i A') }}
                                </p>
                            </div>

                            {{-- Passenger-specific journey locations --}}
                            <div class="sm:col-span-2 rounded-xl border border-[#D6CFC0] bg-[#F7F5EB] p-4">
                                <p class="mb-3 text-xs font-bold uppercase tracking-[0.14em] text-[#606C38]">
                                    Passenger's requested journey
                                </p>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-[#858978]">Pickup location</p>
                                        <p class="mt-1 break-words text-sm font-semibold text-[#283618]">
                                            {{ $booking->pickup_location ?: 'Not provided' }}
                                        </p>
                                        @if ($booking->pickup_latitude !== null && $booking->pickup_longitude !== null)
                                            <p class="mt-1 text-xs text-[#858978]">
                                                Coordinates: {{ $booking->pickup_latitude }},
                                                {{ $booking->pickup_longitude }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-[#858978]">Drop-off location</p>
                                        <p class="mt-1 break-words text-sm font-semibold text-[#283618]">
                                            {{ $booking->dropoff_location ?: 'Not provided' }}
                                        </p>
                                        @if ($booking->dropoff_latitude !== null && $booking->dropoff_longitude !== null)
                                            <p class="mt-1 text-xs text-[#858978]">
                                                Coordinates: {{ $booking->dropoff_latitude }},
                                                {{ $booking->dropoff_longitude }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($booking->status === 'pending')
                            <div class="border-t border-[#E8E4D9] bg-[#FCFBF7] px-5 py-5 sm:px-6">
                                <p class="mb-4 text-sm leading-6 text-[#737866]">
                                    Review this request and choose whether to confirm or reject it.
                                </p>

                                <div class="flex flex-col gap-3 sm:flex-row">
                                    <form action="{{ route('driver.bookings.confirm', $booking) }}" method="POST"
                                        class="flex-1" onsubmit="return confirm('Confirm this booking request?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="w-full rounded-xl bg-[#606C38] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#4F5A2E] focus:outline-none focus:ring-2 focus:ring-[#606C38] focus:ring-offset-2">
                                            Confirm Booking
                                        </button>
                                    </form>

                                    <form action="{{ route('driver.bookings.reject', $booking) }}" method="POST"
                                        class="flex-1" onsubmit="return confirm('Reject this booking request?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="w-full rounded-xl border border-red-200 bg-white px-5 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300 focus:ring-offset-2">
                                            Reject Request
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @elseif($booking->status === 'confirmed')
                            <div class="border-t border-[#E8E4D9] px-5 py-4 sm:px-6">
                                <p class="text-sm font-medium text-green-700">
                                    <span aria-hidden="true">✓</span> This booking has been confirmed.
                                </p>
                                @if ($booking->approved_at)
                                    <p class="mt-1 text-xs text-[#858978]">
                                        Confirmed on {{ $booking->approved_at->format('d M Y, h:i A') }}
                                    </p>
                                @endif
                            </div>
                        @elseif($booking->status === 'rejected')
                            <div class="border-t border-[#E8E4D9] px-5 py-4 sm:px-6">
                                <p class="text-sm font-medium text-red-700">
                                    This booking request was rejected.
                                </p>
                            </div>
                        @elseif($booking->status === 'cancelled')
                            <div class="border-t border-[#E8E4D9] px-5 py-4 sm:px-6">
                                <p class="text-sm font-medium text-[#66695E]">
                                    This booking was cancelled.
                                </p>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($bookings->hasPages())
                <div class="mt-8">
                    {{ $bookings->links() }}
                </div>
            @endif
        @endif

    </main>
@endsection
