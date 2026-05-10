{{-- resources/views/components/footer.blade.php --}}

<footer class="bg-[#fdfcf9] border-t border-[#ece7df]">

    <div class="max-w-7xl mx-auto px-6 lg:px-12 py-14">

        <div class="grid lg:grid-cols-2 gap-10 mb-10">

            <div>

                <p class="uppercase tracking-[0.3em] text-[11px] text-[#999287] mb-3">
                    Premium Padel Club
                </p>

                <h2 class="font-cormorant italic text-4xl text-[#4a5941] font-bold">
                    Padeline
                </h2>

                <p class="mt-4 text-sm text-[#777] leading-7 max-w-md">
                    Experience modern padel lifestyle with premium courts,
                    botanical ambience, and elegant social sports culture.
                </p>

            </div>

            <div class="flex lg:justify-end gap-12">

                <div class="space-y-4">

                    <h3 class="text-sm font-semibold text-[#222]">
                        Navigation
                    </h3>

                    <div class="flex flex-col gap-3">

                        <a href="#" class="text-sm text-[#777] hover:text-[#4a5941] transition">
                            Home
                        </a>

                        <a href="#" class="text-sm text-[#777] hover:text-[#4a5941] transition">
                            Courts
                        </a>

                        <a href="#" class="text-sm text-[#777] hover:text-[#4a5941] transition">
                            Booking
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <div class="pt-6 border-t border-[#ece7df] flex flex-col lg:flex-row justify-between gap-4">

            <p class="text-xs text-[#999287]">
                © {{ date('Y') }} Padeline. All rights reserved.
            </p>

            <p class="text-xs text-[#999287]">
                Designed for modern botanical athletes.
            </p>

        </div>

    </div>

</footer>