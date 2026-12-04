@extends('layouts.app')

@section('title', 'Admin Dashboard | CampusRide')

@section('content')

    @php
        $statSections = [
            [
                'title' => 'Student Management',
                'description' => 'Student registration and verification overview.',
                'cards' => [
                    [
                        'label' => 'Total Students',
                        'value' => $statistics['total_students'],
                        'description' => 'Registered student profiles',
                    ],
                    [
                        'label' => 'Active Students',
                        'value' => $statistics['active_students'],
                        'description' => 'Currently active accounts',
                    ],
                    [
                        'label' => 'Inactive Students',
                        'value' => $statistics['inactive_students'],
                        'description' => 'Deactivated accounts',
                    ],
                    [
                        'label' => 'Eligible Students',
                        'value' => $statistics['eligible_students'],
                        'description' => 'Available enrollment records',
                    ],
                ],
            ],
            [
                'title' => 'Verification Overview',
                'description' => 'Current status of student verification applications.',
                'cards' => [
                    [
                        'label' => 'Pending Applications',
                        'value' => $statistics['pending_students'],
                        'description' => 'Awaiting administrator review',
                    ],
                    [
                        'label' => 'Verified Students',
                        'value' => $statistics['verified_students'],
                        'description' => 'Approved student accounts',
                    ],
                    [
                        'label' => 'Rejected Applications',
                        'value' => $statistics['rejected_students'],
                        'description' => 'Applications not approved',
                    ],
                ],
            ],
            [
                'title' => 'Vehicle Management',
                'description' => 'Registered vehicles across the platform.',
                'cards' => [
                    [
                        'label' => 'Registered Vehicles',
                        'value' => $statistics['total_vehicles'],
                        'description' => 'Total registered vehicles',
                    ],
                ],
            ],
            [
                'title' => 'Ride Management',
                'description' => 'Ride activity and current ride statuses.',
                'cards' => [
                    [
                        'label' => 'Total Rides',
                        'value' => $statistics['total_rides'],
                        'description' => 'All recorded rides',
                    ],
                    [
                        'label' => 'Scheduled Rides',
                        'value' => $statistics['scheduled_rides'],
                        'description' => 'Scheduled rides',
                    ],
                    [
                        'label' => 'Completed Rides',
                        'value' => $statistics['completed_rides'],
                        'description' => 'Successfully completed rides',
                    ],
                    [
                        'label' => 'Cancelled Rides',
                        'value' => $statistics['cancelled_rides'],
                        'description' => 'Cancelled ride records',
                    ],
                ],
            ],
            [
                'title' => 'Booking Management',
                'description' => 'Passenger booking activity and request statuses.',
                'cards' => [
                    [
                        'label' => 'Total Bookings',
                        'value' => $statistics['total_bookings'],
                        'description' => 'All booking requests',
                    ],
                    [
                        'label' => 'Pending Bookings',
                        'value' => $statistics['pending_bookings'],
                        'description' => 'Awaiting driver response',
                    ],
                    [
                        'label' => 'Confirmed Bookings',
                        'value' => $statistics['confirmed_bookings'],
                        'description' => 'Approved booking requests',
                    ],
                    [
                        'label' => 'Rejected Bookings',
                        'value' => $statistics['rejected_bookings'],
                        'description' => 'Rejected booking requests',
                    ],
                    [
                        'label' => 'Cancelled Bookings',
                        'value' => $statistics['cancelled_bookings'],
                        'description' => 'Cancelled booking requests',
                    ],
                ],
            ],
        ];

        $studentStatusClasses = [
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
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Dashboard heading --}}
        <section class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-[#7B806A]">
                    Administration
                </p>

                <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#283618]">
                    Admin Dashboard
                </h1>

                <p class="mt-2 text-sm text-[#727665]">
                    Monitor and manage the CampusRide platform.
                </p>
            </div>

            <div class="rounded-xl border border-[#D6CFC0] bg-white px-5 py-3">
                <p class="text-xs font-medium uppercase tracking-wide text-[#858978]">
                    Administrator
                </p>

                <p class="mt-1 font-semibold text-[#283618]">
                    {{ Auth::user()->name }}
                </p>
            </div>
        </section>

        {{-- Success messages --}}
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-[#A3B18A] bg-[#E9EEDC] px-5 py-4 text-sm font-medium text-[#40512A]">
                {{ session('status') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-[#A3B18A] bg-[#E9EEDC] px-5 py-4 text-sm font-medium text-[#40512A]">
                {{ session('success') }}
            </div>
        @endif

        {{-- Application errors --}}
        @error('application')
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ $message }}
            </div>
        @enderror

        {{-- Management shortcuts --}}
        <section class="mb-10">
            <div class="mb-5">
                <h2 class="text-xl font-bold text-[#283618]">
                    Management
                </h2>

                <p class="mt-1 text-sm text-[#727665]">
                    Open administrative sections and manage CampusRide records.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                {{-- Student Management --}}
                <a href="{{ route('admin.students.index') }}"
                    class="group flex flex-col justify-between rounded-xl border border-[#E0DDCF] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#A3B18A] hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[#A3B18A] focus:ring-offset-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#7B806A]">
                            Student Records
                        </p>

                        <h3 class="mt-2 text-lg font-bold text-[#283618]">
                            Student Management
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#727665]">
                            Search student accounts, review verification status,
                            check account activity and open individual student records.
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-[#E0DDCF] pt-4">
                        <span class="text-sm font-semibold text-[#40512A]">
                            {{ number_format($statistics['total_students']) }} student profiles
                        </span>

                        <span class="text-sm font-semibold text-[#606C38] transition group-hover:translate-x-1">
                            Open directory →
                        </span>
                    </div>
                </a>

                {{-- Vehicle Management --}}
                <a href="{{ route('admin.vehicles.index') }}"
                    class="group flex flex-col justify-between rounded-xl border border-[#E0DDCF] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#A3B18A] hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[#A3B18A] focus:ring-offset-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#7B806A]">
                            Vehicle Records
                        </p>

                        <h3 class="mt-2 text-lg font-bold text-[#283618]">
                            Vehicle Management
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#727665]">
                            Browse registered vehicles, search registration details
                            and inspect their associated student owners.
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-[#E0DDCF] pt-4">
                        <span class="text-sm font-semibold text-[#40512A]">
                            {{ number_format($statistics['total_vehicles']) }} registered vehicles
                        </span>

                        <span class="text-sm font-semibold text-[#606C38] transition group-hover:translate-x-1">
                            Open directory →
                        </span>
                    </div>
                </a>


                {{-- Ride Management --}}
                <a href="{{ route('admin.rides.index') }}"
                    class="group flex flex-col justify-between rounded-xl border border-[#E0DDCF] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#A3B18A] hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[#A3B18A] focus:ring-offset-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#7B806A]">
                            Ride Records
                        </p>

                        <h3 class="mt-2 text-lg font-bold text-[#283618]">
                            Ride Management
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#727665]">
                            Browse all published rides, search driver and route details,
                            monitor ride statuses and inspect booking activity.
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-[#E0DDCF] pt-4">
                        <span class="text-sm font-semibold text-[#40512A]">
                            {{ number_format($statistics['total_rides']) }} recorded rides
                        </span>

                        <span class="text-sm font-semibold text-[#606C38] transition group-hover:translate-x-1">
                            Open directory →
                        </span>
                    </div>
                </a>

                {{-- Booking Management --}}
                <a href="{{ route('admin.bookings.index') }}"
                    class="group flex flex-col justify-between rounded-xl border border-[#E0DDCF] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#A3B18A] hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[#A3B18A] focus:ring-offset-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#7B806A]">
                            Booking Records
                        </p>

                        <h3 class="mt-2 text-lg font-bold text-[#283618]">
                            Booking Management
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#727665]">
                            Browse passenger booking requests, search booking records,
                            review their statuses and inspect individual booking details.
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-[#E0DDCF] pt-4">
                        <span class="text-sm font-semibold text-[#40512A]">
                            {{ number_format($statistics['total_bookings']) }} recorded bookings
                        </span>

                        <span class="text-sm font-semibold text-[#606C38] transition group-hover:translate-x-1">
                            Open directory →
                        </span>
                    </div>
                </a>

            </div>
        </section>

        {{-- Pending verification applications --}}
        <section class="mt-12">

            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">

                <div>
                    <h2 class="text-xl font-bold text-[#283618]">
                        Pending Verification Applications
                    </h2>

                    <p class="mt-1 text-sm text-[#727665]">
                        Review student information and supporting documents.
                    </p>
                </div>

                <span class="rounded-full bg-[#F5EBD2] px-4 py-2 text-sm font-semibold text-[#8A6425]">
                    {{ $pendingApplications->total() }} Pending
                </span>

            </div>

            <div class="overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">

                @if ($pendingApplications->isNotEmpty())

                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[1050px] text-left text-sm">

                            <thead class="border-b border-[#E0DDCF] bg-[#F7F5EB]">
                                <tr>
                                    <th class="px-5 py-4 font-semibold">Student</th>
                                    <th class="px-5 py-4 font-semibold">Enrollment Number</th>
                                    <th class="px-5 py-4 font-semibold">Department</th>
                                    <th class="px-5 py-4 font-semibold">Programme</th>
                                    <th class="px-5 py-4 font-semibold">Registered On</th>
                                    <th class="px-5 py-4 font-semibold">Submission</th>
                                    <th class="min-w-80 px-5 py-4 font-semibold">Review and Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#E0DDCF]">

                                @foreach ($pendingApplications as $application)
                                    <tr class="align-top transition hover:bg-[#FAF9F3]">

                                        <td class="px-5 py-4">
                                            <p class="font-semibold text-[#283618]">
                                                {{ $application->user?->name ?? 'User unavailable' }}
                                            </p>

                                            <p class="mt-1 text-xs text-[#858978]">
                                                {{ $application->user?->email ?? '—' }}
                                            </p>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            {{ $application->enrollment_number }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            {{ $application->department }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            {{ $application->program }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            {{ $application->created_at?->format('d M Y') ?? '—' }}
                                        </td>

                                        <td class="px-5 py-4">
                                            @if ($application->resubmission_message)
                                                <span
                                                    class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                                    Resubmitted
                                                </span>
                                            @else
                                                <span
                                                    class="rounded-full bg-[#E9EEDC] px-3 py-1.5 text-xs font-semibold text-[#40512A]">
                                                    First Submission
                                                </span>
                                            @endif
                                        </td>

                                        <td class="min-w-80 px-5 py-4">

                                            {{-- Resubmission explanation --}}
                                            @if ($application->resubmission_message)
                                                <div class="mb-4 rounded-lg border border-[#E0DDCF] bg-[#F7F5EB] p-4">

                                                    <h4 class="text-xs font-bold uppercase tracking-wide text-[#727665]">
                                                        Student's Explanation
                                                    </h4>

                                                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#283618]">
                                                        {{ $application->resubmission_message }}
                                                    </p>

                                                </div>
                                            @endif

                                            {{-- Supporting document --}}
                                            <div class="mb-5">

                                                <h4 class="mb-2 text-xs font-bold uppercase tracking-wide text-[#727665]">
                                                    Supporting Document
                                                </h4>

                                                @if ($application->proof_document_path)
                                                    <a href="{{ route('admin.students.document', $application) }}"
                                                        class="inline-flex items-center rounded-lg border border-[#A3B18A] bg-[#E9EEDC] px-4 py-2 text-sm font-semibold text-[#40512A] transition hover:bg-[#DCE5CA]">
                                                        Download Document
                                                    </a>
                                                @else
                                                    <p class="text-sm text-red-600">
                                                        No supporting document uploaded.
                                                    </p>
                                                @endif

                                            </div>

                                            <div class="space-y-4 border-t border-[#E0DDCF] pt-4">

                                                {{-- Approve application --}}
                                                <form method="POST"
                                                    action="{{ route('admin.students.approve', $application) }}"
                                                    onsubmit="return confirm('Are you sure you want to approve this student application?');">
                                                    @csrf

                                                    <button type="submit"
                                                        class="w-full rounded-lg bg-[#606C38] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#4D592D] focus:outline-none focus:ring-2 focus:ring-[#A3B18A] focus:ring-offset-2">
                                                        Approve Application
                                                    </button>
                                                </form>

                                                {{-- Reject application --}}
                                                <form method="POST"
                                                    action="{{ route('admin.students.reject', $application) }}"
                                                    class="space-y-2"
                                                    onsubmit="return confirm('Are you sure you want to reject this student application?');">
                                                    @csrf

                                                    <label for="remarks-{{ $application->id }}"
                                                        class="block text-xs font-semibold text-[#727665]">
                                                        Rejection Reason
                                                    </label>

                                                    <textarea id="remarks-{{ $application->id }}" name="remarks" rows="3" minlength="5" maxlength="1000" required
                                                        placeholder="Enter the reason for rejecting this application..."
                                                        class="w-full rounded-lg border border-[#D6CFC0] bg-white p-3 text-sm text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]">{{ old('remarks') }}</textarea>

                                                    @error('remarks')
                                                        <p class="text-xs text-red-600">
                                                            {{ $message }}
                                                        </p>
                                                    @enderror

                                                    <button type="submit"
                                                        class="w-full rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-200 focus:ring-offset-2">
                                                        Reject Application
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="border-t border-[#E0DDCF] px-6 py-4">
                        {{ $pendingApplications->links() }}
                    </div>
                @else
                    <div class="px-6 py-16 text-center">

                        <h3 class="text-lg font-bold text-[#283618]">
                            No Pending Applications
                        </h3>

                        <p class="mt-2 text-sm text-[#858978]">
                            All submitted student applications have been reviewed.
                        </p>

                    </div>

                @endif

            </div>
        </section>

        {{-- Platform statistics --}}
        <section class="space-y-10">

            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-[#283618]">
                        Platform Overview
                    </h2>

                    <p class="mt-1 text-sm text-[#727665]">
                        Live statistics retrieved from the database.
                    </p>
                </div>

                <span
                    class="rounded-full border border-[#A3B18A] bg-[#E9EEDC] px-3 py-1.5 text-xs font-semibold text-[#40512A]">
                    Live Database
                </span>
            </div>

            @foreach ($statSections as $section)
                <div>
                    <div class="mb-4">
                        <h3 class="text-lg font-bold text-[#283618]">
                            {{ $section['title'] }}
                        </h3>

                        <p class="mt-1 text-sm text-[#858978]">
                            {{ $section['description'] }}
                        </p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($section['cards'] as $card)
                            <article
                                class="rounded-xl border border-[#E0DDCF] bg-white p-5 transition hover:border-[#A3B18A]">
                                <p class="text-sm font-medium text-[#727665]">
                                    {{ $card['label'] }}
                                </p>

                                <p class="mt-4 text-3xl font-bold tabular-nums tracking-tight text-[#283618]">
                                    {{ number_format($card['value']) }}
                                </p>

                                <p class="mt-2 text-xs text-[#858978]">
                                    {{ $card['description'] }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach

        </section>

        {{-- Financial overview --}}
        <section class="mt-12">
            <div class="mb-5">
                <h2 class="text-xl font-bold text-[#283618]">
                    Cost-Sharing Overview
                </h2>

                <p class="mt-1 text-sm text-[#727665]">
                    Estimated ride costs and current contribution allocations.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <article class="rounded-xl border border-[#E0DDCF] bg-white p-6">
                    <p class="text-sm font-medium text-[#727665]">
                        Total Estimated Ride Cost
                    </p>

                    <p class="mt-3 text-3xl font-bold tabular-nums text-[#283618]">
                        ₹{{ number_format($statistics['total_estimated_ride_cost'], 2) }}
                    </p>

                    <p class="mt-2 text-xs text-[#858978]">
                        Combined estimated costs across all ride records.
                    </p>
                </article>

                <article class="rounded-xl border border-[#E0DDCF] bg-white p-6">
                    <p class="text-sm font-medium text-[#727665]">
                        Current Contribution Allocations
                    </p>

                    <p class="mt-3 text-3xl font-bold tabular-nums text-[#283618]">
                        ₹{{ number_format($statistics['current_contributions_paise'] / 100, 2) }}
                    </p>

                    <p class="mt-2 text-xs text-[#858978]">
                        Sum of current contribution records, converted from paise.
                    </p>
                </article>

            </div>

            <p class="mt-3 text-xs text-[#858978]">
                These figures represent estimated cost-sharing allocations, not actual payments or platform revenue.
            </p>
        </section>

        {{-- Recent platform activity --}}
        <section class="mt-12">

            <div class="mb-6">
                <h2 class="text-xl font-bold text-[#283618]">
                    Recent Platform Activity
                </h2>

                <p class="mt-1 text-sm text-[#727665]">
                    Latest student registrations, rides and booking requests.
                </p>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">

                {{-- Recent students --}}
                <article class="overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">

                    <div class="border-b border-[#E0DDCF] px-5 py-4">
                        <h3 class="font-bold text-[#283618]">
                            Recent Students
                        </h3>

                        <p class="mt-1 text-xs text-[#858978]">
                            Latest registered student profiles
                        </p>
                    </div>

                    <div class="divide-y divide-[#E0DDCF]">

                        @forelse ($recentStudents as $student)
                            <div class="px-5 py-4">

                                <p class="font-semibold text-[#283618]">
                                    {{ $student->user?->name ?? 'User unavailable' }}
                                </p>

                                <p class="mt-1 break-all text-xs text-[#727665]">
                                    {{ $student->user?->email ?? 'No email available' }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2">

                                    <span class="text-xs text-[#858978]">
                                        {{ $student->enrollment_number }}
                                    </span>

                                    <span
                                        class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $studentStatusClasses[$student->verification_status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($student->verification_status) }}
                                    </span>

                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center">
                                <p class="text-sm font-semibold text-[#283618]">
                                    No student registrations
                                </p>

                                <p class="mt-1 text-xs text-[#858978]">
                                    New student registrations will appear here.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </article>

                {{-- Recent rides --}}
                <article class="overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">

                    <div class="border-b border-[#E0DDCF] px-5 py-4">
                        <h3 class="font-bold text-[#283618]">
                            Recent Rides
                        </h3>

                        <p class="mt-1 text-xs text-[#858978]">
                            Latest rides offered by students
                        </p>
                    </div>

                    <div class="divide-y divide-[#E0DDCF]">

                        @forelse ($recentRides as $ride)
                            <div class="px-5 py-4">

                                <p class="font-semibold text-[#283618]">
                                    {{ $ride->origin }} to {{ $ride->destination }}
                                </p>

                                <p class="mt-2 text-xs text-[#727665]">
                                    Driver: {{ $ride->driver?->name ?? 'Unavailable' }}
                                </p>

                                <p class="mt-1 text-xs text-[#727665]">
                                    Vehicle: {{ $ride->vehicle?->registration_number ?? 'Unavailable' }}
                                </p>

                                <p class="mt-1 text-xs text-[#727665]">
                                    Departure:
                                    {{ $ride->departure_at?->format('d M Y, h:i A') ?? 'Unavailable' }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2">

                                    <span class="text-xs text-[#858978]">
                                        {{ $ride->confirmed_bookings_count }} confirmed booking(s)
                                    </span>

                                    <span
                                        class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $rideStatusClasses[$ride->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($ride->status) }}
                                    </span>

                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center">
                                <p class="text-sm font-semibold text-[#283618]">
                                    No rides available
                                </p>

                                <p class="mt-1 text-xs text-[#858978]">
                                    Newly created rides will appear here.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </article>

                {{-- Recent bookings --}}
                <article class="overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">

                    <div class="border-b border-[#E0DDCF] px-5 py-4">
                        <h3 class="font-bold text-[#283618]">
                            Recent Bookings
                        </h3>

                        <p class="mt-1 text-xs text-[#858978]">
                            Latest passenger booking requests
                        </p>
                    </div>

                    <div class="divide-y divide-[#E0DDCF]">

                        @forelse ($recentBookings as $booking)
                            <div class="px-5 py-4">

                                <p class="font-semibold text-[#283618]">
                                    {{ $booking->passenger?->name ?? 'Passenger unavailable' }}
                                </p>

                                <p class="mt-2 text-xs text-[#727665]">
                                    {{ $booking->ride?->origin ?? 'Unknown origin' }}
                                    to
                                    {{ $booking->ride?->destination ?? 'Unknown destination' }}
                                </p>

                                <p class="mt-1 text-xs text-[#727665]">
                                    Driver: {{ $booking->ride?->driver?->name ?? 'Unavailable' }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2">

                                    <span class="text-xs text-[#858978]">
                                        {{ $booking->seats_requested }} seat(s)
                                    </span>

                                    <span
                                        class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $bookingStatusClasses[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>

                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center">
                                <p class="text-sm font-semibold text-[#283618]">
                                    No bookings available
                                </p>

                                <p class="mt-1 text-xs text-[#858978]">
                                    Booking activity will appear here.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </article>

            </div>
        </section>



    </div>

@endsection
