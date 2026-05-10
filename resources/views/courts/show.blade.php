@extends('layouts.app')

@section('title', 'The Emerald Court - Padeline')

@section('content')
<div class="max-w-[1100px] mx-auto px-6 pt-36 pb-20">
    
    <div class="flex flex-col md:flex-row justify-between items-start gap-8 mb-10">
        <div class="max-w-[600px]">
            <div class="flex items-center gap-3 mb-4">
                <span class="bg-sage text-warm-white text-[9px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">Premium Court</span>
                <span class="text-pink-accent text-[11px] font-bold italic">⭐ 4.9 (120+ Reviews)</span>
            </div>
            <h1 class="font-serif text-[56px] leading-[0.9] mb-4">
                <span class="text-sage block">The Emerald</span>
                <span class="text-sage-light italic">Court</span>
            </h1>
        </div>
        <p class="text-sage-mid text-sm leading-relaxed max-w-[380px] md:text-right md:mt-12">
            A serene oasis where high-performance Padel meets architectural elegance. Experience the game amidst lush botanical surroundings and premium amenities.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-16">
        <div class="md:col-span-7 h-[500px] rounded-[40px] overflow-hidden shadow-3d group">
            <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&q=80" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000">
        </div>
        
        <div class="md:col-span-5 grid grid-cols-2 gap-4">
            <div class="col-span-2 h-[240px] rounded-[30px] overflow-hidden shadow-sm">
                <img src="https://images.unsplash.com/photo-1599422314077-f4dfdaa4cd09?auto=format&fit=crop&q=80" 
                     class="w-full h-full object-cover">
            </div>
            <div class="h-[244px] rounded-[30px] overflow-hidden shadow-sm">
                <img src="https://images.unsplash.com/photo-1554062614-6da4d930f73b?auto=format&fit=crop&q=80" 
                     class="w-full h-full object-cover">
            </div>
            <div class="h-[244px] rounded-[30px] overflow-hidden shadow-sm bg-sage/5 flex items-center justify-center">
                <img src="https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&q=80" 
                     class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-12 relative">
        
        <div class="flex-1">
            <h3 class="font-serif text-2xl font-bold text-sage mb-6">Court Specifications</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
                @php
                    $specs = [
                        ['label' => 'Surface Type', 'val' => 'Mondo Supercourt'],
                        ['label' => 'Lighting', 'val' => 'LED Pro-Focus'],
                        ['label' => 'Enclosure', 'val' => 'Panoramic Glass'],
                        ['label' => 'Height', 'val' => '12m Ceiling']
                    ];
                @endphp
                @foreach($specs as $spec)
                <div class="bg-warm-white p-4 rounded-2xl border border-sage/5 shadow-sm">
                    <p class="text-[8px] uppercase tracking-widest text-gray-400 font-bold mb-1">{{ $spec['label'] }}</p>
                    <p class="text-[11px] font-bold text-sage">{{ $spec['val'] }}</p>
                </div>
                @endforeach
            </div>

            <p class="text-sage-mid text-sm leading-relaxed mb-12">
                Terletak di jantung kota, The Matcha Sanctuary menawarkan pengalaman Padel yang tak tertandingi. Lapangan kami menggunakan standar WPT (World Padel Tour) dengan rumput sintetis berkualitas tinggi yang dirancang untuk performa maksimal dan keamanan sendi. Atmosfer yang tenang dengan dikelilingi oleh vegetasi tropis memberikan ketenangan bagi setiap pemain.
            </p>

            <h3 class="font-serif text-2xl font-bold text-sage mb-6">World-Class Facilities</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
                @php
                    $facilities = [
                        ['icon' => '☕', 'title' => 'Botanical Cafe', 'desc' => 'Nikmati matcha latte organik setelah pertandingan.'],
                        ['icon' => '🚿', 'title' => 'Premium Showers', 'desc' => 'Fasilitas mandi mewah dengan handuk bersih.'],
                        ['icon' => '🔐', 'title' => 'Secure Lockers', 'desc' => 'Loker digital yang aman untuk barang berharga.']
                    ];
                @endphp
                @foreach($facilities as $f)
                <div class="bg-[#FDF3E7] p-6 rounded-[30px] border border-white/50">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-lg mb-4 shadow-sm">
                        {{ $f['icon'] }}
                    </div>
                    <h4 class="font-serif text-lg font-bold text-sage mb-2">{{ $f['title'] }}</h4>
                    <p class="text-[10px] text-sage-mid leading-relaxed">{{ $f['desc'] }}</p>
                </div>
                @endforeach
            </div>

            <h3 class="font-serif text-2xl font-bold text-sage mb-6">Location</h3>
            <div class="w-full h-[300px] rounded-[40px] bg-[#E8F0E0] relative overflow-hidden shadow-inner border border-sage/10">
                <div class="absolute inset-0 opacity-40" style="background-image: radial-gradient(#4a5941 0.5px, transparent 0.5px); background-size: 20px 20px;"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                    <div class="bg-sage text-warm-white px-6 py-3 rounded-full shadow-2xl flex items-center gap-3 whitespace-nowrap group hover:scale-105 transition-transform">
                        <span>📍</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Grand City, South Sumatera</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-[360px]">
            <div class="lg:sticky lg:top-36 bg-white p-8 rounded-[40px] shadow-3d border border-sage/5">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <p class="text-[10px] uppercase tracking-widest text-gray-400 font-bold mb-1">Starting From</p>
                        <p class="text-3xl font-bold text-sage">Rp 250k<span class="text-xs font-light">/hr</span></p>
                    </div>
                    <div class="w-10 h-10 bg-pink-accent/10 rounded-full flex items-center justify-center text-pink-accent">
                        ⚡
                    </div>
                </div>

                <div class="space-y-4 mb-8">
                    <div class="flex items-center gap-4 text-xs text-sage-mid">
                        <span class="opacity-60">📅</span>
                        <span>Available Daily: 06:00 - 23:00</span>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-sage-mid">
                        <span class="opacity-60">👥</span>
                        <span>Up to 4 Players</span>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-sage-mid">
                        <span class="opacity-60">✅</span>
                        <span>Instant Confirmation</span>
                    </div>
                </div>

                <div class="bg-[#FEF9F2] p-5 rounded-2xl border border-[#F2E6D9] mb-8">
                    <p class="text-[8px] font-bold text-pink-accent uppercase tracking-widest mb-1">Member Benefit</p>
                    <p class="text-[10px] text-sage-mid leading-relaxed">Get 20% discount on every booking if you are a Club Member.</p>
                </div>

                <button class="w-full bg-sage text-warm-white py-4 rounded-2xl text-xs font-bold uppercase tracking-[0.2em] shadow-lg hover:bg-sage-mid hover:-translate-y-1 transition-all flex items-center justify-center gap-3 group">
                    Lanjut ke Booking
                    <span class="group-hover:translate-x-2 transition-transform">→</span>
                </button>
                
                <p class="text-[9px] text-center text-gray-400 mt-4 italic">No credit card required for initial reservation.</p>
            </div>
        </div>

    </div>
</div>
@endsection