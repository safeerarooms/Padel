{{-- resources/views/components/navbar.blade.php --}}

<nav
    x-data="{ scrolled: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
    :class="scrolled ? 'bg-white/90 backdrop-blur-xl shadow-sm border-b border-[#ece7df]' : 'bg-transparent'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
>
    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        <div class="h-16 flex items-center justify-between">

            {{-- Logo --}}
            <a
                href="{{ route('home') }}"
                class="font-cormorant italic text-3xl font-bold text-[#4a5941]"
            >
                Padeline
            </a>

            {{-- Menu --}}
            <div class="hidden md:flex items-center gap-10">

                <a
                    href="{{ route('home') }}"
                    class="relative text-sm transition hover:text-[#4a5941]
                    {{ request()->routeIs('home') ? 'font-semibold text-[#4a5941]' : 'text-[#444]' }}"
                >
                    Home

                    @if(request()->routeIs('home'))
                        <span class="absolute left-0 -bottom-1 w-full h-[1.5px] bg-[#4a5941]"></span>
                    @endif
                </a>

                <a
                    href="{{ route('courts.index') }}"
                    class="text-sm text-[#444] transition hover:text-[#4a5941]"
                >
                    Courts
                </a>

                <a
                    href="#"
                    class="text-sm text-[#444] transition hover:text-[#4a5941]"
                >
                    About
                </a>

            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">

                @guest

                    <a
                        href="{{ route('login') }}"
                        class="px-5 py-2 rounded-xl border border-[#d8d2c9] text-sm text-[#444] hover:border-[#4a5941] hover:text-[#4a5941] transition"
                    >
                        Login
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="px-5 py-2 rounded-xl bg-[#4a5941] text-white text-sm font-medium hover:bg-[#5d7051] transition"
                    >
                        Daftar
                    </a>

                @else

                    <a
                        href="{{ route('dashboard') }}"
                        class="px-5 py-2 rounded-xl bg-[#4a5941] text-white text-sm font-medium hover:bg-[#5d7051] transition"
                    >
                        Dashboard
                    </a>

                @endguest

            </div>

        </div>

    </div>
</nav>