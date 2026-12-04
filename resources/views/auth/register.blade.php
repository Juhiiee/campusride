@extends('layouts.app')

@section('title', 'Student Registration | CampusRide')

@section('content')

<main class="px-4 py-12 sm:px-6">

    <div class="mx-auto w-full max-w-2xl">

        {{-- Page Heading --}}
        <div class="mb-8 text-center">

            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#606C38] text-2xl font-bold text-white shadow-sm">
                C
            </div>

            <h1 class="mt-4 text-3xl font-bold tracking-tight">
                Create your account
            </h1>

            <p class="mt-2 text-[#727665]">
                Join your Saurashtra University community.
            </p>

        </div>


        {{-- Registration Card --}}
        <section class="rounded-2xl border border-[#E0DDCF] bg-white p-6 shadow-sm sm:p-9">

            <div class="mb-8">

                <h2 class="text-2xl font-bold">
                    Student Registration
                </h2>

                <p class="mt-2 text-sm leading-6 text-[#727665]">
                    Register using your university student details.
                    Your account will require administrator verification
                    before you can access CampusRide features.
                </p>

            </div>


            {{-- Validation Errors --}}
            @if ($errors->any())

                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4"
                     role="alert">

                    <p class="font-semibold text-red-700">
                        Please correct the following errors:
                    </p>

                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- Registration Form --}}
            <form
                id="registrationForm"
                method="POST"
                action="{{ route('register.store') }}"
                class="space-y-6">

                @csrf


                {{-- Account Details --}}
                <div>

                    <h3 class="text-lg font-bold">
                        Account Details
                    </h3>

                    <p class="mt-1 text-sm text-[#727665]">
                        Enter the email address and password you want to use.
                    </p>

                </div>


                {{-- Email --}}
                <div>

                    <label for="email"
                           class="mb-2 block text-sm font-semibold">
                        Email address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="Enter your email address"
                        class="w-full rounded-xl border border-[#D6CFC0] px-4 py-3 outline-none transition placeholder:text-gray-400 focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Password Fields --}}
                <div class="grid gap-5 sm:grid-cols-2">

                    <div>

                        <label for="password"
                               class="mb-2 block text-sm font-semibold">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Minimum 8 characters"
                            class="w-full rounded-xl border border-[#D6CFC0] px-4 py-3 outline-none transition placeholder:text-gray-400 focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40"
                        >

                        @error('password')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <div>

                        <label for="password_confirmation"
                               class="mb-2 block text-sm font-semibold">
                            Confirm password
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Re-enter password"
                            class="w-full rounded-xl border border-[#D6CFC0] px-4 py-3 outline-none transition placeholder:text-gray-400 focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40"
                        >

                    </div>

                </div>


                {{-- University Details --}}
                <div class="border-t border-[#E0DDCF] pt-6">

                    <h3 class="text-lg font-bold">
                        University Details
                    </h3>

                    <p class="mt-1 text-sm leading-6 text-[#727665]">
                        Enter your enrollment number to retrieve your
                        registered university details.
                    </p>

                </div>


                {{-- Enrollment Number --}}
                <div>

                    <label for="enrollment_number"
                           class="mb-2 block text-sm font-semibold">
                        Enrollment number
                    </label>

                    <div class="flex flex-col gap-3 sm:flex-row">

                        <input
                            type="text"
                            id="enrollment_number"
                            name="enrollment_number"
                            value="{{ old('enrollment_number') }}"
                            required
                            placeholder="Enter your enrollment number"
                            class="min-w-0 flex-1 rounded-xl border border-[#D6CFC0] px-4 py-3 outline-none transition placeholder:text-gray-400 focus:border-[#606C38] focus:ring-2 focus:ring-[#A3B18A]/40"
                        >

                        <button
                            type="button"
                            id="lookupStudent"
                            class="rounded-xl bg-[#606C38] px-5 py-3 font-semibold text-white transition hover:bg-[#48552A] disabled:cursor-not-allowed disabled:opacity-50">

                            Check number

                        </button>

                    </div>


                    <p
                        id="lookupMessage"
                        role="status"
                        aria-live="polite"
                        class="mt-2 text-sm">
                    </p>


                    @error('enrollment_number')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Retrieved Student Name --}}
                <div>

                    <label for="name"
                           class="mb-2 block text-sm font-semibold">
                        Full name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        readonly
                        placeholder="Automatically filled after verification"
                        class="w-full cursor-not-allowed rounded-xl border border-[#D6CFC0] bg-[#F7F5EB] px-4 py-3 text-[#48552A]"
                    >

                </div>


                {{-- Department and Programme --}}
                <div class="grid gap-5 sm:grid-cols-2">

                    <div>

                        <label for="department"
                               class="mb-2 block text-sm font-semibold">
                            Department
                        </label>

                        <input
                            type="text"
                            id="department"
                            name="department"
                            value="{{ old('department') }}"
                            required
                            readonly
                            placeholder="Automatically filled"
                            class="w-full cursor-not-allowed rounded-xl border border-[#D6CFC0] bg-[#F7F5EB] px-4 py-3 text-[#48552A]"
                        >

                    </div>


                    <div>

                        <label for="program"
                               class="mb-2 block text-sm font-semibold">
                            Programme
                        </label>

                        <input
                            type="text"
                            id="program"
                            name="program"
                            value="{{ old('program') }}"
                            required
                            readonly
                            placeholder="Automatically filled"
                            class="w-full cursor-not-allowed rounded-xl border border-[#D6CFC0] bg-[#F7F5EB] px-4 py-3 text-[#48552A]"
                        >

                    </div>

                </div>


                {{-- Verification Notice --}}
                <div class="rounded-xl border border-[#D6CFC0] bg-[#F7F5EB] p-4">

                    <p class="text-sm font-semibold text-[#48552A]">
                        <span class="mr-1">🎓</span>
                        Student verification required
                    </p>

                    <p class="mt-1 text-sm leading-6 text-[#727665]">
                        After registration, your account will remain pending
                        until an administrator verifies your student details.
                    </p>

                </div>


                {{-- Submit --}}
                <button
                    type="submit"
                    id="registerButton"
                    disabled
                    class="w-full rounded-xl bg-[#606C38] px-5 py-3.5 font-semibold text-white shadow-sm transition hover:bg-[#48552A] disabled:cursor-not-allowed disabled:opacity-50">

                    Create Student Account

                </button>

                <p class="text-center text-xs text-[#858978]">
                    First verify your enrollment number to enable registration.
                </p>

            </form>


            {{-- Login Link --}}
            <p class="mt-7 text-center text-sm text-[#727665]">

                Already have an account?

                <a href="{{ route('login') }}"
                   class="font-semibold text-[#606C38] hover:underline">
                    Log in here
                </a>

            </p>

        </section>

    </div>

