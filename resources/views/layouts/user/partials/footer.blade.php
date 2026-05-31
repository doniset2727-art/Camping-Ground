<footer class="bg-[#0a0f1a] pt-24 pb-12 px-6 md:px-20 text-white overflow-hidden relative border-t border-white/5">
    {{-- Glow Dekoratif --}}
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-500/5 rounded-full blur-[120px] -mr-64 -mt-64 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        <div class="flex flex-col lg:flex-row justify-between gap-16 mb-20">
            
            {{-- KIRI: Logo & Sosmed --}}
            <div class="lg:w-1/2 flex flex-col gap-10">
                <div>
                    <h2 class="text-4xl font-black italic tracking-tighter uppercase mb-6">
                        Skyline <span class="text-emerald-500">Grounds.</span>
                    </h2>
                    <p class="text-slate-400 max-w-md leading-relaxed italic text-sm">
                        "Elevating Your Soul, Connecting with Nature." <br>
                        Destinasi pilihan di Puncak untuk pemulihan jiwa melalui harmoni alam dan kenyamanan teknologi.
                    </p>
                </div>

                {{-- SOSIAL MEDIA DENGAN IKON --}}
                <div class="flex flex-col gap-5">
                    <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-500">Follow Our Journey</h4>
                    <div class="flex flex-wrap gap-4">
                        <a href="https://instagram.com/skylinegrounds" target="_blank" class="group flex items-center gap-3 bg-white/5 border border-white/10 px-6 py-3 rounded-2xl transition-all hover:bg-emerald-500 hover:border-emerald-400 hover:-translate-y-1 no-underline text-white">
                            <i class="fab fa-instagram text-xl group-hover:scale-110 transition-transform"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest hidden sm:block">Instagram</span>
                        </a>
                        
                        <a href="https://tiktok.com/@skylinegrounds" target="_blank" class="group flex items-center gap-3 bg-white/5 border border-white/10 px-6 py-3 rounded-2xl transition-all hover:bg-emerald-500 hover:border-emerald-400 hover:-translate-y-1 no-underline text-white">
                            <i class="fab fa-tiktok text-xl group-hover:scale-110 transition-transform"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest hidden sm:block">TikTok</span>
                        </a>

                        <a href="https://wa.me/6281234567890" target="_blank" class="group flex items-center gap-3 bg-white/5 border border-white/10 px-6 py-3 rounded-2xl transition-all hover:bg-[#25D366] hover:border-[#25D366] hover:-translate-y-1 no-underline text-white">
                            <i class="fab fa-whatsapp text-xl group-hover:scale-110 transition-transform"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest hidden sm:block">WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- KANAN: Navigasi --}}
            <div class="lg:w-1/2 grid grid-cols-2 md:grid-cols-3 gap-10">
                <div class="flex flex-col gap-6">
                    <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-500">Navigation</h4>
                    <ul class="flex flex-col gap-4 text-xs font-bold text-slate-400 italic list-none p-0 m-0">
                        {{-- FIX: Penambahan url('/') agar aman saat diakses dari rute mana pun --}}
                        <li><a href="{{ url('/') }}#home" class="hover:text-emerald-400 transition-colors no-underline text-inherit">Home</a></li>
                        <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 transition-colors no-underline text-inherit">Explore Slots</a></li>
                        <li><a href="{{ url('/') }}#reviews" class="hover:text-emerald-400 transition-colors no-underline text-inherit">Our Story</a></li>
                    </ul>
                </div>
                <div class="flex flex-col gap-6">
                    <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-500">Product</h4>
                    <ul class="flex flex-col gap-4 text-xs font-bold text-slate-400 italic list-none p-0 m-0">
                        <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 transition-colors no-underline text-inherit">Regular Camp</a></li>
                        <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 transition-colors no-underline text-inherit">Glamping Luxe</a></li>
                    </ul>
                </div>
                <div class="flex flex-col gap-6">
                    <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-500">Contact</h4>
                    <div class="text-[11px] font-bold text-slate-400 italic leading-relaxed">
                        <p class="m-0">Kawasan Puncak, Bogor</p>
                        <p class="m-0">Jawa Barat, Indonesia</p>
                        <p class="text-white mt-3 mb-0 not-italic">hello@skylinegrounds.id</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- BOTTOM BAR --}}
        <div class="pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-[9px] font-bold text-slate-500 uppercase tracking-[0.2em] italic m-0">
                {{-- FIX: Tahun dinamis --}}
                &copy; {{ date('Y') }} Skyline Grounds. All Rights Reserved.
            </p>
            <div class="flex items-center gap-2 opacity-40">
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-tighter">Engine by</span>
                <span class="text-xs font-black italic text-emerald-500/80">CampIn v2.0</span>
            </div>
        </div>
    </div>
</footer>