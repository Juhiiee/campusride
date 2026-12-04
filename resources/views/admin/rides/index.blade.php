@extends('layouts.app')

@section('title', 'Ride Management | CampusRide')

@section('content')
    <main class="mx-auto max-w-7xl px-5 py-10">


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
                        Monitor passenger booking requests across CampusRide.
                    </p>
                </div>

                <span
                    class="w-fit rounded-full border border-[#A3B18A] bg-[#E9EEDC] px-3 py-1.5 text-xs font-semibold text-[#40512A]">
                    Read-only administration
                </span>
            </div>
        </section>

        {{-- Statistics --}}
        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            @php
                $statCards = [
                    [
                        'label' => 'Total Rides',
                        'value' => $statistics['total'],
                        'color' => 'text-[#283618]',
                    ],
                    [
                        'label' => 'Scheduled',
                        'value' => $statistics['scheduled'],
                        'color' => 'text-[#8A6425]',
                    ],
                    [
                        'label' => 'Completed',
                        'value' => $statistics['completed'],
                        'color' => 'text-green-700',
                    ],
                    [
                        'label' => 'Cancelled',
                        'value' => $statistics['cancelled'],
                        'color' => 'text-red-700',
                    ],
                ];
            @endphp

            @foreach ($statCards as $card)
                <div class="rounded-2xl border border-[#D6CFC0] bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-[#727665]">
                        {{ $card['label'] }}
                    </p>

                    <p class="mt-3 text-3xl font-bold {{ $card['color'] }}">
                        {{ $card['value'] }}
                    </p>
                </div>
            @endforeach

        </div>

        {{-- Search and Filters --}}
        <div class="mb-6 rounded-2xl border border-[#D6CFC0] bg-white p-5 shadow-sm">

            <form method="GET" action="{{ route('admin.rides.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-3">

                <div class="md:col-span-2">
                    <label for="q" class="mb-2 block text-sm font-semibold text-[#283618]">
                        Search rides
                    </label>

                    <input type="text" name="q" id="q" value="{{ $filters['q'] ?? '' }}"
                        placeholder="Search route, driver, email, vehicle or enrollment number..."
                        class="w-full rounded-xl border border-[#D6CFC0] px-4 py-3 text-sm focus:border-[#606C38] focus:outline-none focus:ring-2 focus:ring-[#606C38]/20">
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-[#283618]">
                        Filter by status
                    </label>

                    <select name="status" id="status"
                        class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 text-sm focus:border-[#606C38] focus:outline-none focus:ring-2 focus:ring-[#606C38]/20">
                        <option value="">All statuses</option>

                        <option value="scheduled" @selected(($filters['status'] ?? '') === 'scheduled')>
                            Scheduled
                        </option>

                        <option value="completed" @selected(($filters['status'] ?? '') === 'completed')>
                            Completed
                        </option>

                        <option value="cancelled" @selected(($filters['status'] ?? '') === 'cancelled')>
                            Cancelled
                        </option>
                    </select>
                </div>

                <div class="flex flex-wrap gap-3 md:col-span-3">
                    <button type="submit"
                        class="rounded-xl bg-[#606C38] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#48552A]">
                        Search & Filter
                    </button>

                    <a href="{{ route('admin.rides.index') }}"
                        class="rounded-xl border border-[#D6CFC0] px-6 py-3 text-sm font-semibold text-[#283618] transition hover:bg-[#F7F5EB]">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- Ride Table --}}
        <div class="overflow-hidden rounded-2xl border border-[#D6CFC0] bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-2 border-b border-[#D6CFC0] p-5 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-bold text-[#283618]">
                        All Rides
                    </h2>

                    <p class="mt-1 text-sm text-[#858978]">
                        Showing {{ $rides->firstItem() ?? 0 }}
                        to {{ $rides->lastItem() ?? 0 }}
                        of {{ $rides->total() }} rides
                    </p>
                </div>
            </div>

            @if ($rides->isEmpty())

                <div class="p-12 text-center">
                    <div class="mb-4 text-4xl">No rides</div>

                    <h3 class="text-lg font-bold text-[#283618]">
                        No rides found
                    </h3>

                    <p class="mt-2 text-sm text-[#727665]">
                        Try changing your search or filter criteria.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[950px] text-left text-sm">

                        <thead class="bg-[#F7F5EB] text-xs uppercase tracking-wide text-[#727665]">
                            <tr>
                                <th class="px-5 py-4">Ride</th>
                                <th class="px-5 py-4">Driver</th>
                                <th class="px-5 py-4">Vehicle</th>
                                <th class="px-5 py-4">Departure</th>
                                <th class="px-5 py-4">Seats</th>
                                <th class="px-5 py-4">Total Cost</th>
                                <th class="px-5 py-4">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#E9E4D8]">

                            @foreach ($rides as $ride)
                                @php
                                    $statusClasses = match ($ride->status) {
                                        'completed' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        default => 'bg-[#F5EBD2] text-[#8A6425]',
                                    };
                                @endphp

                                <tr class="transition hover:bg-[#FAF9F5]">

                                    {{-- Ride Details --}}
                                    <td class="px-5 py-5">
                                        <p class="font-semibold text-[#283618]">
                                            {{ $ride->origin }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#858978]">
                                            → {{ $ride->destination }}
                                        </p>

                                        <p class="mt-2 text-xs text-[#858978]">
                                            Ride #{{ $ride->id }}
                                        </p>
                                    </td>

                                    {{-- Driver --}}
                                    <td class="px-5 py-5">
                                        <p class="font-medium text-[#283618]">
                                            {{ $ride->driver->name ?? 'N/A' }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#858978]">
                                            {{ $ride->driver->email ?? 'N/A' }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#858978]">
                                            {{ $ride->driver?->studentProfile?->enrollment_number ?? 'N/A' }}
                                        </p>
                                    </td>

                                    {{-- Vehicle --}}
                                    <td class="px-5 py-5">
                                        <p class="font-medium text-[#283618]">
                                            {{ $ride->vehicle->registration_number ?? 'N/A' }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#858978]">
                                            {{ $ride->vehicle->vehicle_type ?? 'N/A' }}
                                        </p>
                                    </td>

                                    {{-- Departure --}}
                                    <td class="px-5 py-5">
                                        <p class="font-medium text-[#283618]">
                                            {{ $ride->departure_at?->format('d M Y') ?? 'N/A' }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#858978]">
                                            {{ $ride->departure_at?->format('h:i A') ?? '' }}
                                        </p>
                                    </td>

                                    {{-- Seats --}}
                                    <td class="px-5 py-5">
                                        <p class="font-medium text-[#283618]">
                                            {{ $ride->confirmed_bookings_count }}
                                            / {{ $ride->seats_offered }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#858978]">
                                            Confirmed
                                        </p>
                                    </td>

                                    {{-- Cost --}}
                                    <td class="px-5 py-5">
                                        <p class="font-semibold text-[#606C38]">
                                            ₹{{ number_format((float) $ride->total_cost, 2) }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#858978]">
                                            Per seat:
                                            ₹{{ number_format((float) $ride->cost_per_seat, 2) }}
                                        </p>
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-5 py-5">
                                        <span
                                            class="inline-block whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold uppercase {{ $statusClasses }}">
                                            {{ $ride->status }}
                                        </span>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="border-t border-[#D6CFC0] p-5">
                    {{ $rides->links() }}
                </div>

            @endif

        </div>

    </main>
@endsection
