@extends('layouts.app')

@section('title', 'Dashboard Atlet - Padeline')

@section('content')
<div class="bg-[#F4F1E8] min-h-screen pb-20 font-sans text-[#2D3F2D]">
    
    <div class="fixed top-6 left-0 right-0 z-50 px-6">
        <nav class="max-w-[1200px] mx-auto bg-white/90 backdrop-blur-md rounded-full px-10 py-4 shadow-sm border border-white/50 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <h1 class="font-serif text-2xl font-bold text-[#4A5D4A] italic tracking-tighter">Padeline</h1>
                <span class="bg-[#4A5D4A] text-white text-[7px] font-bold px-2 py-0.5 rounded-full uppercase tracking-widest">Pro Athlete</span>
            </div>
            
            <div class="hidden md:flex gap-8 text-[11px] font-bold uppercase tracking-widest text-[#4A5D4A]/60">
                <a href="/" class="hover:text-[#4A5D4A] transition-colors">Home</a>
                <a href="/katalog" class="hover:text-[#4A5D4A] transition-colors">Katalog</a>
                <a href="{{ route('dashboard') }}" class="text-[#4A5D4A] border-b-2 border-[#4A5D4A]/20">My Bookings</a>
                <a href="#" class="hover:text-[#4A5D4A] transition-colors">About Us</a>
            </div>

            <div class="flex items-center gap-6 text-[10px] font-bold text-[#4A5D4A]">
                <span>Halo, {{ Auth::user()->name }} 👋</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-[#4A5D4A] text-white px-8 py-2.5 rounded-full text-[11px] font-bold uppercase tracking-widest hover:bg-[#3D4D3D] transition-all shadow-md active:scale-95">
                        Logout
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <div class="max-w-[1200px] mx-auto px-6 pt-36">
        
        @if(session('success'))
        <div class="mb-8 bg-[#E7F0E4] border border-white text-[#4A5941] px-6 py-4 rounded-[25px] text-[10px] font-bold uppercase tracking-widest shadow-sm">
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-[#4A5D4A] rounded-[45px] p-12 relative overflow-hidden mb-10 shadow-2xl border border-white/10">
            <div class="relative z-10">
                <p class="text-white/50 text-[10px] font-bold uppercase tracking-[0.4em] mb-4">Dashboard Atlet</p>
                <h2 class="font-serif text-[52px] text-white leading-none mb-4 tracking-tighter">
                    Selamat Datang, <span class="text-[#C5E1A5] italic">{{ Auth::user()->name }}!</span>
                </h2>
                <p class="text-white/60 text-sm font-light tracking-wide">Pantau status pembayaran dan sesi latihanmu secara real-time.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <div class="lg:col-span-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-[45px] p-10 shadow-sm border border-white h-full">
                    <div class="flex justify-between items-center mb-10">
                        <h3 class="font-serif text-2xl font-bold text-[#4A5D4A] italic">Sesi Terakhir</h3>
                        <a href="/katalog" class="text-[10px] font-bold text-[#A67B5B] uppercase tracking-widest">Pesan Lapangan —></a>
                    </div>

                    <div class="space-y-4">
                        @forelse($bookings as $booking)
                        <div class="flex items-center justify-between p-5 bg-white/40 rounded-[30px] border border-white hover:shadow-md transition-all group">
                            <div class="flex items-center gap-5">
                                <div class="w-14 h-14 rounded-2xl overflow-hidden shadow-inner bg-[#F4F1E8]">
                                    <img src="{{ $booking->court_image }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h4 class="font-bold text-[#4A5D4A] text-lg leading-tight">{{ $booking->court_name }}</h4>
                                    <p class="text-[10px] text-[#4A5D4A]/50 font-medium uppercase tracking-widest mt-1">
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }} • {{ $booking->time_slot }}
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-6">
                                <span class="text-[9px] font-bold uppercase tracking-widest px-4 py-1.5 rounded-full 
                                    @if($booking->status == 'Finished') bg-green-100 text-green-600 
                                    @elseif($booking->status == 'Canceled') bg-red-100 text-red-500 
                                    @else bg-orange-100 text-orange-500 @endif">
                                    {{ $booking->status }}
                                </span>
                                
                                @if($booking->status == 'Finished')
                                    <a href="{{ route('bookings.invoice', $booking->transaction_id) }}" class="bg-white text-[#4A5D4A] px-5 py-2 rounded-xl text-[9px] font-bold uppercase tracking-widest border border-[#4A5D4A]/10 hover:bg-[#4A5D4A] hover:text-white transition-all shadow-sm">
                                        Cetak Nota
                                    </a>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-20 opacity-40">
                            <p class="text-4xl mb-4">🎾</p>
                            <p class="font-serif italic text-[#4A5D4A] text-lg">Belum ada riwayat pemesanan di database.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="bg-white/80 backdrop-blur-sm rounded-[45px] p-10 shadow-sm border border-white text-center">
                    <div class="relative inline-block mb-6">
                        <div class="w-28 h-28 bg-[#4A5D4A] rounded-full flex items-center justify-center text-4xl text-white font-serif shadow-2xl border-4 border-white">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                    <h4 class="text-3xl font-bold text-[#4A5D4A] leading-none mb-2 tracking-tighter">{{ Auth::user()->name }}</h4>
                    <p class="text-xs text-[#4A5D4A]/50 mb-10">{{ Auth::user()->email }}</p>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-[#FAF9F6]/80 p-5 rounded-[25px] border border-white">
                            <h5 class="text-xl font-bold text-[#4A5D4A] mb-1">A+</h5>
                            <p class="text-[8px] font-bold text-[#4A5D4A]/40 uppercase tracking-widest">Level</p>
                        </div>
                        <div class="bg-[#FAF9F6]/80 p-5 rounded-[25px] border border-white">
                            <h5 class="text-xl font-bold text-[#4A5D4A] mb-1">{{ $bookings->count() }}</h5>
                            <p class="text-[8px] font-bold text-[#4A5D4A]/40 uppercase tracking-widest">Bookings</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection