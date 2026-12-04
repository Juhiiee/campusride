@extends('layouts.app')

@section('title', 'Student Management | CampusRide')

@section('content')

    @php
        $verificationClasses = [
            'verified' => 'bg-[#E9EEDC] text-[#40512A]',
            'pending' => 'bg-[#F5EBD2] text-[#8A6425]',
            'rejected' => 'bg-red-50 text-red-700',
        ];
    @endphp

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
                        Monitor passenger booking requests across CampusRide.
                    </p>
                </div>

                <span
                    class="w-fit rounded-full border border-[#A3B18A] bg-[#E9EEDC] px-3 py-1.5 text-xs font-semibold text-[#40512A]">
                    Read-only administration
                </span>
            </div>
        </section>

        {{-- Student statistics --}}
        <section class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
                <p class="text-sm font-medium text-[#727665]">
                    Total Students
                </p>
                <p class="mt-3 text-3xl font-bold tabular-nums text-[#283618]">
                    {{ number_format($statistics['total']) }}
                </p>
                <p class="mt-2 text-xs text-[#858978]">
                    Registered student profiles
                </p>
            </article>

            <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
                <p class="text-sm font-medium text-[#727665]">
                    Pending Verification
                </p>
                <p class="mt-3 text-3xl font-bold tabular-nums text-[#8A6425]">
                    {{ number_format($statistics['pending']) }}
                </p>
                <p class="mt-2 text-xs text-[#858978]">
                    Awaiting administrator review
                </p>
            </article>

            <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
                <p class="text-sm font-medium text-[#727665]">
                    Verified Students
                </p>
                <p class="mt-3 text-3xl font-bold tabular-nums text-[#40512A]">
                    {{ number_format($statistics['verified']) }}
                </p>
                <p class="mt-2 text-xs text-[#858978]">
                    Approved student accounts
                </p>
            </article>

            <article class="rounded-xl border border-[#E0DDCF] bg-white p-5">
                <p class="text-sm font-medium text-[#727665]">
                    Rejected Applications
                </p>
                <p class="mt-3 text-3xl font-bold tabular-nums text-red-700">
                    {{ number_format($statistics['rejected']) }}
                </p>
                <p class="mt-2 text-xs text-[#858978]">
                    Applications not approved
                </p>
            </article>

        </section>

        {{-- Search and filters --}}
        <section class="mb-6 rounded-xl border border-[#E0DDCF] bg-white p-5">

            <div class="mb-5">
                <h2 class="font-bold text-[#283618]">
                    Search and Filter Students
                </h2>
                <p class="mt-1 text-xs text-[#858978]">
                    Search by name, email, enrollment number, department or programme.
                </p>
            </div>

            <form method="GET" action="{{ route('admin.students.index') }}"
                class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">

                {{-- Search --}}
                <div class="lg:col-span-2">
                    <label for="q" class="mb-2 block text-sm font-medium text-[#283618]">
                        Search
                    </label>

                    <input type="search" name="q" id="q" value="{{ $filters['q'] ?? '' }}"
                        placeholder="Name, email or enrollment number"
                        class="w-full rounded-lg border border-[#D6CFC0] px-4 py-2.5 text-sm text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]">
                </div>

                {{-- Verification filter --}}
                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-[#283618]">
                        Verification Status
                    </label>

                    <select name="status" id="status"
                        class="w-full rounded-lg border border-[#D6CFC0] bg-white px-4 py-2.5 text-sm text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]">
                        <option value="">All statuses</option>

                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>
                            Pending
                        </option>

                        <option value="verified" @selected(($filters['status'] ?? '') === 'verified')>
                            Verified
                        </option>

                        <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>
                            Rejected
                        </option>
                    </select>
                </div>

                {{-- Account filter --}}
                <div>
                    <label for="account_status" class="mb-2 block text-sm font-medium text-[#283618]">
                        Account Status
                    </label>

                    <select name="account_status" id="account_status"
                        class="w-full rounded-lg border border-[#D6CFC0] bg-white px-4 py-2.5 text-sm text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]">
                        <option value="">All accounts</option>

                        <option value="active" @selected(($filters['account_status'] ?? '') === 'active')>
                            Active
                        </option>

                        <option value="inactive" @selected(($filters['account_status'] ?? '') === 'inactive')>
                            Inactive
                        </option>
                    </select>
                </div>

                {{-- Actions --}}
                <div class="flex flex-wrap items-center gap-3 md:col-span-2 lg:col-span-4">

                    <button type="submit"
                        class="rounded-lg bg-[#606C38] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#4D592D] focus:outline-none focus:ring-2 focus:ring-[#A3B18A] focus:ring-offset-2">
                        Apply Filters
                    </button>

                    <a href="{{ route('admin.students.index') }}"
                        class="rounded-lg border border-[#D6CFC0] px-5 py-2.5 text-sm font-semibold text-[#283618] transition hover:bg-[#F7F5EB]">
                        Clear Filters
                    </a>

                </div>

            </form>
        </section>

        {{-- Student directory --}}
        <section class="overflow-hidden rounded-xl border border-[#E0DDCF] bg-white">

            <div
                class="flex flex-col justify-between gap-2 border-b border-[#E0DDCF] px-5 py-4 sm:flex-row sm:items-center">

                <div>
                    <h2 class="font-bold text-[#283618]">
                        Student Directory
                    </h2>

                    <p class="mt-1 text-xs text-[#858978]">
                        Showing {{ $students->firstItem() ?? 0 }}
                        to {{ $students->lastItem() ?? 0 }}
                        of {{ number_format($students->total()) }} students
                    </p>
                </div>

            </div>

            @if ($students->isNotEmpty())

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1150px] text-left text-sm">

                        <thead class="border-b border-[#E0DDCF] bg-[#F7F5EB]">
                            <tr>
                                <th class="px-5 py-4 font-semibold text-[#283618]">
                                    Student
                                </th>

                                <th class="px-5 py-4 font-semibold text-[#283618]">
                                    Enrollment Number
                                </th>

                                <th class="px-5 py-4 font-semibold text-[#283618]">
                                    Department
                                </th>

                                <th class="px-5 py-4 font-semibold text-[#283618]">
                                    Programme
                                </th>

                                <th class="px-5 py-4 font-semibold text-[#283618]">
                                    Verification
                                </th>

                                <th class="px-5 py-4 font-semibold text-[#283618]">
                                    Account
                                </th>

                                <th class="px-5 py-4 font-semibold text-[#283618]">
                                    Registered On
                                </th>

                                <th class="px-5 py-4 font-semibold text-[#283618]">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#E0DDCF]">

                            @foreach ($students as $student)
                                <tr class="transition hover:bg-[#FAF9F3]">

                                    {{-- Student --}}
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-[#283618]">
                                            {{ $student->user?->name ?? 'User unavailable' }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#858978]">
                                            {{ $student->user?->email ?? 'No email available' }}
                                        </p>
                                    </td>

                                    {{-- Enrollment --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-[#283618]">
                                        {{ $student->enrollment_number }}
                                    </td>

                                    {{-- Department --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-[#727665]">
                                        {{ $student->department }}
                                    </td>

                                    {{-- Programme --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-[#727665]">
                                        {{ $student->program }}
                                    </td>

                                    {{-- Verification status --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span
                                            class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $verificationClasses[$student->verification_status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($student->verification_status) }}
                                        </span>
                                    </td>

                                    {{-- Account status --}}
                                    <td class="whitespace-nowrap px-5 py-4">

                                        @if ($student->user?->is_active)
                                            <span
                                                class="rounded-full bg-[#E9EEDC] px-3 py-1.5 text-xs font-semibold text-[#40512A]">
                                                Active
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Registration date --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-[#727665]">
                                        {{ $student->created_at?->format('d M Y') ?? '—' }}
                                    </td>

                                    {{-- Actions --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <a href="{{ route('admin.students.show', $student) }}"
                                            class="inline-flex items-center rounded-lg border border-[#D6CFC0] px-3 py-2 text-xs font-semibold text-[#40512A] transition hover:border-[#606C38] hover:bg-[#F7F5EB]">
                                            View Details
                                        </a>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="border-t border-[#E0DDCF] px-5 py-4">
                    {{ $students->links() }}
                </div>
            @else
                {{-- Empty state --}}
                <div class="px-6 py-16 text-center">

                    <h3 class="text-lg font-bold text-[#283618]">
                        No Students Found
                    </h3>

                    <p class="mt-2 text-sm text-[#858978]">
                        No student records match the selected search criteria.
                    </p>

                    <a href="{{ route('admin.students.index') }}"
                        class="mt-5 inline-flex rounded-lg border border-[#D6CFC0] px-4 py-2 text-sm font-semibold text-[#283618] transition hover:bg-[#F7F5EB]">
                        View All Students
                    </a>

                </div>

            @endif

        </section>

    </div>

@endsection
