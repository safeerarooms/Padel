@extends('layouts.app')

@section('title', 'Booking Emerald Court - Padeline')

@section('content')
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<div class="max-w-[1100px] mx-auto px-6 pt-36 pb-20" x-data="bookingSystem()">
    
    <div class="flex flex-col md:flex-row justify-between items-end gap-10 mb-16">
        <div class="max-w-[550px]">
            <span class="inline-block bg-pink-accent/10 text-pink-accent text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest mb-6 border border-pink-accent/20">
                Athlete Reservation
            </span>
            <h1 class="font-serif text-[64px] leading-[0.9] text-sage mb-6 tracking-tighter">
                Select Your <span class="text-pink-accent italic">Sporty</span> <br> Moment.
            </h1>
            <p class="text-sage-mid text-sm leading-relaxed italic">
                Khusus untuk para atlet Padeline: Pesan slot Anda sekarang dan dominasi lapangan dengan performa terbaik di lingkungan botani kami yang ikonik.
            </p>
        </div>

        <div class="flex items-center gap-6 bg-white/40 p-4 rounded-[32px] border border-white/60 shadow-sm backdrop-blur-sm">
            <div class="w-24 h-24 rounded-[20px] overflow-hidden shadow-md">
                <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
            </div>
            <div class="pr-4">
                <p class="text-[10px] font-bold text-pink-accent uppercase tracking-widest mb-1">Current Selection</p>
                <h2 class="font-serif text-2xl font-bold text-sage">Emerald Court</h2>
                <p class="text-[10px] text-sage-mid opacity-70">Premium Indoor • Panoramic View</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        
        <div class="lg:col-span-8 space-y-12">
            
            <div class="bg-warm-white/50 border border-white p-8 rounded-[40px] shadow-3d">
                <div class="flex justify-between items-center mb-8">
                    <div class="flex gap-4 items-center">
                        <select x-model="month" @change="generateCalendar()" class="bg-transparent font-serif text-2xl font-bold text-sage outline-none cursor-pointer hover:text-pink-accent transition-colors">
                            <template x-for="(m, index) in monthNames">
                                <option :value="index" x-text="m"></option>
                            </template>
                        </select>
                        <select x-model="year" @change="generateCalendar()" class="bg-transparent font-serif text-2xl font-bold text-sage outline-none cursor-pointer hover:text-pink-accent transition-colors">
                            <template x-for="y in years">
                                <option :value="y" x-text="y"></option>
                            </template>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button @click="prevMonth()" class="w-10 h-10 rounded-full border border-sage/10 flex items-center justify-center text-sage hover:bg-sage hover:text-white transition-all shadow-sm"> < </button>
                        <button @click="nextMonth()" class="w-10 h-10 rounded-full border border-sage/10 flex items-center justify-center text-sage hover:bg-sage hover:text-white transition-all shadow-sm"> > </button>
                    </div>
                </div>

                <div class="grid grid-cols-7 gap-2 text-center text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-6">
                    <div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div><div>Sun</div>
                </div>

                <div class="grid grid-cols-7 gap-3">
                    <template x-for="blank in blanks">
                        <div class="aspect-square"></div>
                    </template>
                    <template x-for="d in days" :key="d">
                        <button type="button" @click="selectedDay = d"
                            :class="selectedDay === d ? 'bg-sage text-white shadow-lg scale-105' : 'bg-[#F2E6D9]/50 text-sage hover:bg-[#F2E6D9]'"
                            class="aspect-square rounded-2xl flex flex-col items-center justify-center transition-all p-2 group relative">
                            <span class="text-lg font-serif" x-text="d"></span>
                            <span class="text-[7px] uppercase opacity-60">IDR 250k</span>
                            <div x-show="selectedDay === d" class="absolute top-1 right-1 w-1.5 h-1.5 bg-pink-accent rounded-full border border-white"></div>
                        </button>
                    </template>
                </div>
            </div>

            <div>
                <h3 class="font-serif text-xl font-bold text-sage mb-6 italic">Available Time Slots</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <template x-for="slot in timeSlots" :key="slot.time">
                        <button type="button" @click="selectedTime = slot.time"
                            :class="selectedTime === slot.time ? 'bg-sage text-white shadow-lg scale-105' : 'bg-warm-white text-sage hover:bg-sage/5'"
                            class="p-5 rounded-[24px] text-left transition-all border border-white/50">
                            <p class="text-lg font-bold" x-text="slot.time"></p>
                            <p class="text-[9px] uppercase tracking-widest font-bold opacity-60" x-text="slot.label"></p>
                        </button>
                    </template>
                </div>
            </div>

            <div>
                <h3 class="font-serif text-xl font-bold text-sage mb-6 italic">Select Payment Method</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div @click="paymentMethod = 'QRIS'" :class="paymentMethod === 'QRIS' ? 'border-sage bg-warm-white shadow-md' : 'border-transparent bg-warm-white/40'" 
                         class="p-5 rounded-[30px] border-2 cursor-pointer transition-all flex items-center gap-4 group">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-xl shadow-sm">📱</div>
                        <div class="flex-1">
                            <p class="text-xs font-bold text-sage">QRIS / E-Wallet</p>
                            <p class="text-[9px] text-gray-400">Gopay, OVO, Dana</p>
                        </div>
                        <div :class="paymentMethod === 'QRIS' ? 'bg-sage' : 'bg-gray-200'" class="w-4 h-4 rounded-full border-4 border-white shadow-sm transition-colors"></div>
                    </div>

                    <div @click="paymentMethod = 'Bank Transfer'" :class="paymentMethod === 'Bank Transfer' ? 'border-sage bg-warm-white shadow-md' : 'border-transparent bg-warm-white/40'" 
                         class="p-5 rounded-[30px] border-2 cursor-pointer transition-all flex items-center gap-4 group">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-xl shadow-sm">🏦</div>
                        <div class="flex-1">
                            <p class="text-xs font-bold text-sage">Bank Transfer</p>
                            <p class="text-[9px] text-gray-400">BCA, Mandiri, BNI</p>
                        </div>
                        <div :class="paymentMethod === 'Bank Transfer' ? 'bg-sage' : 'bg-gray-200'" class="w-4 h-4 rounded-full border-4 border-white shadow-sm transition-colors"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 lg:sticky lg:top-36">
            <div class="bg-[#EAE1D3]/50 p-8 rounded-[45px] shadow-3d border border-white">
                <h3 class="font-serif text-2xl font-bold text-sage mb-8 tracking-tight">Order Summary</h3>
                
                <div class="space-y-6 mb-10">
                    <div class="flex justify-between items-center border-b border-sage/5 pb-4">
                        <p class="text-[10px] font-bold text-sage-mid uppercase tracking-widest">Session Date</p>
                        <p class="text-xs font-bold text-sage" x-text="formattedDate"></p>
                    </div>
                    <div class="flex justify-between items-center border-b border-sage/5 pb-4">
                        <p class="text-[10px] font-bold text-sage-mid uppercase tracking-widest">Time Slot</p>
                        <p class="text-xs font-bold text-sage" x-text="selectedTime"></p>
                    </div>
                    <div class="flex justify-between items-center border-b border-sage/5 pb-4">
                        <p class="text-[10px] font-bold text-sage-mid uppercase tracking-widest">Payment</p>
                        <p class="text-xs font-bold text-sage" x-text="paymentMethod"></p>
                    </div>
                </div>

                <div class="mb-10">
                    <p class="text-[9px] font-black text-pink-accent uppercase tracking-[0.2em] mb-1">Total Investment</p>
                    <p class="text-[36px] font-black text-sage leading-none">IDR 250,000</p>
                </div>

                <form action="{{ route('bookings.store') }}" method="POST">
    @csrf
    <input type="hidden" name="court_name" value="Emerald Court">
    <input type="hidden" name="court_image" value="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?q=80">
    
    <input type="hidden" name="booking_date" :value="formattedDate">
    <input type="hidden" name="time_slot" :value="selectedTime">
    <input type="hidden" name="payment_method" :value="paymentMethod">

    <button type="submit" class="w-full bg-sage text-white py-5 rounded-[20px] font-bold uppercase tracking-[0.2em] text-xs hover:bg-sage-mid transition-all shadow-xl active:scale-95 transform">
        Confirm & Pay Now
    </button>
