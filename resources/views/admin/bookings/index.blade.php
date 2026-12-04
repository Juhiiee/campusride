@extends('layouts.app')

@section('title', 'Booking Management | CampusRide')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Page heading --}}
        <section class="mb-8">
            <a href="{{ route('admin.dashboard') }}"
                class="text-sm font-medium text-[#606C38] transition hover:text-[#40512A]">
                Back to Dashboard
            </a>

            <p class="mt-5 text-sm font-semibold uppercase tracking-wider text-[#7B806A]">
                Administration
            </p>

            <div class="mt-2 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-[#283618]">
                        Booking Management
                    </h1>
                    <p class="mt-2 text-sm text-[#727665]">
                        Review passenger booking requests and monitor their current status.
                    </p>
                </div>

                <span
                    class="w-fit rounded-full border border-[#A3B18A] bg-[#E9EEDC] px-3 py-1.5 text-xs font-semibold text-[#40512A]">
                    Read-only administration
                </span>
            </div>
        </section>

        {{-- Booking statistics --}}
        <section class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ([['label' => 'Total Bookings', 'value' => $statistics['total'], 'note' => 'All booking records'], ['label' => 'Pending', 'value' => $statistics['pending'], 'note' => 'Awaiting driver decision'], ['label' => 'Confirmed', 'value' => $statistics['confirmed'], 'note' => 'Approved bookings'], ['label' => 'Rejected', 'value' => $statistics['rejected'], 'note' => 'Not approved by driver'], ['label' => 'Cancelled', 'value' => $statistics['cancelled'], 'note' => 'Cancelled booking records']] as $stat)
                <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
                    <p class="text-sm font-medium text-[#727665]">{{ $stat['label'] }}</p>
                    <p class="mt-3 text-3xl font-bold tabular-nums text-[#283618]">
                        {{ number_format($stat['value']) }}
                    </p>
                    <p class="mt-2 text-xs text-[#858978]">{{ $stat['note'] }}</p>
                </article>
            @endforeach
        </section>

        {{-- Search and filters --}}
        <section class="mb-6 rounded-xl border border-[#E0DDCF] bg-white p-5">
            <div class="mb-5">
                <h2 class="font-bold text-[#283618]">Search and Filter Bookings</h2>
                <p class="mt-1 text-xs text-[#858978]">
                    Search by passenger, enrollment number, route or driver.
                </p>
            </div>

            <form method="GET" action="{{ route('admin.bookings.index') }}#booking-records"
                class="grid gap-4 md:grid-cols-3">
                <div class="md:col-span-2">
                    <label for="q" class="mb-2 block text-sm font-medium text-[#283618]">
                        Search bookings
                    </label>
                    <input type="text" name="q" id="q" value="{{ $filters['q'] ?? '' }}"
                        placeholder="Passenger, enrollment number, route or driver..."
                        class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2.5 text-sm text-[#283618] shadow-sm focus:border-[#606C38] focus:outline-none focus:ring-2 focus:ring-[#A3B18A]">
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-[#283618]">
                        Booking status
                    </label>
                    <select name="status" id="status"
                        class="w-full rounded-lg border border-[#D6CFC0] bg-white px-3 py-2.5 text-sm text-[#283618] shadow-sm focus:border-[#606C38] focus:outline-none focus:ring-2 focus:ring-[#A3B18A]">
                        <option value="">All statuses</option>
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Pending</option>
                        <option value="confirmed" @selected(($filters['status'] ?? '') === 'confirmed')>Confirmed</option>
                        <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Rejected</option>
                        <option value="cancelled" @selected(($filters['status'] ?? '') === 'cancelled')>Cancelled</option>
                    </select>
                </div>

                <div class="flex flex-wrap gap-3 md:col-span-3">
                    <button type="submit"
                        class="rounded-lg bg-[#606C38] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#4D592D] focus:outline-none focus:ring-2 focus:ring-[#A3B18A] focus:ring-offset-2">
                        Apply Filters
                    </button>

                    <a href="{{ route('admin.bookings.index') }}#booking-records"
                        class="rounded-lg border border-[#D6CFC0] bg-white px-5 py-2.5 text-sm font-semibold text-[#606C38] transition hover:bg-[#F7F5EB]">
                        Clear Filters
                    </a>
                </div>
            </form>
        </section>

        {{-- Booking directory --}}
        <section id="booking-records" class="overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">
            <div class="flex flex-col gap-2 border-b border-[#E0DDCF] p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-[#283618]">Booking Directory</h2>
                    <p class="mt-1 text-sm text-[#858978]">
                        Passenger and ride information for administrative oversight.
                    </p>
                </div>

                <span class="text-sm text-[#727665]">
                    {{ number_format($bookings->total()) }} records found
                </span>
            </div>

            @if ($bookings->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E0DDCF]">
                        <thead class="bg-[#F7F5EB]">
                            <tr>
                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#727665]">
                                    Passenger
                                </th>
                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#727665]">
                                    Ride Route
                                </th>
                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#727665]">
                                    Driver
                                </th>
                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#727665]">
                                    Departure
                                </th>
                                <th
                                    class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-[#727665]">
                                    Seats
                                </th>
                                <th
                                    class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-[#727665]">
                                    Status
                                </th>
                                <th
                                    class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#727665]">
                                    Submitted
                                </th>
                                <th
                                    class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-[#727665]">
                                    Action
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EEECE4] bg-white">
                            @foreach ($bookings as $booking)
                                @php
                                    $statusClasses = [
                                        'pending' => 'border-amber-200 bg-amber-50 text-amber-800',
                                        'confirmed' => 'border-[#D6DDC5] bg-[#E9EEDC] text-[#4D592D]',
                                        'rejected' => 'border-red-200 bg-red-50 text-red-700',
                                        'cancelled' => 'border-[#D6CFC0] bg-[#F1F0EA] text-[#66695E]',
                                    ];

                                    $statusClass =
                                        $statusClasses[$booking->status] ?? 'border-gray-200 bg-gray-50 text-gray-700';
                                @endphp

                                <tr class="transition hover:bg-[#FAF9F3]">
                                    {{-- Passenger --}}
                                    <td class="px-5 py-4">
                                        <p class="text-sm font-semibold text-[#283618]">
                                            {{ $booking->passenger?->name ?? 'Unavailable' }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#858978]">
                                            {{ $booking->passenger?->studentProfile?->enrollment_number
                                                ? 'Enrollment: ' . $booking->passenger->studentProfile->enrollment_number
                                                : 'Enrollment not available' }}
                                        </p>
                                    </td>

                                    {{-- Ride route --}}
                                    <td class="px-5 py-4">
                                        @if ($booking->ride)
                                            <p class="text-sm font-semibold text-[#283618]">
                                                {{ $booking->ride->origin }}
                                            </p>
                                            <p class="my-1 text-xs text-[#858978]">to</p>
                                            <p class="text-sm font-semibold text-[#283618]">
                                                {{ $booking->ride->destination }}
                                            </p>
                                        @else
                                            <span class="text-sm text-[#858978]">Ride unavailable</span>
                                        @endif
                                    </td>

                                    {{-- Driver --}}
                                    <td class="px-5 py-4">
                                        <p class="text-sm font-medium text-[#283618]">
                                            {{ $booking->ride?->driver?->name ?? 'Unavailable' }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#858978]">
                                            {{ $booking->ride?->driver?->studentProfile?->enrollment_number ?? '' }}
                                        </p>
                                    </td>

                                    {{-- Departure --}}
                                    <td class="px-5 py-4">
                                        <p class="text-sm text-[#283618]">
                                            {{ $booking->ride?->departure_at?->format('d M Y') ?? 'Not available' }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#858978]">
                                            {{ $booking->ride?->departure_at?->format('h:i A') ?? '' }}
                                        </p>
                                    </td>

                                    {{-- Seats --}}
                                    <td class="px-5 py-4 text-center">
                                        <span class="text-sm font-semibold tabular-nums text-[#283618]">
                                            {{ $booking->seats_requested }}
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-5 py-4 text-center">
                                        <span
                                            class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>

                                    {{-- Submitted --}}
                                    <td class="px-5 py-4">
                                        <p class="text-sm text-[#283618]">
                                            {{ $booking->created_at?->format('d M Y') ?? 'Unavailable' }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#858978]">
                                            {{ $booking->created_at?->format('h:i A') ?? '' }}
                                        </p>
                                    </td>

                                    {{-- Details action --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <a href="{{ route('admin.bookings.show', $booking) }}"
                                            class="inline-flex items-center rounded-lg border border-[#A3B18A] bg-white px-3 py-2 text-xs font-semibold text-[#606C38] transition hover:bg-[#E9EEDC] focus:outline-none focus:ring-2 focus:ring-[#A3B18A] focus:ring-offset-2">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="border-t border-[#E0DDCF] p-5">
                    {{ $bookings->fragment('booking-records')->links() }}
                </div>
            @else
                <div class="px-5 py-16 text-center">
                    <h3 class="text-lg font-semibold text-[#283618]">No bookings found</h3>
                    <p class="mt-2 text-sm text-[#858978]">
                        No booking records match your current search or filter.
                    </p>

                    @if (!empty($filters['q']) || !empty($filters['status']))
                        <a href="{{ route('admin.bookings.index') }}#booking-records"
                            class="mt-5 inline-flex rounded-lg border border-[#D6CFC0] px-5 py-2.5 text-sm font-semibold text-[#606C38] transition hover:bg-[#F7F5EB]">
                            Clear Filters
                        </a>
                    @endif
                </div>
            @endif
        </section>

        <p class="mt-4 text-center text-xs text-[#858978]">
            Administrative oversight only. Booking decisions remain with the passenger and ride driver.
        </p>

    </div>
@endsection
