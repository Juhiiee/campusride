@extends('layouts.app')

@section('title', 'Vehicle Management | CampusRide')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Page heading --}}
    <section class="mb-8">
        <a
            href="{{ route('admin.dashboard') }}"
            class="text-sm font-medium text-[#606C38] transition hover:text-[#40512A]"
        >
            Back to Dashboard
        </a>

        <p class="mt-5 text-sm font-semibold uppercase tracking-wider text-[#7B806A]">
            Administration
        </p>

        <div class="mt-2 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-[#283618]">
                    Vehicle Management
                </h1>

                <p class="mt-2 text-sm text-[#727665]">
                    Inspect registered vehicles and their associated student accounts.
                </p>
            </div>

            <span class="w-fit rounded-full border border-[#A3B18A] bg-[#E9EEDC] px-3 py-1.5 text-xs font-semibold text-[#40512A]">
                Read-only administration
            </span>
        </div>
    </section>

    {{-- Statistics --}}
    <section class="mb-8 grid gap-4 sm:grid-cols-2">
        <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
            <p class="text-sm font-medium text-[#727665]">
                Registered Vehicles
            </p>

            <p class="mt-3 text-3xl font-bold tabular-nums text-[#283618]">
                {{ number_format($statistics['total']) }}
            </p>

            <p class="mt-2 text-xs text-[#858978]">
                Total vehicles registered on CampusRide
            </p>
        </article>

        <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
            <p class="text-sm font-medium text-[#727665]">
                Vehicle Types
            </p>

            <p class="mt-3 text-3xl font-bold tabular-nums text-[#283618]">
                {{ number_format($statistics['types']) }}
            </p>

            <p class="mt-2 text-xs text-[#858978]">
                Distinct vehicle categories in the database
            </p>
        </article>
    </section>

    {{-- Search and filters --}}
    <section class="mb-6 rounded-xl border border-[#E0DDCF] bg-white p-5">
        <div class="mb-5">
            <h2 class="font-bold text-[#283618]">
                Search and Filter Vehicles
            </h2>

            <p class="mt-1 text-xs text-[#858978]">
                Search by registration number, vehicle type, owner name, email or enrollment number.
            </p>
        </div>

        <form
            method="GET"
            action="{{ route('admin.vehicles.index') }}"
            class="grid gap-4 md:grid-cols-2 lg:grid-cols-4"
        >
            <div class="lg:col-span-3">
                <label
                    for="q"
                    class="mb-2 block text-sm font-medium text-[#283618]"
                >
                    Search
                </label>

                <input
                    type="search"
                    id="q"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Registration, owner name, email or enrollment number"
                    class="w-full rounded-lg border border-[#D6CFC0] px-4 py-2.5 text-sm text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]"
                >
            </div>

            <div>
                <label
                    for="type"
                    class="mb-2 block text-sm font-medium text-[#283618]"
                >
                    Vehicle Type
                </label>

                <select
                    id="type"
                    name="type"
                    class="w-full rounded-lg border border-[#D6CFC0] bg-white px-4 py-2.5 text-sm text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]"
                >
                    <option value="">All vehicle types</option>

                    @foreach ($vehicleTypes as $type)
                        <option
                            value="{{ $type }}"
                            @selected(($filters['type'] ?? '') === $type)
                        >
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-wrap items-center gap-3 md:col-span-2 lg:col-span-4">
                <button
                    type="submit"
                    class="rounded-lg bg-[#606C38] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#4D592D] focus:outline-none focus:ring-2 focus:ring-[#A3B18A] focus:ring-offset-2"
                >
                    Apply Filters
                </button>

                <a
                    href="{{ route('admin.vehicles.index') }}"
                    class="rounded-lg border border-[#D6CFC0] px-5 py-2.5 text-sm font-semibold text-[#283618] transition hover:bg-[#F7F5EB]"
                >
                    Clear Filters
                </a>
            </div>
        </form>
    </section>

    {{-- Vehicle directory --}}
    <section class="overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">
        <div class="flex flex-col justify-between gap-2 border-b border-[#E0DDCF] px-5 py-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-bold text-[#283618]">
                    Registered Vehicle Directory
                </h2>

                <p class="mt-1 text-xs text-[#858978]">
                    Showing {{ $vehicles->firstItem() ?? 0 }}
                    to {{ $vehicles->lastItem() ?? 0 }}
                    of {{ number_format($vehicles->total()) }} vehicles
                </p>
            </div>
        </div>

        @if ($vehicles->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-left text-sm">
                    <thead class="border-b border-[#E0DDCF] bg-[#F7F5EB]">
                        <tr>
                            <th class="px-5 py-4 font-semibold text-[#283618]">Vehicle</th>
                            <th class="px-5 py-4 font-semibold text-[#283618]">Registration Number</th>
                            <th class="px-5 py-4 font-semibold text-[#283618]">Owner</th>
                            <th class="px-5 py-4 font-semibold text-[#283618]">Enrollment Number</th>
                            <th class="px-5 py-4 font-semibold text-[#283618]">Department</th>
                            <th class="px-5 py-4 font-semibold text-[#283618]">Seats</th>
                            <th class="px-5 py-4 font-semibold text-[#283618]">Registered On</th>
                            <th class="px-5 py-4 font-semibold text-[#283618]">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E0DDCF]">
                        @foreach ($vehicles as $vehicle)
                            <tr class="transition hover:bg-[#FAF9F3]">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-[#283618]">
                                        {{ trim(($vehicle->make ?? '') . ' ' . ($vehicle->model ?? '')) ?: ucfirst($vehicle->vehicle_type) }}
                                    </p>

                                    <p class="mt-1 text-xs text-[#858978]">
                                        {{ ucfirst($vehicle->vehicle_type) }}
                                        @if ($vehicle->color)
                                            · {{ $vehicle->color }}
                                        @endif
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium text-[#283618]">
                                    {{ $vehicle->registration_number }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-[#283618]">
                                        {{ $vehicle->user?->name ?? 'User unavailable' }}
                                    </p>

                                    <p class="mt-1 break-all text-xs text-[#858978]">
                                        {{ $vehicle->user?->email ?? 'No email available' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-[#727665]">
                                    {{ $vehicle->user?->studentProfile?->enrollment_number ?? '—' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-[#727665]">
                                    {{ $vehicle->user?->studentProfile?->department ?? '—' }}
                                </td>

                                <td class="px-5 py-4 text-[#727665]">
                                    {{ $vehicle->seat_capacity }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-[#727665]">
                                    {{ $vehicle->created_at?->format('d M Y') ?? '—' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($vehicle->user?->studentProfile)
                                        <a
                                            href="{{ route('admin.students.show', $vehicle->user->studentProfile) }}"
                                            class="inline-flex rounded-lg border border-[#D6CFC0] px-3 py-2 text-xs font-semibold text-[#40512A] transition hover:border-[#606C38] hover:bg-[#F7F5EB]"
                                        >
                                            View Owner
                                        </a>
                                    @else
                                        <span class="text-xs text-[#858978]">
                                            Profile unavailable
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#E0DDCF] px-5 py-4">
                {{ $vehicles->links() }}
            </div>
        @else
            <div class="px-6 py-16 text-center">
                <h3 class="text-lg font-bold text-[#283618]">
                    No Vehicles Found
                </h3>

                <p class="mt-2 text-sm text-[#858978]">
                    No registered vehicles match the selected search criteria.
                </p>

                <a
                    href="{{ route('admin.vehicles.index') }}"
                    class="mt-5 inline-flex rounded-lg border border-[#D6CFC0] px-4 py-2 text-sm font-semibold text-[#283618] transition hover:bg-[#F7F5EB]"
                >
                    View All Vehicles
                </a>
            </div>
        @endif
    </section>

</div>
@endsection