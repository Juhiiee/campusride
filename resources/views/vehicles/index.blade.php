@extends('layouts.app')

@section('title', 'My Vehicles | CampusRide')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    <section class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#7A8460]">Student portal</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#283618]">My Vehicles</h1>
            <p class="mt-2 text-sm leading-6 text-[#737866]">Manage the vehicles registered to your account.</p>
        </div>

        <a href="{{ route('vehicles.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#606C38] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#4F5A2E] focus:outline-none focus:ring-2 focus:ring-[#606C38] focus:ring-offset-2">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
            </svg>
            Register Vehicle
        </a>
    </section>

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700" role="alert">
            {{ session('error') }}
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

    @if($vehicles->isEmpty())
        <section class="rounded-2xl border border-[#D6CFC0] bg-white px-6 py-16 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#EEF0E7] text-[#606C38]">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 11l1.4-4.2A2 2 0 0 1 8.3 5.5h7.4a2 2 0 0 1 1.9 1.3L19 11m-14 0h14a2 2 0 0 1 2 2v4h-2m-14 0H3v-4a2 2 0 0 1 2-2Zm2 6h10M7 14h.01M17 14h.01M7 17v2m10-2v2"/>
                </svg>
            </div>
            <h2 class="mt-5 text-xl font-bold text-[#283618]">No vehicles registered yet</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#737866]">
                Register your vehicle to start offering rides to fellow Saurashtra University students.
            </p>
            <a href="{{ route('vehicles.create') }}"
               class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#606C38] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#4F5A2E] focus:outline-none focus:ring-2 focus:ring-[#606C38] focus:ring-offset-2">
                Register Your First Vehicle
            </a>
        </section>
    @else
        <div class="mb-5 flex items-center justify-between gap-3">
            <p class="text-sm text-[#737866]">Your registered vehicles</p>
            <span class="rounded-full bg-[#EEF0E7] px-3 py-1 text-xs font-semibold text-[#606C38]">
                {{ $vehicles->count() }} {{ \Illuminate\Support\Str::plural('vehicle', $vehicles->count()) }}
            </span>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($vehicles as $vehicle)
                <article class="flex h-full flex-col overflow-hidden rounded-2xl border border-[#D6CFC0] bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-4 border-b border-[#E8E4D9] bg-[#FCFBF7] p-5">
                        <div class="min-w-0">
                            <span class="inline-flex rounded-full bg-[#EEF0E7] px-3 py-1 text-xs font-semibold text-[#606C38]">
                                {{ $vehicle->vehicle_type }}
                            </span>
                            <h2 class="mt-3 break-words text-lg font-bold text-[#283618]">
                                {{ $vehicle->make ?: $vehicle->vehicle_type }} {{ $vehicle->model }}
                            </h2>
                            <p class="mt-1 break-all text-sm font-semibold uppercase tracking-wide text-[#858978]">
                                {{ $vehicle->registration_number }}
                            </p>
                        </div>

                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-2xl shadow-sm" aria-hidden="true">
                            @switch($vehicle->vehicle_type)
                                @case('Motorcycle')
                                @case('Scooter')
                                    🛵
                                    @break
                                @case('Car')
                                    🚗
                                    @break
                                @default
                                    🚘
                            @endswitch
                        </span>
                    </div>

                    <div class="flex-1 p-5">
                        <dl class="space-y-4 text-sm">
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-[#858978]">Colour</dt>
                                <dd class="text-right font-semibold text-[#283618]">{{ $vehicle->color ?: 'Not specified' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-[#858978]">Passenger seats</dt>
                                <dd class="text-right font-semibold text-[#283618]">{{ $vehicle->seat_capacity }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="border-t border-[#E8E4D9] bg-[#FCFBF7] px-5 py-4">
                        <form method="POST"
                              action="{{ route('vehicles.destroy', $vehicle) }}"
                              onsubmit="return confirm('Are you sure you want to delete this vehicle?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-2 text-sm font-semibold text-red-700 transition hover:text-red-800 focus:outline-none focus:underline">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/>
                                </svg>
                                Remove Vehicle
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        @if(method_exists($vehicles, 'hasPages') && $vehicles->hasPages())
            <div class="mt-8">
                {{ $vehicles->links() }}
            </div>
        @endif
    @endif

</main>
@endsection