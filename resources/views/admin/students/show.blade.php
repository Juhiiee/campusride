@extends('layouts.app')

@section('title', 'Student Details | CampusRide')

@section('content')
@php
    $verificationClasses = [
        'verified' => 'bg-[#E9EEDC] text-[#40512A]',
        'pending' => 'bg-[#F5EBD2] text-[#8A6425]',
        'rejected' => 'bg-red-50 text-red-700',
    ];

    $bookingStatusClasses = [
        'confirmed' => 'bg-[#E9EEDC] text-[#40512A]',
        'pending' => 'bg-[#F5EBD2] text-[#8A6425]',
        'rejected' => 'bg-red-50 text-red-700',
        'cancelled' => 'bg-gray-100 text-gray-700',
    ];

    $rideStatusClasses = [
        'scheduled' => 'bg-blue-50 text-blue-700',
        'completed' => 'bg-[#E9EEDC] text-[#40512A]',
        'cancelled' => 'bg-red-50 text-red-700',
    ];

    $user = $studentProfile->user;
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <section class="mb-8">
        <a
            href="{{ route('admin.students.index') }}"
            class="text-sm font-medium text-[#606C38] transition hover:text-[#40512A]"
        >
            Back to Student Directory
        </a>

        <div class="mt-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-[#7B806A]">
                    Administration / Student Records
                </p>

                <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#283618]">
                    Student Details
                </h1>

                <p class="mt-2 text-sm text-[#727665]">
                    Review the student's account, verification history and CampusRide activity.
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full px-3 py-1.5 text-xs font-semibold {{ $verificationClasses[$studentProfile->verification_status] ?? 'bg-gray-100 text-gray-700' }}">
                {{ ucfirst($studentProfile->verification_status) }} Student Verification
            </span>
        </div>
    </section>

    {{-- Student summary --}}
    <section class="mb-6 rounded-xl border border-[#E0DDCF] bg-white p-6">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold text-[#283618]">
                    {{ $user?->name ?? 'User unavailable' }}
                </h2>

                <p class="mt-1 break-all text-sm text-[#727665]">
                    {{ $user?->email ?? 'No email available' }}
                </p>

                <p class="mt-2 text-sm text-[#858978]">
                    Enrollment Number:
                    <span class="font-semibold text-[#283618]">
                        {{ $studentProfile->enrollment_number }}
                    </span>
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @if ($user?->is_active)
                    <span class="rounded-full bg-[#E9EEDC] px-3 py-1.5 text-xs font-semibold text-[#40512A]">
                        Active Account
                    </span>
                @else
                    <span class="rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700">
                        Inactive Account
                    </span>
                @endif

                @if ($user?->email_verified_at)
                    <span class="rounded-full bg-[#E9EEDC] px-3 py-1.5 text-xs font-semibold text-[#40512A]">
                        Email Verified
                    </span>
                @else
                    <span class="rounded-full bg-[#F5EBD2] px-3 py-1.5 text-xs font-semibold text-[#8A6425]">
                        Email Not Verified
                    </span>
                @endif
            </div>
        </div>
    </section>

    {{-- Overview cards --}}
    <section class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
            <p class="text-sm text-[#727665]">Registered Vehicles</p>
            <p class="mt-3 text-3xl font-bold tabular-nums text-[#283618]">
                {{ $activityStatistics['vehicles'] }}
            </p>
        </article>

        <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
            <p class="text-sm text-[#727665]">Rides Offered</p>
            <p class="mt-3 text-3xl font-bold tabular-nums text-[#283618]">
                {{ $activityStatistics['rides'] }}
            </p>
        </article>

        <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
            <p class="text-sm text-[#727665]">Bookings Made</p>
            <p class="mt-3 text-3xl font-bold tabular-nums text-[#283618]">
                {{ $activityStatistics['bookings'] }}
            </p>
        </article>

        <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
            <p class="text-sm text-[#727665]">Confirmed Bookings</p>
            <p class="mt-3 text-3xl font-bold tabular-nums text-[#40512A]">
                {{ $activityStatistics['confirmed_bookings'] }}
            </p>
        </article>
    </section>

    {{-- Personal and verification information --}}
    <section class="mb-8 grid gap-6 lg:grid-cols-2">

        <article class="rounded-xl border border-[#E0DDCF] bg-white p-6">
            <h2 class="text-lg font-bold text-[#283618]">
                Personal Information
            </h2>

            <dl class="mt-5 space-y-4">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Full Name</dt>
                    <dd class="mt-1 text-sm font-semibold text-[#283618]">{{ $user?->name ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Email Address</dt>
                    <dd class="mt-1 break-all text-sm text-[#283618]">{{ $user?->email ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Enrollment Number</dt>
                    <dd class="mt-1 text-sm text-[#283618]">{{ $studentProfile->enrollment_number }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Department</dt>
                    <dd class="mt-1 text-sm text-[#283618]">{{ $studentProfile->department }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Programme</dt>
                    <dd class="mt-1 text-sm text-[#283618]">{{ $studentProfile->program }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Registered On</dt>
                    <dd class="mt-1 text-sm text-[#283618]">{{ $user?->created_at?->format('d M Y, h:i A') ?? '—' }}</dd>
                </div>
            </dl>
        </article>

        <article class="rounded-xl border border-[#E0DDCF] bg-white p-6">
            <h2 class="text-lg font-bold text-[#283618]">
                Verification Information
            </h2>

            <dl class="mt-5 space-y-4">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Student Verification</dt>
                    <dd class="mt-1">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $verificationClasses[$studentProfile->verification_status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($studentProfile->verification_status) }}
                        </span>
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Email Verification</dt>
                    <dd class="mt-1">
                        @if ($user?->email_verified_at)
                            <span class="text-sm font-semibold text-[#40512A]">Verified</span>
                        @else
                            <span class="text-sm font-semibold text-[#8A6425]">Not verified</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Email Verified At</dt>
                    <dd class="mt-1 text-sm text-[#283618]">{{ $user?->email_verified_at?->format('d M Y, h:i A') ?? 'Not verified' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Student Verified At</dt>
                    <dd class="mt-1 text-sm text-[#283618]">{{ $studentProfile->verified_at?->format('d M Y, h:i A') ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Verified By (User ID)</dt>
                    <dd class="mt-1 text-sm text-[#283618]">{{ $studentProfile->verified_by ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[#858978]">Account Status</dt>
                    <dd class="mt-1 text-sm font-semibold {{ $user?->is_active ? 'text-[#40512A]' : 'text-gray-600' }}">
                        {{ $user?->is_active ? 'Active' : 'Inactive' }}
                    </dd>
                </div>
            </dl>

            @if ($studentProfile->proof_document_path)
                <div class="mt-6 border-t border-[#E0DDCF] pt-5">
                    <a
                        href="{{ route('admin.students.document', $studentProfile) }}"
                        class="inline-flex rounded-lg border border-[#A3B18A] bg-[#E9EEDC] px-4 py-2.5 text-sm font-semibold text-[#40512A] transition hover:bg-[#DCE5CA]"
                    >
                        Download Supporting Document
                    </a>
                </div>
            @endif
        </article>

    </section>

    {{-- Verification history --}}
    <section class="mb-8 overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">
        <div class="border-b border-[#E0DDCF] px-6 py-5">
            <h2 class="text-lg font-bold text-[#283618]">Verification History</h2>
            <p class="mt-1 text-sm text-[#858978]">Previous administrator review decisions.</p>
        </div>

        @if ($studentProfile->verificationReviews->isNotEmpty())
            <div class="divide-y divide-[#E0DDCF]">
                @foreach ($studentProfile->verificationReviews->sortByDesc('reviewed_at') as $review)
                    <div class="px-6 py-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="text-sm font-semibold text-[#283618]">
                                {{ ucfirst($review->decision) }}
                            </span>

                            <span class="text-xs text-[#858978]">
                                {{ $review->reviewed_at?->format('d M Y, h:i A') ?? 'Date unavailable' }}
                            </span>
                        </div>

                        <p class="mt-2 text-xs text-[#858978]">
                            Reviewed by user ID: {{ $review->reviewed_by ?? '—' }}
                        </p>

                        @if ($review->remarks)
                            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-[#727665]">
                                {{ $review->remarks }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-10 text-center text-sm text-[#858978]">
                No verification review history is available.
            </div>
        @endif
    </section>

    {{-- Registered vehicles --}}
    <section class="mb-8 overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">
        <div class="border-b border-[#E0DDCF] px-6 py-5">
            <h2 class="text-lg font-bold text-[#283618]">Registered Vehicles</h2>
            <p class="mt-1 text-sm text-[#858978]">Vehicles associated with this student account.</p>
        </div>

        @if ($vehicles->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">
                    <thead class="bg-[#F7F5EB] text-[#283618]">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Registration Number</th>
                            <th class="px-6 py-3 font-semibold">Vehicle Type</th>
                            <th class="px-6 py-3 font-semibold">Make / Model</th>
                            <th class="px-6 py-3 font-semibold">Colour</th>
                            <th class="px-6 py-3 font-semibold">Seat Capacity</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E0DDCF]">
                        @foreach ($vehicles as $vehicle)
                            <tr>
                                <td class="px-6 py-4 font-medium text-[#283618]">{{ $vehicle->registration_number }}</td>
                                <td class="px-6 py-4 text-[#727665]">{{ $vehicle->vehicle_type }}</td>
                                <td class="px-6 py-4 text-[#727665]">{{ trim(($vehicle->make ?? '') . ' ' . ($vehicle->model ?? '')) ?: '—' }}</td>
                                <td class="px-6 py-4 text-[#727665]">{{ $vehicle->color ?? '—' }}</td>
                                <td class="px-6 py-4 text-[#727665]">{{ $vehicle->seat_capacity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-10 text-center text-sm text-[#858978]">
                This student has not registered any vehicles.
            </div>
        @endif
    </section>

    {{-- Rides offered --}}
    <section class="mb-8 overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">
        <div class="border-b border-[#E0DDCF] px-6 py-5">
            <h2 class="text-lg font-bold text-[#283618]">Rides Offered</h2>
            <p class="mt-1 text-sm text-[#858978]">Ride listings created by this student.</p>
        </div>

        @if ($rides->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-[#F7F5EB] text-[#283618]">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Route</th>
                            <th class="px-6 py-3 font-semibold">Departure</th>
                            <th class="px-6 py-3 font-semibold">Vehicle</th>
                            <th class="px-6 py-3 font-semibold">Distance</th>
                            <th class="px-6 py-3 font-semibold">Confirmed Bookings</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E0DDCF]">
                        @foreach ($rides as $ride)
                            <tr>
                                <td class="px-6 py-4 font-medium text-[#283618]">
                                    {{ $ride->origin }} to {{ $ride->destination }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-[#727665]">
                                    {{ $ride->departure_at?->format('d M Y, h:i A') ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-[#727665]">
                                    {{ $ride->vehicle?->registration_number ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-[#727665]">
                                    {{ $ride->distance_km !== null ? number_format((float) $ride->distance_km, 2) . ' km' : '—' }}
                                </td>
                                <td class="px-6 py-4 text-[#727665]">
                                    {{ $ride->confirmed_bookings_count }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $rideStatusClasses[$ride->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($ride->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#E0DDCF] px-6 py-4">
                {{ $rides->links() }}
            </div>
        @else
            <div class="px-6 py-10 text-center text-sm text-[#858978]">
                This student has not offered any rides.
            </div>
        @endif
    </section>

    {{-- Passenger bookings --}}
    <section class="mb-8 overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">
        <div class="border-b border-[#E0DDCF] px-6 py-5">
            <h2 class="text-lg font-bold text-[#283618]">Bookings Made</h2>
            <p class="mt-1 text-sm text-[#858978]">Ride booking requests submitted by this student as a passenger.</p>
        </div>

        @if ($bookings->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-[#F7F5EB] text-[#283618]">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Route</th>
                            <th class="px-6 py-3 font-semibold">Driver</th>
                            <th class="px-6 py-3 font-semibold">Departure</th>
                            <th class="px-6 py-3 font-semibold">Seats</th>
                            <th class="px-6 py-3 font-semibold">Booking Date</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E0DDCF]">
                        @foreach ($bookings as $booking)
                            <tr>
                                <td class="px-6 py-4 font-medium text-[#283618]">
                                    {{ $booking->ride?->origin ?? 'Unknown' }}
                                    to
                                    {{ $booking->ride?->destination ?? 'Unknown' }}
                                </td>
                                <td class="px-6 py-4 text-[#727665]">
                                    {{ $booking->ride?->driver?->name ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-[#727665]">
                                    {{ $booking->ride?->departure_at?->format('d M Y, h:i A') ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-[#727665]">
                                    {{ $booking->seats_requested }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-[#727665]">
                                    {{ $booking->created_at?->format('d M Y') ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $bookingStatusClasses[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#E0DDCF] px-6 py-4">
                {{ $bookings->links() }}
            </div>
        @else
            <div class="px-6 py-10 text-center text-sm text-[#858978]">
                This student has not made any bookings.
            </div>
        @endif
    </section>

    <div class="flex justify-start">
        <a
            href="{{ route('admin.students.index') }}"
            class="rounded-lg border border-[#D6CFC0] px-5 py-2.5 text-sm font-semibold text-[#283618] transition hover:bg-[#F7F5EB]"
        >
            Back to Student Directory
        </a>
    </div>

</div>
@endsection