<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padeline — Premium Padel Club</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'sage': '#4a5941',
                        'sage-mid': '#6b7c5e',
                        'sage-light': '#8fa67f',
                        'beige-bg': '#F5F5DC',
                        'warm-white': '#fdfcf9',
                        'blush': '#f0d8d8',
                        'pink-accent': '#d4727a',
                    },
                    fontFamily: {
                        'serif': ['Cormorant Garamond', 'serif'],
                        'sans': ['DM Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #F5F5DC; scroll-behavior: smooth; }
        .shadow-3d { box-shadow: 0 15px 35px rgba(74, 89, 65, 0.12); }
        .glass { background: rgba(253, 252, 249, 0.6); backdrop-filter: blur(10px); }
        .card-inner { background-color: #fdfcf9; transition: all 0.4s ease; }
        .card-inner:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(74, 89, 65, 0.15); }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .animate-float { animation: float 4s ease-in-out infinite; }
    </style>
</head>
<body class="antialiased text-sage">

    <nav class="fixed top-0 left-0 right-0 z-50 px-6 py-4">
        <div class="max-w-[1100px] mx-auto glass rounded-2xl px-8 py-3 flex items-center justify-between border border-white/30 shadow-sm">
            <div class="font-serif italic font-bold text-2xl text-sage tracking-tight cursor-pointer">Padeline</div>
            <div class="hidden md:flex items-center gap-8">
                <a href="#" class="text-xs font-bold border-b-2 border-sage pb-1">Home</a>
                <a href="{{ route('courts.index') }}" class="text-xs font-medium text-sage-mid hover:text-sage transition-all">Katalog</a>
                <a href="#" class="text-xs font-medium text-sage-mid hover:text-sage transition-all">My Bookings</a>
                <a href="#" class="text-xs font-medium text-sage-mid hover:text-sage transition-all">About Us</a>
            </div>
            <div class="flex items-center gap-6">
                <a href="#" class="text-[10px] font-bold uppercase tracking-widest text-sage-mid hover:text-sage transition-colors">Feedback</a>
                <a href="#" class="bg-sage text-white px-6 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-sage-mid transition-all shadow-md">Logout</a>
            </div>
        </div>
    </nav>

    <section class="max-w-[1100px] mx-auto px-6 pt-36 pb-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block bg-pink-accent/10 text-pink-accent text-[10px] font-bold px-4 py-1.5 rounded-full uppercase tracking-widest mb-6 border border-pink-accent/20">
                    ✦ Premium Padel Club
                </span>
                <h1 class="font-serif text-[60px] md:text-[80px] leading-[0.9] text-sage mb-8 tracking-tighter">
                    Performance <br>
                    <span class="italic font-normal text-sage-light">your Skills</span> <br>
                    Here.
                </h1>
                <p class="text-sage-mid text-[14px] leading-relaxed mb-10 max-w-[400px]">
                    Nikmati pengalaman bermain Padel kelas dunia di tengah ekosistem botani yang menenangkan. Keseimbangan sempurna antara intensitas atletik dan ketenangan alam.
                </p>
                <div class="flex gap-4">
                    <button class="bg-sage text-warm-white px-8 py-4 rounded-2xl font-bold text-xs shadow-3d hover:scale-105 transition-all">Booking Sekarang →</button>
                    <button class="bg-blush text-pink-accent px-8 py-4 rounded-2xl font-bold text-xs hover:bg-white transition-all">Lihat Katalog</button>
                </div>
            </div>

            <div class="relative flex justify-end">
                <div class="relative aspect-[4/5] w-full max-w-[440px] rounded-[50px] overflow-hidden shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&q=80" class="w-full h-full object-cover grayscale-[10%] hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-black/10 flex flex-col items-center justify-center text-center p-10">
                        <h2 class="font-serif text-warm-white text-[64px] tracking-tighter drop-shadow-md">MONDAY</h2>
                        <h2 class="font-serif italic text-warm-white text-[64px] leading-[0.2] drop-shadow-md">Club</h2>
                    </div>
                </div>
                <div class="absolute bottom-8 -right-4 glass p-4 rounded-2xl shadow-xl animate-float max-w-[200px] border border-white">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-sage rounded-full flex items-center justify-center text-white text-[10px]">✔</div>
                        <div>
                            <p class="text-[10px] font-bold leading-tight uppercase text-sage">WPT Certified</p>
                            <p class="text-[8px] text-gray-500 mt-0.5 leading-tight">Standar internasional.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-[1100px] mx-auto px-6 py-20 text-center">
        <h2 class="font-serif text-4xl font-bold text-sage mb-3 tracking-tight">Kenapa Botanical Athlete?</h2>
        <p class="text-sage-mid text-[13px] mb-12">Keseimbangan gaya hidup sehat dengan estetika visual yang menyegarkan.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-6 gap-6 text-left">
            <div class="md:col-span-2 card-inner p-10 rounded-[40px] shadow-3d h-[260px] flex flex-col justify-between border border-white/50">
                <div class="text-3xl">🌿</div>
                <div>
                    <h3 class="font-serif text-2xl font-bold text-sage mb-2 leading-tight">Matcha Synthetic Turf</h3>
                    <p class="text-[11px] text-sage-mid leading-relaxed">Permukaan hijau matcha yang menenangkan mata dan ramah pada sendi.</p>
                </div>
            </div>
            <div class="md:col-span-2 rounded-[40px] overflow-hidden shadow-3d h-[260px]">
                <img src="https://images.unsplash.com/photo-1599422314077-f4dfdaa4cd09?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
            </div>
            <div class="md:col-span-2 bg-blush p-10 rounded-[40px] shadow-3d h-[260px] flex flex-col justify-between border border-white/30">
                <div class="text-3xl">☕</div>
                <div>
                    <h3 class="font-serif text-2xl font-bold text-pink-accent mb-2 leading-tight">Social & Juice Bar</h3>
                    <p class="text-[11px] text-sage-mid leading-relaxed">Strawberry Matcha Latte dingin setelah pertandingan yang intens.</p>
                </div>
            </div>
            <div class="md:col-span-2 bg-sage p-10 rounded-[40px] shadow-3d h-[260px] text-warm-white flex flex-col justify-between">
                <div class="text-4xl font-bold">24/7</div>
                <div>
                    <p class="text-[9px] uppercase tracking-widest opacity-60 mb-2 font-bold">Available Sessions</p>
                    <p class="text-[11px] opacity-80 leading-relaxed">Sistem booking online instan kapan saja. Main pagi atau malam.</p>
                </div>
            </div>
            <div class="md:col-span-4 card-inner p-8 rounded-[40px] shadow-3d flex items-center gap-8 h-[260px] border border-white/50 overflow-hidden">
                <div class="flex-1">
                    <span class="text-2xl mb-4 block">🚿</span>
                    <h3 class="font-serif text-2xl font-bold mb-3 text-sage">Fasilitas Mewah</h3>
                    <p class="text-[11px] text-sage-mid leading-relaxed">Locker room dengan aroma terapi botani dan perlengkapan premium.</p>
                </div>
                <div class="flex-1 h-full rounded-[25px] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-[1100px] mx-auto px-6 py-20">
        <div class="flex justify-between items-end mb-12 px-2">
            <div>
                <h2 class="font-serif text-4xl font-bold text-sage tracking-tight">Pilih Arena Anda</h2>
                <p class="text-sage-mid text-xs mt-1">Setiap lapangan memiliki karakter botani unik.</p>
            </div>
            <a href="#" class="group flex items-center gap-3 text-[10px] font-bold uppercase tracking-[0.2em] text-sage hover:text-sage-light transition-all duration-300 relative">
                <span>Lihat Semua Lapangan</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
                <span class="absolute -bottom-1 left-0 w-full h-[1px] bg-sage/20 group-hover:bg-sage transition-all"></span>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @php
                $courts = [
                    ['name' => 'Emerald Court', 'price' => '250', 'tag' => 'INDOOR', 'desc' => 'Rumput Pro Turf dengan kaca panoramic untuk performa maksimal.'],
                    ['name' => 'Silver Court', 'price' => '200', 'tag' => 'OUTDOOR', 'desc' => 'Arena outdoor dengan sirkulasi udara alami, optimal untuk latihan presisi.'],
                    ['name' => 'Diamond Court', 'price' => '350', 'tag' => 'PREMIUM', 'desc' => 'Teknologi peredam getaran terbaru dengan kualitas rumput dunia.'],
                ];
            @endphp

            @foreach($courts as $c)
            <div class="group card-inner rounded-[45px] p-4 border border-white/50">
                <div class="h-[200px] rounded-[32px] overflow-hidden mb-6 relative">
                    <img src="https://images.unsplash.com/photo-1592709823125-a191f07a2a5e?auto=format&fit=crop&q=80" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute top-4 right-4 bg-white/90 text-[8px] font-bold px-3 py-1 rounded-full text-sage tracking-widest shadow-sm">{{ $c['tag'] }}</div>
                </div>
                <div class="px-3 pb-4">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="font-serif text-2xl font-bold text-sage leading-tight">{{ $c['name'] }}</h3>
                        <div class="text-right">
                            <span class="font-bold text-sage text-lg">Rp{{ $c['price'] }}k</span>
                            <span class="text-[9px] text-gray-400 block italic leading-none">/jam</span>
                        </div>
                    </div>
                    <p class="text-[11px] text-sage-mid leading-relaxed mb-6 opacity-80">{{ $c['desc'] }}</p>
                    <button class="w-full py-4 bg-sage text-white rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-sage-mid transition-all shadow-md">
                        Booking Lapangan
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section class="max-w-[1100px] mx-auto px-6 py-20 grid md:grid-cols-2 gap-16 items-center">
        <div>
            <h2 class="font-serif text-[44px] leading-tight mb-12">Apa Kata <br><span class="italic font-normal text-pink-accent">The Athletes?</span></h2>
            <div class="space-y-6">
                <div class="bg-white/60 p-8 rounded-[32px] relative shadow-3d border border-white">
                    <span class="absolute -top-4 -left-2 text-[60px] text-pink-accent font-serif opacity-20 leading-none">“</span>
                    <p class="text-[13px] italic leading-relaxed text-gray-600 mb-6 relative z-10">
                        "Bermain di sini bukan hanya soal olahraga, tapi soal gaya hidup. Lapangannya sangat terawat dan kopinya benar-benar juara."
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-blush shadow-inner"></div>
                        <div><p class="text-xs font-bold">Farhan Pratama</p><p class="text-[9px] text-gray-400 uppercase tracking-widest mt-1">Padel Enthusiast</p></div>
                    </div>
                </div>
                <div class="bg-[#F0F4EF]/60 p-8 rounded-[32px] shadow-3d border border-white">
                    <p class="text-[13px] italic leading-relaxed text-gray-600 mb-6">
                        "Nuansa Matcha & Strawberry-nya terasa banget di setiap sudut. Memberikan energi positif yang beda dari klub olahraga lainnya."
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-sage-light shadow-inner"></div>
                        <div><p class="text-xs font-bold">Sasha Wijaya</p><p class="text-[9px] text-gray-400 uppercase tracking-widest mt-1">Wellness Coach</p></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="relative">
            <div class="rounded-[40px] overflow-hidden shadow-3d h-[440px]">
                <img src="https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
            </div>
            <div class="absolute -bottom-6 -left-6 bg-sage text-white p-6 rounded-[24px] text-center shadow-xl border-4 border-[#F5F5DC] animate-float">
                <div class="text-[32px] font-bold leading-none mb-1">4.9/5</div>
                <div class="text-[8px] uppercase tracking-widest opacity-70 font-bold">Google Rating</div>
            </div>
        </div>
    </section>

    <section class="max-w-[1100px] mx-auto px-6 pb-28">
        <div class="relative bg-pink-accent rounded-[50px] py-20 px-8 text-center overflow-hidden shadow-2xl">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(white 1.5px, transparent 1.5px); background-size: 30px 30px;"></div>
            <h2 class="font-serif text-white text-[56px] font-bold mb-4 relative z-10 tracking-tighter">Siap Untuk Serve?</h2>
            <p class="text-white/90 text-[14px] max-w-lg mx-auto mb-10 relative z-10 font-light">Gabung dengan komunitas atlet botani kami sekarang. Booking lapangan pertamamu hanya dalam hitungan detik.</p>
            <button class="relative z-10 bg-sage-light text-warm-white px-10 py-4 rounded-full font-bold text-xs hover:scale-105 transition-transform shadow-xl">Booking Sekarang</button>
        </div>
    </section>

    <footer class="max-w-[1100px] mx-auto px-6 py-16 border-t border-sage/10">
        <div class="flex flex-col md:flex-row justify-between items-start gap-12">
            <div>
                <div class="font-serif italic font-bold text-xl text-sage mb-4 uppercase tracking-widest">THE PADELINE ATHLETE</div>
                <p class="text-[11px] text-gray-400 leading-relaxed font-medium">© 2024 The Padeline Athlete. Elevate your <br> game naturally.</p>
            </div>
            <div class="flex flex-col md:items-end gap-6 w-full md:w-auto">
                <div class="flex flex-wrap gap-x-10 gap-y-4 text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">
                    <a href="#" class="hover:text-sage transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-sage transition-colors">Terms of Service</a>
                    <a href="#" class="hover:text-sage transition-colors">Contact Us</a>
                    <div class="flex gap-8">
                        <a href="#" class="text-black hover:text-sage transition-colors">Instagram</a>
                        <a href="#" class="text-black hover:text-sage transition-colors">LinkedIn</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>