</main>


{{-- Enrollment Number Lookup --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('registrationForm');

    const enrollmentInput = document.getElementById('enrollment_number');
    const lookupButton = document.getElementById('lookupStudent');
    const lookupMessage = document.getElementById('lookupMessage');

    const nameInput = document.getElementById('name');
    const departmentInput = document.getElementById('department');
    const programInput = document.getElementById('program');

    const registerButton = document.getElementById('registerButton');

    let verifiedEnrollmentNumber = '';


    function clearStudentDetails() {

        nameInput.value = '';
        departmentInput.value = '';
        programInput.value = '';

        verifiedEnrollmentNumber = '';

        registerButton.disabled = true;
        registerButton.classList.add('opacity-50', 'cursor-not-allowed');

    }


    function showMessage(message, type) {

        lookupMessage.textContent = message;

        lookupMessage.className = 'mt-2 text-sm ' +
            (type === 'success'
                ? 'text-green-700'
                : 'text-red-600');

    }


    clearStudentDetails();


    enrollmentInput.addEventListener('input', function () {

        clearStudentDetails();
        lookupMessage.textContent = '';

    });


    lookupButton.addEventListener('click', async function () {

        const enrollmentNumber = enrollmentInput.value.trim();

        clearStudentDetails();

        if (!enrollmentNumber) {

            showMessage(
                'Please enter your enrollment number.',
                'error'
            );

            return;

        }


        lookupButton.disabled = true;
        lookupButton.textContent = 'Checking...';


        try {

            const response = await fetch(
                @json(route('enrollment.lookup')),
                {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',

                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },

                    body: JSON.stringify({
                        enrollment_number: enrollmentNumber
                    })
                }
            );


            const data = await response.json();


            if (!response.ok) {

                throw new Error(
                    data.message || 'Unable to verify enrollment number.'
                );

            }


            nameInput.value = data.student_name;
            departmentInput.value = data.department;
            programInput.value = data.program;

            verifiedEnrollmentNumber = enrollmentNumber;

            registerButton.disabled = false;

            registerButton.classList.remove(
                'opacity-50',
                'cursor-not-allowed'
            );


            showMessage(
                'Enrollment number verified. Your university details have been retrieved.',
                'success'
            );


        } catch (error) {

            clearStudentDetails();

            showMessage(error.message, 'error');


        } finally {

            lookupButton.disabled = false;
            lookupButton.textContent = 'Check number';

        }

    });


    form.addEventListener('submit', function (event) {

        if (
            !verifiedEnrollmentNumber ||
            enrollmentInput.value.trim() !== verifiedEnrollmentNumber
        ) {

            event.preventDefault();

            showMessage(
                'Please verify your enrollment number before registering.',
                'error'
            );

        }

    });

});
</script>

@endsection
