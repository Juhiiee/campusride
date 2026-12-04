@extends('layouts.app')

@section('title', 'Booking Details | CampusRide')

@section('content')
    @php
        $ride = $booking->ride;
        $passenger = $booking->passenger;
        $driver = $ride?->driver;
        $vehicle = $ride?->vehicle;

        $statusStyles = [
            'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
            'confirmed' => 'bg-[#E9EEDC] text-[#4D592D] border-[#D6DDC5]',
            'rejected' => 'bg-red-50 text-red-700 border-red-200',
            'cancelled' => 'bg-gray-100 text-gray-700 border-gray-200',
        ];

        $statusStyle = $statusStyles[$booking->status] ?? 'bg-gray-100 text-gray-700 border-gray-200';

        $formatMoney = fn($value) => $value !== null ? '₹' . number_format((float) $value, 2) : 'Not available';

        $formatDate = fn($value) => $value ? $value->format('d M Y, h:i A') : 'Not available';
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Back navigation --}}
        <div class="mb-6">
            <a href="{{ route('admin.bookings.index') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-[#606C38] hover:text-[#4D592D]"> Back to
                Booking Management
            </a>
        </div>

        {{-- Page heading --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="mb-2 text-sm font-semibold uppercase tracking-[0.16em] text-[#858978]">
                    Administration
                </p>

                <h1 class="text-3xl font-bold tracking-tight text-[#283618]">
                    Booking Details
                </h1>

                <p class="mt-2 text-sm text-[#727665]">
                    Review booking, passenger, ride and cost information.
                </p>
            </div>

            <span
                class="inline-flex w-fit items-center rounded-full border border-[#D6CFC0] bg-[#F7F5EB] px-4 py-2 text-xs font-semibold text-[#606C38]">
                Read-only administration
            </span>
        </div>

        {{-- Booking overview --}}
        <section class="mb-6 overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">

            <div
                class="flex flex-col gap-4 border-b border-[#E0DDCF] p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#858978]">
                        Booking reference
                    </p>

                    <h2 class="mt-1 text-xl font-bold text-[#283618]">
                        #{{ $booking->id }}
                    </h2>
                </div>

                <span
                    class="inline-flex w-fit items-center rounded-full border px-4 py-2 text-sm font-semibold capitalize {{ $statusStyle }}">
                    {{ $booking->status }}
                </span>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-3 sm:px-6">
                <div>
                    <p class="text-sm text-[#858978]">Seats requested</p>
                    <p class="mt-1 text-xl font-bold text-[#283618]">
                        {{ $booking->seats_requested }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#858978]">Booking submitted</p>
                    <p class="mt-1 font-semibold text-[#283618]">
                        {{ $formatDate($booking->created_at) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#858978]">Driver approval time</p>
                    <p class="mt-1 font-semibold text-[#283618]">
                        {{ $formatDate($booking->approved_at) }}
                    </p>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            {{-- Passenger details --}}
            <section class="rounded-xl border border-[#E0DDCF] bg-white p-5 sm:p-6">
                <h2 class="mb-5 text-lg font-bold text-[#283618]">
                    Passenger Information
                </h2>

                @if ($passenger)
                    <dl class="space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Name</dt>
                            <dd class="text-right font-semibold text-[#283618]">
                                {{ $passenger->name }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Enrollment number</dt>
                            <dd class="text-right font-semibold text-[#283618]">
                                {{ $passenger->studentProfile?->enrollment_number ?? 'Not available' }}
                            </dd>
                        </div>
                    </dl>
                @else
                    <p class="text-sm text-[#727665]">Passenger information is unavailable.</p>
                @endif
            </section>

            {{-- Driver details --}}
            <section class="rounded-xl border border-[#E0DDCF] bg-white p-5 sm:p-6">
                <h2 class="mb-5 text-lg font-bold text-[#283618]">
                    Driver Information
                </h2>

                @if ($driver)
                    <dl class="space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Name</dt>
                            <dd class="text-right font-semibold text-[#283618]">
                                {{ $driver->name }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Enrollment number</dt>
                            <dd class="text-right font-semibold text-[#283618]">
                                {{ $driver->studentProfile?->enrollment_number ?? 'Not available' }}
                            </dd>
                        </div>
                    </dl>
                @else
                    <p class="text-sm text-[#727665]">Driver information is unavailable.</p>
                @endif
            </section>

            {{-- Ride details --}}
            <section class="rounded-xl border border-[#E0DDCF] bg-white p-5 sm:p-6">
                <h2 class="mb-5 text-lg font-bold text-[#283618]">
                    Ride Information
                </h2>

                @if ($ride)
                    <dl class="space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Origin</dt>
                            <dd class="max-w-[65%] text-right font-semibold text-[#283618]">
                                {{ $ride->origin }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Destination</dt>
                            <dd class="max-w-[65%] text-right font-semibold text-[#283618]">
                                {{ $ride->destination }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Departure</dt>
                            <dd class="text-right font-semibold text-[#283618]">
                                {{ $formatDate($ride->departure_at) }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Ride status</dt>
                            <dd class="text-right font-semibold capitalize text-[#283618]">
                                {{ $ride->status }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Total seats offered</dt>
                            <dd class="font-semibold text-[#283618]">
                                {{ $ride->seats_offered }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Distance</dt>
                            <dd class="font-semibold text-[#283618]">
                                {{ $ride->distance_km !== null ? number_format((float) $ride->distance_km, 2) . ' km' : 'Not available' }}
                            </dd>
                        </div>
                    </dl>
                @else
                    <p class="text-sm text-[#727665]">Ride information is unavailable.</p>
                @endif
            </section>

            {{-- Vehicle details --}}
            <section class="rounded-xl border border-[#E0DDCF] bg-white p-5 sm:p-6">
                <h2 class="mb-5 text-lg font-bold text-[#283618]">
                    Vehicle Information
                </h2>

                @if ($vehicle)
                    <dl class="space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Vehicle</dt>
                            <dd class="text-right font-semibold text-[#283618]">
                                {{ trim(($vehicle->make ?? '') . ' ' . ($vehicle->model ?? '')) ?: $vehicle->vehicle_type ?? 'Not available' }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Vehicle type</dt>
                            <dd class="text-right font-semibold capitalize text-[#283618]">
                                {{ $vehicle->vehicle_type ?? 'Not available' }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Registration number</dt>
                            <dd class="text-right font-semibold uppercase text-[#283618]">
                                {{ $vehicle->registration_number ?? 'Not available' }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#858978]">Colour</dt>
                            <dd class="text-right font-semibold text-[#283618]">
                                {{ $vehicle->color ?? 'Not available' }}
                            </dd>
                        </div>
                    </dl>
                @else
                    <p class="text-sm text-[#727665]">Vehicle information is unavailable.</p>
                @endif
            </section>

        </div>

        {{-- Cost details --}}
        @if ($ride)
            <section class="mt-6 rounded-xl border border-[#E0DDCF] bg-white p-5 sm:p-6">
                <h2 class="mb-5 text-lg font-bold text-[#283618]">
                    Ride Cost Information
                </h2>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                    <div class="rounded-lg border border-[#E0DDCF] bg-[#F7F5EB] p-4">
                        <p class="text-sm text-[#727665]">Estimated total ride cost</p>
                        <p class="mt-2 text-xl font-bold text-[#283618]">
                            {{ $formatMoney($ride->total_cost) }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-[#E0DDCF] bg-[#F7F5EB] p-4">
                        <p class="text-sm text-[#727665]">Estimated cost per seat</p>
                        <p class="mt-2 text-xl font-bold text-[#283618]">
                            {{ $formatMoney($ride->cost_per_seat) }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-[#E0DDCF] bg-[#F7F5EB] p-4">
                        <p class="text-sm text-[#727665]">Cost per kilometre</p>
                        <p class="mt-2 text-xl font-bold text-[#283618]">
                            {{ $formatMoney($ride->cost_per_km) }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-[#E0DDCF] bg-[#F7F5EB] p-4">
                        <p class="text-sm text-[#727665]">Requested seats</p>
                        <p class="mt-2 text-xl font-bold text-[#283618]">
                            {{ $booking->seats_requested }}
                        </p>
                    </div>

                </div>

                @if ($ride->notes)
                    <div class="mt-5 border-t border-[#E0DDCF] pt-4">
                        <p class="text-sm font-semibold text-[#606C38]">Driver's ride notes</p>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#727665]">
                            {{ $ride->notes }}
                        </p>
                    </div>
                @endif
            </section>
        @endif

        {{-- Administrative notice --}}
        <div class="mt-6 rounded-xl border border-[#D6CFC0] bg-[#F7F5EB] p-4 sm:p-5">
            <p class="text-sm font-semibold text-[#283618]">
                Administrative oversight
            </p>
            <p class="mt-1 text-sm leading-6 text-[#727665]">
                This page is for reviewing booking information only. Routine booking
                decisions remain with the passenger and driver. Any exceptional
                administrative intervention must follow the platform's authorised
                review and audit procedures.
            </p>
        </div>

    </div>
@endsection
