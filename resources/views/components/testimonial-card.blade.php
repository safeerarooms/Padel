{{-- resources/views/components/testimonial-card.blade.php --}}

@props([
    'name',
    'role',
    'message',
    'initial' => 'A',
])

<div class="bg-white rounded-[28px] p-8 shadow-sm hover:shadow-xl transition duration-500">

    <div class="text-6xl font-cormorant text-[#d4727a]/20 leading-none mb-4">
        ”
    </div>

    <p class="text-[#666] leading-8 text-sm mb-8 italic">
        {{ $message }}
    </p>

    <div class="flex items-center gap-4">

        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#d4727a] to-[#f0b5ba] text-white flex items-center justify-center font-semibold">
            {{ $initial }}
        </div>

        <div>

            <h4 class="text-sm font-semibold text-[#1a1a1a]">
                {{ $name }}
            </h4>

            <p class="text-xs uppercase tracking-[0.15em] text-[#999287] mt-1">
                {{ $role }}
            </p>

        </div>

    </div>

</div>