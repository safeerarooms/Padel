<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Padeline — Premium Padel Club')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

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
    </style>
</head>
<body class="antialiased text-sage">

    {{-- NAVBAR IDENTIK DENGAN HOMEPAGE --}}
    <nav class="fixed top-0 left-0 right-0 z-50 px-6 py-4">
        <div class="max-w-[1100px] mx-auto glass rounded-2xl px-8 py-3 flex items-center justify-between border border-white/30 shadow-sm">
            <a href="{{ route('home') }}" class="font-serif italic font-bold text-2xl text-sage tracking-tight cursor-pointer">Padeline</a>
            
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-xs font-medium {{ request()->routeIs('home') ? 'font-bold border-b-2 border-sage pb-1' : 'text-sage-mid hover:text-sage' }}">Home</a>
                <a href="{{ route('courts.index') }}" class="text-xs font-medium {{ request()->routeIs('courts.index') ? 'font-bold border-b-2 border-sage pb-1' : 'text-sage-mid hover:text-sage' }}">Katalog</a>
                <a href="{{ route('dashboard') }}" class="text-xs font-medium text-sage-mid hover:text-sage transition-all">My Bookings</a>
                <a href="{{ route('about') }}" class="text-xs font-medium text-sage-mid hover:text-sage transition-all">About Us</a>
            </div>
            
            <div class="flex items-center gap-4">
                <a href="{{ route('feedback') }}" class="text-[10px] font-bold uppercase tracking-widest text-sage-mid hover:text-sage">Feedback</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-sage text-white px-6 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-sage-mid transition-all shadow-md">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    {{-- FOOTER IDENTIK DENGAN HOMEPAGE --}}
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