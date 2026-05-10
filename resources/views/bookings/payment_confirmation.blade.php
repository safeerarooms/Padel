@extends('layouts.app')

@section('content')
<div class="bg-[#F4F1E8] min-h-screen pt-32 pb-20 px-6 font-sans">
    <div class="max-w-[750px] mx-auto">
        
        <div class="flex justify-center items-center gap-4 mb-10 opacity-40">
            <div class="flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-[#4A5D4A] text-white text-[10px] flex items-center justify-center font-bold">1</span>
                <span class="text-[10px] font-bold uppercase tracking-widest">Schedule</span>
            </div>
            <div class="w-10 h-[1px] bg-[#4A5D4A]"></div>
            <div class="flex items-center gap-2 opacity-100">
                <span class="w-6 h-6 rounded-full bg-[#4A5D4A] text-white text-[10px] flex items-center justify-center font-bold shadow-lg">2</span>
                <span class="text-[10px] font-bold uppercase tracking-widest text-[#4A5D4A]">Payment</span>
            </div>
            <div class="w-10 h-[1px] bg-[#4A5D4A]"></div>
            <div class="flex items-center gap-2">
                <span class="w-6 h-6 rounded-full border border-[#4A5D4A] text-[#4A5D4A] text-[10px] flex items-center justify-center font-bold">3</span>
                <span class="text-[10px] font-bold uppercase tracking-widest">Receipt</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white/80 backdrop-blur-md rounded-[35px] p-8 shadow-sm border border-white">
                    <h3 class="font-serif text-xl font-bold text-[#4A5D4A] italic mb-6">Order Detail</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-[#F4F1E8]">
                                <img src="{{ $booking->court_image }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-[#4A5D4A]">{{ $booking->court_name }}</h4>
                                <p class="text-[10px] text-[#4A5D4A]/50 uppercase tracking-widest">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</p>
                            </div>
                        </div>

                        <div class="space-y-3 pt-4 border-t border-[#4A5D4A]/5">
                            <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest text-[#4A5D4A]/40">
                                <span>Time Slot</span>
                                <span class="text-[#4A5D4A]">{{ $booking->time_slot }}</span>
                            </div>
                            <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest text-[#4A5D4A]/40">
                                <span>Rental Price</span>
                                <span class="text-[#4A5D4A]">Rp {{ number_format($booking->total_price - 5000 - 15000, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest text-[#4A5D4A]/40">
                                <span>Service Fee</span>
                                <span class="text-[#4A5D4A]">Rp 5.000</span>
                            </div>
                            <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest text-[#A67B5B]">
                                <span>Tax (11%)</span>
                                <span class="text-[#A67B5B]">Rp 15.000</span>
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-t border-[#4A5D4A]/10 flex justify-between items-center">
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-[#4A5D4A]">Total Pay</span>
                            <span class="text-xl font-black text-[#4A5D4A]">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="bg-white/80 backdrop-blur-md rounded-[45px] p-10 shadow-sm border border-white">
                    <h2 class="font-serif text-3xl font-bold text-[#4A5D4A] italic mb-8 tracking-tighter">Payment Instruction</h2>

                    <div class="bg-[#FAF9F6] rounded-[30px] p-6 border border-[#E8E6D9] mb-8 text-center">
                        <p class="text-[9px] font-bold text-[#A67B5B] uppercase tracking-widest mb-2">Transfer Via {{ $booking->payment_method }}</p>
                        <h3 class="text-2xl font-black text-[#4A5D4A] tracking-tighter">0029 3881 229</h3>
                        <p class="text-[10px] text-[#4A5D4A]/50 font-medium uppercase mt-1">PT PADELINE ATHLETE INDONESIA</p>
                    </div>

                    <form action="{{ route('bookings.upload_proof', $booking->transaction_id) }}" method="POST" enctype="multipart/form-data" x-data="{ photoName: null, photoPreview: null }">
                        @csrf
                        <div class="space-y-6">
                            <label class="block">
                                <span class="text-[10px] font-bold text-[#4A5D4A]/40 uppercase tracking-widest mb-3 block ml-4">Upload Transfer Proof</span>
                                <div class="relative group">
                                    <input type="file" name="payment_proof" class="hidden" x-ref="photo" required
                                        @change="
                                            photoName = $refs.photo.files[0].name;
                                            const reader = new FileReader();
                                            reader.onload = (e) => { photoPreview = e.target.result; };
                                            reader.readAsDataURL($refs.photo.files[0]);
                                        ">
                                    
                                    <div @click="$refs.photo.click()" class="cursor-pointer border-2 border-dashed border-[#E8E6D9] rounded-[30px] p-8 flex flex-col items-center justify-center hover:border-[#4A5D4A]/30 transition-all bg-[#FAF9F6]/50">
                                        <template x-if="photoPreview">
                                            <img :src="photoPreview" class="w-32 h-32 object-cover rounded-2xl shadow-md mb-4">
                                        </template>
                                        
                                        <template x-if="!photoPreview">
                                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-xl shadow-sm mb-4">📸</div>
                                        </template>

                                        <p class="text-[10px] font-bold text-[#4A5D4A] uppercase tracking-widest" x-text="photoName ? photoName : 'Select Image'"></p>
                                    </div>
                                </div>
                            </label>

                            <button type="submit" class="w-full bg-[#4A5D4A] text-white py-5 rounded-full font-bold uppercase tracking-[0.2em] text-[10px] shadow-xl hover:bg-[#3D4D3D] transition-all active:scale-95 transform">
                                Konfirmasi & Selesai
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <p class="text-center mt-12 text-[10px] text-[#4A5D4A]/30 italic leading-relaxed max-w-[500px] mx-auto">
            Pastikan nominal transfer sesuai dengan total pembayaran. Pesanan Anda akan diverifikasi secara otomatis oleh sistem kami.
        </p>
    </div>
</div>
@endsection