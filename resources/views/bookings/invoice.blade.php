@extends('layouts.app')

@section('title', 'Invoice - Padeline')

@section('content')
<div class="bg-[#F4F1E8] min-h-screen pt-36 pb-20 px-6">
    <div class="max-w-[900px] mx-auto bg-white rounded-[40px] shadow-sm overflow-hidden border border-white">
        
        <div class="p-8 flex justify-between items-center border-b border-gray-50">
            <h1 class="font-serif text-2xl font-bold text-sage italic">Padeline</h1>
            <div class="flex gap-6 text-[10px] font-bold uppercase tracking-widest text-sage/60">
                <span>Home</span>
                <span>Katalog</span>
                <span>About Us</span>
            </div>
            <button class="bg-sage text-white px-6 py-2 rounded-full text-[10px] font-bold uppercase">Logout</button>
        </div>

        <div class="p-12">
            <div class="flex justify-between items-start mb-12">
                <div>
                    <h2 class="font-serif text-[48px] leading-none text-sage font-bold tracking-tighter">Booking Receipt</h2>
                    <p class="text-[10px] font-bold text-pink-accent uppercase tracking-[0.2em] mt-2">
                        Transaction ID: <span class="text-sage-mid">{{ $booking['transaction_id'] }}</span>
                    </p>
                </div>
                <div class="bg-[#E7F0E4] text-[#4A5941] px-6 py-2 rounded-full flex items-center gap-2 shadow-sm border border-white">
                    <span class="w-2 h-2 bg-[#4A5941] rounded-full"></span>
                    <span class="text-xs font-bold uppercase tracking-widest">Lunas</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-7 space-y-6">
                    <div class="relative h-[280px] rounded-[35px] overflow-hidden shadow-lg border-4 border-white">
                        <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                        <div class="absolute bottom-8 left-8 text-white">
                            <h3 class="font-serif text-[32px] font-bold leading-none">{{ $booking['court_name'] }}</h3>
                            <p class="text-[10px] opacity-80 uppercase tracking-widest mt-2">📍 {{ $booking['location'] }}</p>
                        </div>
                        <div class="absolute bottom-8 right-8 bg-white/20 backdrop-blur-md border border-white/30 px-4 py-2 rounded-2xl">
                            <p class="text-[8px] font-bold text-white uppercase tracking-widest text-center">Court Speed</p>
                            <p class="text-xs font-black text-[#C5E1A5] uppercase">Pro Fast</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-[#FAF9F6] p-6 rounded-[30px] border border-white shadow-sm">
                            <div class="flex items-center gap-3 mb-2 opacity-40">
                                <span class="text-lg">📅</span>
                                <span class="text-[9px] font-black uppercase tracking-widest text-sage">Date</span>
                            </div>
                            <p class="font-bold text-sage text-sm">{{ $booking['date'] }}</p>
                        </div>
                        <div class="bg-[#FAF9F6] p-6 rounded-[30px] border border-white shadow-sm">
                            <div class="flex items-center gap-3 mb-2 opacity-40">
                                <span class="text-lg">🕒</span>
                                <span class="text-[9px] font-black uppercase tracking-widest text-sage">Time Slot</span>
                            </div>
                            <p class="font-bold text-sage text-sm">{{ $booking['time_slot'] }}</p>
                        </div>
                    </div>

                    <div class="bg-[#FAF9F6] p-6 rounded-[30px] border border-white shadow-sm flex justify-between items-center">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-sm">💳</div>
                            <div>
                                <p class="text-[9px] font-black uppercase tracking-widest text-sage opacity-40 mb-1">Payment Method</p>
                                <p class="font-bold text-sage text-sm">{{ $booking['payment_method'] }}</p>
                            </div>
                        </div>
                        <span class="font-serif text-2xl font-black italic text-sage/10">BCA</span>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-[#EAE1D3]/40 p-10 rounded-[45px] border border-white sticky top-10">
                        <h4 class="font-serif text-2xl font-bold text-sage mb-8">Summary</h4>
                        
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between text-xs font-medium text-sage/70">
                                <span>Court Rental (2h)</span>
                                <span class="font-bold text-sage">Rp {{ number_format($booking['court_rental'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-xs font-medium text-sage/70">
                                <span>Equipment Pro Kit</span>
                                <span class="font-bold text-sage">Rp {{ number_format($booking['equipment_kit'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-xs font-medium text-sage/70">
                                <span>Service Fee</span>
                                <span class="font-bold text-sage">Rp {{ number_format($booking['service_fee'], 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-sage/10 mb-10">
                            <p class="text-[10px] font-black text-pink-accent uppercase tracking-widest mb-1">Total Paid</p>
                            <p class="text-[40px] font-black text-sage leading-none tracking-tighter">Rp {{ number_format($booking['total'], 0, ',', '.') }}</p>
                        </div>

                        <div class="space-y-4">
                            <button onclick="window.print()" class="w-full bg-sage text-white py-5 rounded-[22px] font-bold uppercase tracking-widest text-[10px] shadow-xl hover:bg-black transition-all flex items-center justify-center gap-2">
                                📥 Download PDF
                            </button>
                            <a href="/dashboard" class="w-full bg-white/50 text-sage py-5 rounded-[22px] font-bold uppercase tracking-widest text-[10px] text-center block border border-white hover:bg-white transition-all">
                                Back to Dashboard
                            </a>
                        </div>

                        <div class="mt-8 p-6 bg-white/40 rounded-[25px] border border-white/50">
                            <p class="text-[9px] text-center italic text-sage/60 leading-relaxed">
                                Please show this receipt to the receptionist upon arrival at the court. Enjoy your game!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#F9F7F2] p-10 mt-10 border-t border-white flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <p class="text-sage font-bold text-sm">The Padeline Athlete</p>
                <p class="text-[9px] text-sage/50 mt-1">© 2026 The Padeline Athlete. Elevate your game naturally.</p>
            </div>
            <div class="flex gap-6 text-[9px] font-bold uppercase tracking-widest text-sage/40">
                <span>Privacy Policy</span>
                <span>Terms of Service</span>
                <span>Instagram</span>
                <span>LinkedIn</span>
            </div>
        </div>
    </div>
</div>
@endsection