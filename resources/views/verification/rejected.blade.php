@extends('layouts.app')

@section('title', 'Verification Rejected | CampusRide')

@section('content')
    <main class="flex min-h-[75vh] items-center justify-center px-6 py-16">
        <div class="w-full max-w-2xl rounded-3xl border border-[#E0DDCF] bg-white p-8 shadow-sm md:p-12">

            {{-- Status Icon --}}
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-[#F9E5E1] text-4xl text-[#A13D32]">
                !
            </div>

            <div class="text-center">

                {{-- Status Badge --}}
                <span class="mt-6 inline-block rounded-full bg-[#F9E5E1] px-4 py-2 text-sm font-semibold text-[#A13D32]">
                    Verification Rejected
                </span>

                {{-- Main Message --}}
                <h1 class="mt-6 text-3xl font-bold text-[#283618]">
                    Your application was not approved.
                </h1>

                <p class="mt-4 leading-7 text-[#727665]">
                    Please review the administrator's feedback below.
                    You can correct your supporting information and
                    submit your application again.
                </p>

            </div>

            {{-- Latest Rejection Reason --}}
            <div class="mt-8 rounded-xl border border-red-200 bg-red-50 p-5">
                <h2 class="font-semibold text-red-800">
                    Administrator's feedback
                </h2>

                <p class="mt-2 text-sm leading-6 text-red-700">
                    {{ $rejectionReview?->remarks ?? 'No rejection remarks were provided.' }}
                </p>
            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mt-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Resubmission Form --}}
            <form
                method="POST"
                action="{{ route('verification.resubmit') }}"
                enctype="multipart/form-data"
                class="mt-8 space-y-6">

                @csrf

                {{-- Explanation --}}
                <div>
                    <label
                        for="resubmission_message"
                        class="mb-2 block text-sm font-semibold text-[#283618]">
                        Explanation of corrections
                    </label>

                    <textarea
                        id="resubmission_message"
                        name="resubmission_message"
                        rows="4"
                        minlength="10"
                        maxlength="2000"
                        required
                        placeholder="Explain what you have corrected or clarified..."
                        class="w-full rounded-xl border border-[#D6CFC0] p-4 text-sm text-[#283618] outline-none transition focus:border-[#606C38] focus:ring-1 focus:ring-[#606C38]">{{ old('resubmission_message') }}</textarea>

                    @error('resubmission_message')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Updated Supporting Document --}}
                <div>
                    <label
                        for="proof_document"
                        class="mb-2 block text-sm font-semibold text-[#283618]">
                        Updated supporting document
                    </label>

                    <input
                        id="proof_document"
                        name="proof_document"
                        type="file"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required
                        class="w-full rounded-xl border border-[#D6CFC0] bg-white p-3 text-sm">

                    <p class="mt-2 text-xs text-[#858978]">
                        Accepted formats: PDF, JPG, JPEG and PNG.
                        Maximum size: 5 MB.
                    </p>

                    @error('proof_document')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#606C38] px-7 py-3.5 font-semibold text-white transition hover:bg-[#48552A]">
                    Resubmit Application
                </button>

            </form>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
                @csrf

                <button
                    type="submit"
                    class="text-sm font-medium text-[#727665] transition hover:text-[#283618]">
                    Log out
                </button>
            </form>

        </div>
    </main>
@endsection