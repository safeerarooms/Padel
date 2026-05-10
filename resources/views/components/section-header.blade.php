{{-- resources/views/components/section-header.blade.php --}}

@props([
    'title',
    'description' => null,
])

<div class="text-center mb-16">

    <h2 class="font-cormorant text-5xl lg:text-6xl font-semibold text-[#1a1a1a] mb-5">
        {{ $title }}
    </h2>

    @if($description)
        <p class="max-w-2xl mx-auto text-sm lg:text-base text-[#666] leading-8">
            {{ $description }}
        </p>
    @endif

</div>