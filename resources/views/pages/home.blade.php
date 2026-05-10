@extends('layouts.app')

@section('content')

<section class="min-h-screen flex items-center pt-28 pb-20">

    <div class="max-w-7xl mx-auto px-6 lg:px-12 grid lg:grid-cols-2 gap-20 items-center">

        {{-- LEFT --}}
        <div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#d4727a]/10 border border-[#d4727a]/20 text-[#d4727a] uppercase tracking-[0.2em] text-[11px] font-semibold mb-8">
                Premium Padel Club
            </div>

            <h1 class="font-cormorant text-7xl lg:text-[110px] leading-none font-light text-[#1a1a1a]">

                Performance

                <span class="italic font-semibold text-[#4a5941] block">
                    your Skills
                </span>

                Here.

            </h1>

        </div>

    </div>

</section>

@endsection