@extends('layouts.app')

@section('title', 'The Court Collection - Padeline')

@section('content')
{{-- Mulai konten dengan padding-top agar tidak tertutup Navbar --}}
<div class="max-w-[1100px] mx-auto px-6 pt-36 pb-20">
    
    {{-- Header Section --}}
    <div class="mb-12">
        <span class="text-[10px] font-bold text-pink-accent uppercase tracking-[0.3em] mb-3 block">Premium Selection</span>
        <h1 class="font-serif text-[56px] leading-none mb-6 tracking-tighter">
            <span class="text-sage block">The Court</span>
            <span class="text-pink-accent italic">Collection</span>
        </h1>
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
            <p class="text-sage-mid text-sm max-w-[420px] leading-relaxed">
                Experience Padel in its most natural form. Curated arenas designed for elite performance and aesthetic tranquility.
            </p>
            <div class="relative w-full md:w-[300px] group">
                <input type="text" placeholder="Search courts..." 
                    class="w-full bg-warm-white/80 border border-sage/10 rounded-full py-3 px-6 text-xs focus:outline-none focus:border-sage focus:bg-warm-white transition-all shadow-sm">
                <button class="absolute right-5 top-3 text-sage group-hover:scale-110 transition-transform">🔍</button>
            </div>
        </div>
    </div>

    {{-- Filter Buttons --}}
    <div class="flex flex-wrap gap-3 mb-12">
        <button class="bg-sage text-warm-white px-6 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-md transition-all">All Courts</button>
        <button class="bg-warm-white/50 text-sage-mid border border-sage/5 px-6 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest hover:bg-sage hover:text-warm-white transition-all">Indoor</button>
        <button class="bg-warm-white/50 text-sage-mid border border-sage/5 px-6 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest hover:bg-sage hover:text-warm-white transition-all">Outdoor</button>
        <button class="bg-warm-white/50 text-sage-mid border border-sage/5 px-6 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest hover:bg-sage hover:text-warm-white transition-all">Panoramic View</button>
    </div>

    {{-- Grid System --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        {{-- Emerald Court (Large Card) --}}
<div class="md:col-span-2 relative group rounded-[40px] overflow-hidden shadow-3d h-[450px] transform transition-all duration-700 hover:shadow-2xl">
    <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&q=80" 
        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000">
    
    <div class="absolute inset-0 bg-gradient-to-t from-sage/90 via-sage/20 to-transparent p-10 flex flex-col justify-end">
        <div class="flex gap-2 mb-4 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
            <span class="bg-warm-white/90 backdrop-blur-md text-sage text-[9px] font-bold px-4 py-1.5 rounded-full uppercase">Premium Indoor</span>
            <span class="bg-pink-accent text-warm-white text-[9px] font-bold px-4 py-1.5 rounded-full uppercase shadow-lg">Popular</span>
        </div>
        
        <div class="flex justify-between items-end text-warm-white">
            <div>
                <h3 class="font-serif text-4xl font-bold mb-1 tracking-tight">Emerald Court</h3>
                <p class="text-[10px] opacity-90 uppercase tracking-[0.2em] italic">⭐ 4.9 · Panoramic Glass Wall</p>
            </div>
            <div class="text-right">
                <p class="text-3xl font-bold mb-3">Rp 250k<span class="text-xs font-light opacity-80">/jam</span></p>
                
                {{-- TOMBOL BOOKING SAJA --}}
                <a href="{{ route('courts.show', ['court' => 1]) }}" class="bg-warm-white text-sage px-6 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-pink-accent hover:text-white transition-all shadow-md inline-block">
                    Book Now
                </a>
            </div>
        </div>
    </div>
</div>

        {{-- Gold Court --}}
        <div class="bg-warm-white p-4 rounded-[40px] shadow-3d group hover:-translate-y-4 transition-all duration-500 border border-white/50">
            <div class="h-[280px] rounded-[32px] overflow-hidden mb-5">
                <img src="https://images.unsplash.com/photo-1592709823125-a191f07a2a5e?auto=format&fit=crop&q=80" 
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
            </div>
            <div class="px-3 pb-3">
                <div class="flex justify-between items-start mb-4 text-sage">
                    <div>
                        <h3 class="font-serif text-xl font-bold">Gold Court</h3>
                        <p class="text-[9px] text-sage-mid uppercase tracking-widest mt-1">Outdoor • Panoramic</p>
                    </div>
                    <span class="text-pink-accent text-[11px] font-bold italic">⭐ 4.8</span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-sage/5 text-sage">
                    <p class="font-bold text-lg">Rp 180k<span class="text-[10px] font-light opacity-60">/hr</span></p>
                    <button class="bg-pink-accent/10 text-pink-accent px-5 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-pink-accent hover:text-white transition-all">Book</button>
                </div>
            </div>
        </div>

        {{-- Diamond Court --}}
        <div class="bg-warm-white p-4 rounded-[40px] shadow-3d group hover:-translate-y-4 transition-all duration-500 border border-white/50">
            <div class="h-[280px] rounded-[32px] overflow-hidden mb-5 text-center flex items-center justify-center bg-sage/5 italic text-sage/10 font-serif text-5xl">
                Diamond
            </div>
            <div class="px-3 pb-3 text-sage">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-serif text-xl font-bold">Diamond Court</h3>
                        <p class="text-[9px] text-sage-mid uppercase tracking-widest mt-1">Indoor • Minimalist</p>
                    </div>
                    <span class="text-pink-accent text-[11px] font-bold italic">⭐ 4.7</span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-sage/5">
                    <p class="font-bold text-lg">Rp 210k<span class="text-[10px] font-light opacity-60">/hr</span></p>
                    <button class="bg-pink-accent/10 text-pink-accent px-5 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-pink-accent hover:text-white transition-all">Book</button>
                </div>
            </div>
        </div>

        {{-- Deluxe Arena --}}
        <div class="md:col-span-2 bg-[#F2E6D9] rounded-[40px] overflow-hidden shadow-3d flex flex-col md:flex-row items-center group hover:shadow-2xl transition-all duration-500">
            <div class="w-full md:w-1/2 h-[250px] md:h-full">
                <img src="https://images.unsplash.com/photo-1599422314077-f4dfdaa4cd09?auto=format&fit=crop&q=80" 
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000">
            </div>
            <div class="w-full md:w-1/2 p-10 text-sage">
                <span class="text-[10px] font-bold text-pink-accent uppercase tracking-[0.3em] block mb-3">🏅 Pro Grade</span>
                <h3 class="font-serif text-3xl font-bold mb-4 tracking-tight">Deluxe Arena</h3>
                <p class="text-[12px] text-sage-mid leading-relaxed mb-8">Highest specification court featuring WPT-standard turf and specialized acoustic dampening.</p>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[9px] text-sage-mid/60 uppercase font-bold mb-1">Pricing</p>
                        <p class="text-2xl font-bold">Rp 300k<span class="text-xs font-light opacity-60">/hr</span></p>
                    </div>
                    <button class="w-12 h-12 bg-sage text-warm-white rounded-full flex items-center justify-center hover:scale-110 transition-all shadow-lg text-xl"> → </button>
                </div>
            </div>
        </div>

        {{-- Silver Court --}}
        <div class="bg-warm-white p-4 rounded-[40px] shadow-3d group hover:-translate-y-4 transition-all duration-500 border border-white/50">
            <div class="h-[280px] rounded-[32px] overflow-hidden mb-5 shadow-inner">
                <img src="https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&q=80" 
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
            </div>
            <div class="px-3 pb-3 text-sage">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-serif text-xl font-bold">Silver Court</h3>
                        <p class="text-[9px] text-sage-mid uppercase tracking-widest mt-1">Outdoor • Shaded</p>
                    </div>
                    <span class="text-pink-accent text-[11px] font-bold italic">⭐ 4.6</span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-sage/5">
                    <p class="font-bold text-lg">Rp 150k<span class="text-[10px] font-light opacity-60">/hr</span></p>
                    <button class="bg-pink-accent/10 text-pink-accent px-5 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-pink-accent hover:text-white transition-all">Book</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection