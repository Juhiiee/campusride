<nav class="border-b border-[#DDD8C8] bg-[#F4F1E7]">

    <div class="mx-auto flex h-[72px] max-w-7xl items-center justify-between px-5 sm:px-7 lg:px-10">

        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" class="group">

            <div class="text-[22px] font-bold tracking-[-0.04em] text-[#17342C]">
                Campus<span class="text-[#61745F]">Ride</span>
            </div>

            <div class="mt-0.5 text-[8px] font-semibold uppercase tracking-[0.28em] text-[#71816C]">
                University Carpool
            </div>

        </a>


        {{-- Desktop navigation --}}
        <div class="hidden items-center gap-8 md:flex">

            <a
                href="#"
                class="text-sm font-medium text-[#526159] transition hover:text-[#61745F]"
            >
                Find a Ride
            </a>

            <a
                href="#"
                class="text-sm font-medium text-[#526159] transition hover:text-[#61745F]"
            >
                Offer a Ride
            </a>

            <a
                href="#"
                class="text-sm font-medium text-[#526159] transition hover:text-[#61745F]"
            >
                My Bookings
            </a>

        </div>


        {{-- User area --}}
        <div class="flex items-center gap-3">

            {{-- User information --}}
            <div class="hidden text-right sm:block">

                <p class="text-sm font-semibold text-[#26382E]">
                    {{ auth()->user()->name }}
                </p>

                <p class="text-[11px] text-[#718078]">
                    {{ auth()->user()->student_id }}
                </p>

            </div>


            {{-- Avatar --}}
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#AAB9A3] text-sm font-semibold text-[#3F5140]">

                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

            </div>


            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button
                    type="submit"
                    class="ml-1 text-xs font-medium text-[#687568] transition hover:text-[#17342C]"
                >
                    Logout
                </button>

            </form>

        </div>

    </div>

</nav>