</form>
                
                <p class="text-[8px] text-center text-gray-400 mt-6 leading-relaxed italic">
                    By confirming, you agree to our terms of elite athlete membership.
                </p>
            </div>

            <div class="mt-6 flex justify-center gap-4 opacity-30 grayscale">
                <div class="bg-white p-2 rounded-lg shadow-sm">💳</div>
                <div class="bg-white p-2 rounded-lg shadow-sm">🔒</div>
                <div class="bg-white p-2 rounded-lg shadow-sm">✅</div>
            </div>
        </div>

    </div>
</div>

<script>
    function bookingSystem() {
        return {
            month: new Date().getMonth(),
            year: new Date().getFullYear(),
            days: [],
            blanks: [],
            selectedDay: new Date().getDate(),
            selectedTime: '10:00 - 11:30',
            paymentMethod: 'QRIS',
            
            monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            years: [2024, 2025, 2026],
            
            timeSlots: [
                { time: '07:00 - 08:30', label: 'Morning Session' },
                { time: '08:30 - 10:00', label: 'Morning Session' },
                { time: '10:00 - 11:30', label: 'Peak Hour' },
                { time: '13:00 - 14:30', label: 'Afternoon' },
                { time: '16:00 - 17:30', label: 'Evening Session' },
                { time: '19:00 - 20:30', label: 'Night Session' },
            ],

            init() { this.generateCalendar(); },

            generateCalendar() {
                let firstDay = new Date(this.year, this.month, 1).getDay();
                let blankCount = (firstDay === 0) ? 6 : firstDay - 1;
                this.blanks = Array.from({ length: blankCount }, (_, i) => i);
                let daysInMonth = new Date(this.year, this.month + 1, 0).getDate();
                this.days = Array.from({ length: daysInMonth }, (_, i) => i + 1);
            },

            selectDate(d) { this.selectedDay = d; },

            prevMonth() {
                if (this.month === 0) { this.month = 11; this.year--; } else { this.month--; }
                this.generateCalendar();
            },

            nextMonth() {
                if (this.month === 11) { this.month = 0; this.year++; } else { this.month++; }
                this.generateCalendar();
            },

            get formattedDate() {
                return `${this.monthNames[this.month]} ${this.selectedDay}, ${this.year}`;
            }
        }
    }
</script>
@endsection