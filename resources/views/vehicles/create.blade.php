@extends('layouts.app')

@section('title', 'Register Vehicle | CampusRide')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">

    <section class="mb-8">
        <a href="{{ route('vehicles.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[#606C38] transition hover:text-[#4F5A2E]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
            </svg>
            Back to My Vehicles
        </a>

        <p class="mt-6 text-sm font-semibold uppercase tracking-[0.18em] text-[#7A8460]">Student portal</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#283618]">Register Your Vehicle</h1>
        <p class="mt-2 text-sm leading-6 text-[#737866]">
            Add your vehicle details to start offering rides to fellow Saurashtra University students.
        </p>
    </section>

    <section class="overflow-hidden rounded-2xl border border-[#D6CFC0] bg-white shadow-sm">
        <div class="border-b border-[#E8E4D9] bg-[#FCFBF7] px-6 py-5 sm:px-8">
            <h2 class="text-lg font-bold text-[#283618]">Vehicle Information</h2>
            <p class="mt-1 text-sm text-[#737866]">Fields marked with <span class="font-semibold text-red-600">*</span> are required.</p>
        </div>

        <form method="POST" action="{{ route('vehicles.store') }}" class="p-6 sm:p-8">
            @csrf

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

            <div class="space-y-6">
                <div>
                    <label for="registration_number" class="mb-2 block text-sm font-semibold text-[#283618]">
                        Vehicle Registration Number <span class="text-red-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="registration_number"
                        name="registration_number"
                        value="{{ old('registration_number') }}"
                        placeholder="e.g. GJ03AB1234"
                        maxlength="255"
                        required
                        autocomplete="off"
                        class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 uppercase text-[#283618] outline-none transition placeholder:normal-case placeholder:text-[#A0A294] focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">
                    @error('registration_number')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="vehicle_type" class="mb-2 block text-sm font-semibold text-[#283618]">
                        Vehicle Type <span class="text-red-600">*</span>
                    </label>
                    <select
                        id="vehicle_type"
                        name="vehicle_type"
                        required
                        class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">
                        <option value="">Select vehicle type</option>
                        <option value="Motorcycle" @selected(old('vehicle_type') === 'Motorcycle')>Motorcycle</option>
                        <option value="Scooter" @selected(old('vehicle_type') === 'Scooter')>Scooter</option>
                        <option value="Car" @selected(old('vehicle_type') === 'Car')>Car</option>
                    </select>
                    @error('vehicle_type')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="make" class="mb-2 block text-sm font-semibold text-[#283618]">Manufacturer</label>
                        <input
                            type="text"
                            id="make"
                            name="make"
                            value="{{ old('make') }}"
                            placeholder="e.g. Honda"
                            maxlength="255"
                            class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 text-[#283618] outline-none transition placeholder:text-[#A0A294] focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">
                        @error('make')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="model" class="mb-2 block text-sm font-semibold text-[#283618]">Model</label>
                        <input
                            type="text"
                            id="model"
                            name="model"
                            value="{{ old('model') }}"
                            placeholder="e.g. Activa 6G"
                            maxlength="255"
                            class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 text-[#283618] outline-none transition placeholder:text-[#A0A294] focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">
                        @error('model')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="color" class="mb-2 block text-sm font-semibold text-[#283618]">Vehicle Colour</label>
                        <input
                            type="text"
                            id="color"
                            name="color"
                            value="{{ old('color') }}"
                            placeholder="e.g. Black"
                            maxlength="255"
                            class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 text-[#283618] outline-none transition placeholder:text-[#A0A294] focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">
                        @error('color')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="seat_capacity" class="mb-2 block text-sm font-semibold text-[#283618]">
                            Passenger Seat Capacity <span class="text-red-600">*</span>
                        </label>
                        <input
                            type="number"
                            id="seat_capacity"
                            name="seat_capacity"
                            value="{{ old('seat_capacity') }}"
                            min="1"
                            max="65535"
                            required
                            placeholder="e.g. 2"
                            class="w-full rounded-xl border border-[#D6CFC0] bg-white px-4 py-3 text-[#283618] outline-none transition placeholder:text-[#A0A294] focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40">
                        <p class="mt-2 text-xs leading-5 text-[#858978]">
                            Enter the number of passenger seats available, excluding the driver.
                        </p>
                        @error('seat_capacity')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-8 rounded-xl border border-[#D6DFC8] bg-[#F1F4EA] p-4">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#606C38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/>
                    </svg>
                    <p class="text-sm leading-6 text-[#48552A]">
                        <strong>Important:</strong> Register only a vehicle that you are authorised to use. Your vehicle details will be associated with your verified student account.
                    </p>
                </div>
            </div>

            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-[#E8E4D9] pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('vehicles.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-[#D6CFC0] bg-white px-6 py-3 text-sm font-semibold text-[#606C38] transition hover:bg-[#F7F5EB] focus:outline-none focus:ring-2 focus:ring-[#A3B18A] focus:ring-offset-2">
                    Cancel
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-[#606C38] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#4F5A2E] focus:outline-none focus:ring-2 focus:ring-[#606C38] focus:ring-offset-2">
                    Register Vehicle
                </button>
            </div>
        </form>
    </section>

</main>
@endsection