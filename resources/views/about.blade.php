@extends('layouts.app')

@section('title', 'About Us - Padeline')

@section('content')
<div class="bg-[#F4F1E8] min-h-screen font-sans text-[#2D3F2D] overflow-x-hidden">
    
    <section class="pt-44 pb-24 px-10 max-w-[1400px] mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            <div class="lg:col-span-7">
                <span class="text-[10px] font-bold uppercase tracking-[0.4em] text-[#A67B5B] mb-6 block">Our Roots</span>
                <h1 class="font-serif text-[72px] lg:text-[90px] leading-[0.9] text-[#4A5D4A] font-bold tracking-tighter mb-8">
                    Where Athleticism Meets <span class="text-[#D98A9F] italic">Natural Artistry.</span>
                </h1>
                <p class="max-w-[500px] text-lg leading-relaxed text-[#4A5D4A]/70 font-light italic">
                    The Botanical Athlete is more than a Padel club. We are a sanctuary where high-performance sports and organic lifestyle coexist in a curated, editorial experience.
                </p>
            </div>
            <div class="lg:col-span-5">
                <div class="relative group">
                    <div class="absolute -inset-4 border border-[#4A5D4A]/10 rounded-[50px] group-hover:inset-0 transition-all duration-700"></div>
                    <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&q=80" 
                         class="rounded-[40px] shadow-2xl relative z-10 w-full h-[600px] object-cover grayscale-[20%] group-hover:grayscale-0 transition-all duration-700">
                </div>
            </div>
        </div>
    </section>

    <section class="py-32 bg-white/50 backdrop-blur-sm">
        <div class="max-w-[1200px] mx-auto px-10">
            <div class="flex flex-col lg:flex-row gap-20 items-center">
                <div class="flex gap-4">
                    <div class="w-40 h-56 bg-[#4A5D4A] rounded-[30px] flex items-end p-6 shadow-xl transform -rotate-3 group hover:rotate-0 transition-all">
                        <p class="text-[10px] text-white/50 font-bold uppercase tracking-widest leading-tight">Matcha Green<br><span class="text-white">Authority & Calm</span></p>
                    </div>
                    <div class="w-40 h-56 bg-[#D98A9F] rounded-[30px] flex items-end p-6 shadow-xl transform rotate-6 mt-12 group hover:rotate-0 transition-all">
                        <p class="text-[10px] text-white/50 font-bold uppercase tracking-widest leading-tight">Strawberry Blush<br><span class="text-white">Vibrant Energy</span></p>
                    </div>
                </div>
                <div class="flex-1">
                    <h2 class="font-serif text-[42px] text-[#4A5D4A] font-bold mb-6">The "Matcha Strawberry" <br>Palate Philosophy</h2>
                    <p class="text-[#4A5D4A]/60 leading-relaxed mb-8">
                        Our visual identity isn't just a design choice—it's a psychological commitment. **Matcha Green** represents the grounded focus and botanical roots of our brand, bringing the calm of nature to the intensity of the court.
                        <br><br>
                        Contrastingly, **Strawberry Blush** injects the high-energy pulse required for the sport. It's the "juice" of performance, the sweetness of victory, and the vibrancy of the community that gathers here.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-32 px-10 max-w-[1200px] mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-center">
            <div class="bg-[#FAF9F6] p-16 rounded-[50px] border border-white shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div class="text-3xl mb-6 opacity-40 group-hover:scale-110 transition-transform">🍃</div>
                <h3 class="font-serif text-3xl font-bold text-[#4A5D4A] mb-4 italic">The Vision</h3>
                <p class="text-sm text-[#4A5D4A]/60 leading-relaxed">
                    To redefine the sporting landscape by blending high-end editorial aesthetics with competitive athleticism, creating a "Digital Clubhouse" where players belong, not just play.
                </p>
            </div>
            <div class="bg-[#FAF9F6] p-16 rounded-[50px] border border-white shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div class="text-3xl mb-6 opacity-40 group-hover:scale-110 transition-transform">⚡</div>
                <h3 class="font-serif text-3xl font-bold text-[#4A5D4A] mb-4 italic">The Mission</h3>
                <p class="text-sm text-[#4A5D4A]/60 leading-relaxed">
                    To provide a premium, seamless booking experience that honors the player's journey—from the first club to the final match point—wrapped in an organic, revitalizing atmosphere.
                </p>
            </div>
        </div>
    </section>

    <section class="py-32 bg-[#4A5D4A] rounded-[80px] mx-6 relative overflow-hidden">
        <div class="max-w-[1200px] mx-auto px-10 relative z-10 text-center">
            <span class="text-[10px] font-bold text-[#C5E1A5] uppercase tracking-[0.4em] mb-4 block">The Curator</span>
            <h2 class="font-serif text-[56px] text-white font-bold tracking-tighter mb-16">The mind behind the Matcha Padel.</h2>
            
            <div class="max-w-sm mx-auto group">
                <div class="relative mb-8">
                    <div class="absolute -inset-2 bg-[#C5E1A5]/20 rounded-full blur-2xl group-hover:opacity-100 opacity-0 transition-opacity"></div>
                    <div class="w-64 h-64 mx-auto rounded-full overflow-hidden border-4 border-white shadow-2xl relative z-10 transform group-hover:scale-105 transition-transform duration-700">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
                    </div>
                </div>
                <h4 class="text-2xl font-bold text-white tracking-tighter">{{ Auth::user()->name ?? 'Adelia Syavira' }}</h4>
                <p class="text-[10px] text-[#C5E1A5] font-bold uppercase tracking-[0.2em] mt-1">Founder & Creative Director</p>
            </div>
        </div>
        
        <div class="absolute -top-20 -left-20 w-80 h-80 bg-white/5 rounded-full"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-[#C5E1A5]/10 rounded-full"></div>
    </section>

    <section class="py-44 px-10 text-center relative">
        <div class="max-w-[800px] mx-auto">
            <h2 class="font-serif text-[72px] lg:text-[90px] text-[#4A5D4A] font-bold tracking-tighter leading-none mb-10">
                Step into the <br><span class="italic text-[#D98A9F]">Clubhouse.</span>
            </h2>
            <p class="text-[#4A5D4A]/50 text-sm mb-12 font-medium tracking-wide">
                Experience a new standard of sport where nature and performance play side by side.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="{{ route('courts.index') }}" class="bg-[#4A5D4A] text-white px-12 py-6 rounded-full font-bold uppercase tracking-[0.2em] text-[10px] shadow-2xl hover:bg-[#3D4D3D] hover:-translate-y-2 transition-all">
                    Explore the Catalog
                </a>
                <a href="#" class="bg-white text-[#4A5D4A] px-12 py-6 rounded-full font-bold uppercase tracking-[0.2em] text-[10px] border border-[#4A5D4A]/10 hover:bg-[#FAF9F6] transition-all">
                    Contact Us
                </a>
            </div>
        </div>
    </section>

    <footer class="py-10 px-10 border-t border-[#4A5D4A]/5 flex justify-between items-center text-[9px] font-bold uppercase tracking-widest text-[#4A5D4A]/30">
        <p>© 2026 The Padeline Athlete. All rights reserved.</p>
        <div class="flex gap-8">
            <a href="#">Privacy</a>
            <a href="#">Terms</a>
            <a href="#">Instagram</a>
        </div>
    </footer>
</div>
@endsection