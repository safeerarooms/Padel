{{-- resources/views/components/court-card.blade.php --}}

@props([
    'name',
    'price',
    'type',
    'surface',
    'image' => null,
])

<div
    class="group overflow-hidden rounded-[28px] border border-[#ece7df] bg-[#fdfcf9] hover:-translate-y-2 hover:shadow-2xl transition duration-500"
>

    {{-- Image --}}
    <div class="relative h-[260px] overflow-hidden">

        @if($image)

            <img
                src="{{ $image }}"
                alt="{{ $name }}"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
            >

        @else

            <div class="w-full h-full bg-gradient-to-br from-[#32422d] via-[#4a5941] to-[#93ab84] relative">

                <div class="absolute inset-0 opacity-10">

                    <svg class="w-full h-full" viewBox="0 0 500 500">
                        <rect x="50" y="50" width="400" height="400" fill="none" stroke="white" stroke-width="3"/>
                        <line x1="50" y1="250" x2="450" y2="250" stroke="white" stroke-width="2"/>
                        <line x1="250" y1="50" x2="250" y2="450" stroke="white" stroke-width="2"/>
                    </svg>

                </div>

            </div>

        @endif

        <div class="absolute top-4 left-4 px-4 py-2 rounded-xl bg-black/40 backdrop-blur-md text-white text-[11px] uppercase tracking-[0.2em]">
            Premium Court
        </div>

    </div>

    {{-- Content --}}
    <div class="p-7">

        <div class="flex items-start justify-between mb-5">

            <div>

                <h3 class="font-cormorant text-3xl font-semibold text-[#1a1a1a]">
                    {{ $name }}
                </h3>

                <p class="text-sm text-[#777] mt-1">
                    {{ $type }}
                </p>

            </div>

            <div class="text-right">

                <div class="font-cormorant text-2xl font-bold text-[#4a5941]">
                    Rp {{ number_format($price,0,',','.') }}
                </div>

                <div class="text-xs text-[#999] italic">
                    per hour
                </div>

            </div>

        </div>

        <div class="flex gap-3 mb-6">

            <div class="px-4 py-2 rounded-xl bg-[#f4f0ea] text-xs text-[#666]">
                {{ $surface }}
            </div>

            <div class="px-4 py-2 rounded-xl bg-[#f4f0ea] text-xs text-[#666]">
                Indoor
            </div>

        </div>

        <button
            class="w-full h-12 rounded-2xl bg-[#4a5941] text-white text-sm font-medium hover:bg-[#5d7051] transition"
        >
            Booking Sekarang
        </button>

    </div>

</div>