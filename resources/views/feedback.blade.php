@extends('layouts.app')

@section('title', 'Voices of Padeline - Feedback')

@section('content')
<div x-data="{ openModal: false }" class="bg-[#F4F1E8] min-h-screen font-sans text-[#2D3F2D] pb-20 overflow-x-hidden">
    
    <section class="pt-44 pb-16 px-10 text-center">
        <span class="text-[10px] font-bold uppercase tracking-[0.4em] text-[#D98A9F] mb-6 block">Community Voices</span>
        <h1 class="font-serif text-[60px] lg:text-[85px] leading-[0.9] text-[#4A5D4A] font-bold tracking-tighter mb-8">
            Apa Kata <span class="italic text-[#A67B5B]">Mereka.</span>
        </h1>
        <p class="max-w-[600px] mx-auto text-sm leading-relaxed text-[#4A5D4A]/60 font-medium tracking-wide">
            Kisah nyata dari para atlet yang telah merasakan harmoni antara estetika dan performa di Padeline Clubhouse.
        </p>
    </section>

    <section class="py-10 px-6 max-w-[1300px] mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="bg-white/70 backdrop-blur-md p-10 rounded-[45px] border border-white shadow-sm hover:shadow-2xl hover:-translate-y-3 transition-all duration-500 group">
                <div class="flex items-center gap-1 mb-8 text-[#D98A9F]">
                    @for($i=0; $i<5; $i++) <span class="text-xs">★</span> @endfor
                </div>
                <p class="font-serif text-xl italic text-[#4A5D4A] leading-relaxed mb-10 group-hover:text-[#2D3F2D] transition-colors">
                    "Padeline benar-benar mendefinisikan ulang olahraga padel. Atmosfer botanikalnya membuat setiap sesi latihan terasa seperti healing."
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-[#4A5D4A] flex items-center justify-center text-white font-serif italic text-lg shadow-inner">S</div>
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-widest text-[#4A5D4A]">Sarah Jasmine</h4>
                        <p class="text-[9px] font-bold text-[#A67B5B] uppercase tracking-widest mt-0.5">Professional Player</p>
                    </div>
                </div>
            </div>

            <div class="bg-[#D98A9F]/10 backdrop-blur-md p-10 rounded-[45px] border border-[#D98A9F]/20 shadow-sm hover:shadow-2xl hover:-translate-y-3 transition-all duration-500 group">
                <div class="flex items-center gap-1 mb-8 text-[#4A5D4A]">
                    @for($i=0; $i<5; $i++) <span class="text-xs">★</span> @endfor
                </div>
                <p class="font-serif text-xl italic text-[#4A5D4A] leading-relaxed mb-10">
                    "Booking sistemnya sangat smooth! Gak nyangka UI yang secantik ini juga fungsional banget buat atlet seperti saya."
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-[#D98A9F] flex items-center justify-center text-white font-serif italic text-lg shadow-inner">D</div>
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-widest text-[#4A5D4A]">Dimas Pratama</h4>
                        <p class="text-[9px] font-bold text-[#A67B5B] uppercase tracking-widest mt-0.5">Lifestyle Enthusiast</p>
                    </div>
                </div>
            </div>

            <div class="bg-[#4A5D4A] p-10 rounded-[45px] shadow-2xl hover:-translate-y-3 transition-all duration-500 group">
                <div class="flex items-center gap-1 mb-8 text-[#C5E1A5]">
                    @for($i=0; $i<5; $i++) <span class="text-xs">★</span> @endfor
                </div>
                <p class="font-serif text-xl italic text-white leading-relaxed mb-10">
                    "Visual yang memanjakan mata dan lapangan yang berkualitas. Padeline adalah standar baru clubhouse di Indonesia."
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-[#C5E1A5] flex items-center justify-center text-[#4A5D4A] font-serif italic text-lg">M</div>
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-widest text-white">Maya Alicia</h4>
                        <p class="text-[9px] font-bold text-[#C5E1A5] uppercase tracking-widest mt-0.5">Creative Director</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="py-20 px-10">
        <div class="max-w-[1000px] mx-auto bg-[#4A5D4A] rounded-[60px] p-16 flex flex-col lg:flex-row items-center gap-16 shadow-2xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-20 -mt-20 group-hover:scale-110 transition-transform duration-700"></div>
            
            <div class="lg:w-1/2 text-left relative z-10">
                <span class="text-[9px] font-bold text-[#C5E1A5] uppercase tracking-[0.3em] mb-4 block">Bagikan Pengalaman Anda</span>
                <h2 class="font-serif text-[42px] leading-tight text-white font-bold mb-6 italic">Inspirasi Kami <br>Adalah Anda.</h2>
                <p class="text-sm text-white/50 font-light leading-relaxed mb-10">
                    Setiap ulasan membantu kami menumbuhkan ekosistem Padeline yang lebih baik. Ulasan Anda akan tersimpan di sistem kami.
                </p>
                <button @click="openModal = true" class="bg-[#C5E1A5] text-[#4A5D4A] px-10 py-5 rounded-full font-bold uppercase tracking-[0.2em] text-[10px] shadow-xl hover:bg-white hover:-translate-y-1 transition-all active:scale-95">
                    Tulis Feedback Sekarang
                </button>
            </div>

            <div class="lg:w-1/2 relative z-10">
                <div class="relative group">
                    <img src="https://images.unsplash.com/photo-1554068865-24cecd4e34b8?q=80&w=2070&auto=format&fit=crop" 
                         class="rounded-[40px] shadow-2xl grayscale group-hover:grayscale-0 transition-all duration-1000 transform rotate-3 group-hover:rotate-0">
                    <div class="absolute -bottom-6 -left-6 bg-white text-[#4A5D4A] p-6 rounded-[25px] shadow-2xl">
                        <p class="text-[10px] font-black uppercase tracking-widest">Store Your Story</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div x-show="openModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="fixed inset-0 z-[60] bg-[#4A5D4A]/60 backdrop-blur-md flex items-center justify-center px-6"
         style="display: none;">
        
        <div @click.away="openModal = false" class="bg-[#F4F1E8] w-full max-w-[500px] rounded-[50px] p-12 shadow-2xl border border-white relative text-center">
            <button @click="openModal = false" class="absolute top-8 right-8 text-[#4A5D4A]/40 hover:text-[#4A5D4A] text-2xl transition-colors">&times;</button>
            
            <h3 class="font-serif text-3xl font-bold text-[#4A5D4A] mb-8 italic">Berikan Ulasan.</h3>

            <form action="{{ route('feedback.store') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div class="bg-white/40 p-4 rounded-2xl border border-white">
                        <select name="rating" class="w-full bg-transparent text-xs font-bold text-[#4A5D4A] focus:outline-none uppercase tracking-widest">
                            <option value="5">★★★★★ (Excellent)</option>
                            <option value="4">★★★★☆ (Very Good)</option>
                            <option value="3">★★★☆☆ (Good)</option>
                        </select>
                    </div>
                    
                    <textarea name="comment" rows="4" placeholder="Apa yang Anda rasakan di Clubhouse hari ini?" 
                              class="w-full bg-white/50 border border-white rounded-[30px] px-6 py-6 text-xs font-medium text-[#4A5D4A] focus:outline-none focus:ring-4 ring-[#D98A9F]/5 transition-all" 
                              required></textarea>
                    
                    <button type="submit" class="w-full bg-[#4A5D4A] text-white py-5 rounded-full font-bold uppercase tracking-[0.2em] text-[10px] shadow-xl hover:bg-[#3D4D3D] transition-all transform active:scale-95">
                        Kirim ke Database
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if(session('showSuccessModal'))
    <div x-data="{ showThanks: true }" 
         x-show="showThanks" 
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         class="fixed inset-0 z-[100] flex items-center justify-center px-6 overflow-hidden">
        
        <div class="absolute inset-0 bg-[#4A5D4A]/80 backdrop-blur-xl"></div>

       <div class="relative bg-[#F4F1E8] w-full max-w-[450px] rounded-[60px] p-12 shadow-2xl border border-white/50 text-center overflow-hidden">
    <div class="relative z-10">
        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-8 shadow-xl border-4 border-[#C5E1A5]">
            <span class="text-3xl">🌿</span>
        </div>

        <span class="text-[9px] font-bold uppercase tracking-[0.4em] text-[#D98A9F] mb-4 block">Feedback Received</span>
        <h2 class="font-serif text-[35px] lg:text-[42px] leading-none text-[#4A5D4A] font-bold tracking-tighter mb-6 italic">
            Terima Kasih, <br><span class="text-[#A67B5B]">{{ Auth::user()->name }}!</span>
        </h2>
        
        <p class="text-[12px] leading-relaxed text-[#4A5D4A]/60 font-medium mb-10 px-4">
            Ulasan Anda telah kami terima dan akan menjadi bagian dari pertumbuhan Clubhouse.
        </p>

        <div class="space-y-4">
            <a href="{{ route('home') }}" class="group flex items-center justify-center gap-3 bg-[#4A5D4A] text-white py-5 rounded-full font-bold uppercase tracking-[0.2em] text-[9px] shadow-2xl hover:bg-[#3D4D3D] transition-all transform hover:-translate-y-1 active:scale-95">
                Back to Clubhouse
                <span class="group-hover:translate-x-2 transition-transform duration-500 text-lg">→</span>
            </a>
            
            <button @click="showThanks = false" class="text-[8px] font-bold text-[#4A5D4A]/40 uppercase tracking-widest hover:text-[#4A5D4A] transition-colors">
                Close
            </button>
        </div>
    </div>
@endif

</div>
@endsection {{-- TUTUP SECTION DENGAN BENAR --}}