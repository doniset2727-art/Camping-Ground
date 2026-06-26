<footer class="bg-[#0a0f1a] pt-24 pb-12 px-6 md:px-20 text-white overflow-hidden relative border-t border-white/5">
    {{-- Glow Dekoratif --}}
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-500/5 rounded-full blur-[120px] -mr-64 -mt-64 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-teal-500/5 rounded-full blur-[120px] -ml-64 -mb-64 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        <div class="flex flex-col lg:flex-row justify-between gap-12 lg:gap-16 mb-20">
            
            {{-- KIRI: Logo & Sosmed (Lebar 4/12) --}}
            <div class="lg:w-4/12 flex flex-col gap-10">
                <div>
                    <h2 class="text-4xl font-black italic tracking-tighter uppercase mb-6 flex items-center gap-3">
                        <div class="bg-emerald-500/10 p-3 rounded-2xl border border-emerald-500/20">
                            <i class="fas fa-mountain text-emerald-500"></i>
                        </div>
                        <div>Skyline <span class="text-emerald-500">Grounds.</span></div>
                    </h2>
                    <p class="text-slate-400 leading-relaxed italic text-sm">
                        "Elevating Your Soul, Connecting with Nature." <br><br>
                        Destinasi pilihan di Puncak untuk pemulihan jiwa melalui harmoni alam dan kenyamanan reservasi digital.
                    </p>
                </div>

                {{-- SOSIAL MEDIA DENGAN IKON --}}
                <div class="flex flex-col gap-5">
                    <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-500">Follow Our Journey</h4>
                    <div class="flex flex-wrap gap-4">
                        
                        {{-- INSTAGRAM --}}
                        <a href="https://instagram.com/skylinegrounds" target="_blank" class="group flex items-center gap-3 bg-white/5 border border-white/10 px-5 py-3 rounded-2xl transition-all hover:bg-emerald-500 hover:border-emerald-400 hover:-translate-y-1 no-underline text-white min-w-[50px] justify-center md:justify-start">
                            <i class="fa-brands fa-instagram text-lg group-hover:scale-110 transition-transform"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest hidden sm:block">Instagram</span>
                        </a>
                        
                        {{-- TIKTOK --}}
                        <a href="https://tiktok.com/@skylinegrounds" target="_blank" class="group flex items-center gap-3 bg-white/5 border border-white/10 px-5 py-3 rounded-2xl transition-all hover:bg-emerald-500 hover:border-emerald-400 hover:-translate-y-1 no-underline text-white min-w-[50px] justify-center md:justify-start">
                            <i class="fa-brands fa-tiktok text-lg group-hover:scale-110 transition-transform"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest hidden sm:block">TikTok</span>
                        </a>

                        {{-- WHATSAPP --}}
                        <a href="https://wa.me/6281234567890" target="_blank" class="group flex items-center gap-3 bg-white/5 border border-white/10 px-5 py-3 rounded-2xl transition-all hover:bg-[#25D366] hover:border-[#25D366] hover:-translate-y-1 no-underline text-white min-w-[50px] justify-center md:justify-start">
                            <i class="fa-brands fa-whatsapp text-lg group-hover:scale-110 transition-transform"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest hidden sm:block">WhatsApp</span>
                        </a>
                        
                    </div>
                </div>
            </div>

            {{-- TENGAH: Navigasi & Produk (Lebar 3/12) --}}
            <div class="lg:w-3/12 flex flex-row lg:flex-col gap-10 justify-between lg:justify-start">
                <div class="flex flex-col gap-6 w-1/2 lg:w-full">
                    <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-500">Navigation</h4>
                    <ul class="flex flex-col gap-4 text-xs font-bold text-slate-400 italic list-none p-0 m-0">
                        <li><a href="{{ url('/') }}#home" class="hover:text-emerald-400 hover:translate-x-1 inline-block transition-all no-underline text-inherit">Home</a></li>
                        <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 hover:translate-x-1 inline-block transition-all no-underline text-inherit">Destinasi</a></li>
                        <li><a href="{{ url('/') }}#fasilitas-sewa" class="hover:text-emerald-400 hover:translate-x-1 inline-block transition-all no-underline text-inherit">Sewa Alat</a></li>
                        <li><a href="{{ url('/') }}#reviews" class="hover:text-emerald-400 hover:translate-x-1 inline-block transition-all no-underline text-inherit">Review</a></li>
                    </ul>
                </div>
                <div class="flex flex-col gap-6 w-1/2 lg:w-full">
                    <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-500">Kategori Area</h4>
                    <ul class="flex flex-col gap-4 text-xs font-bold text-slate-400 italic list-none p-0 m-0">
                        <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 hover:translate-x-1 inline-block transition-all no-underline text-inherit">Regular Camp</a></li>
                        <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 hover:translate-x-1 inline-block transition-all no-underline text-inherit">Glamping Luxe</a></li>
                        <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 hover:translate-x-1 inline-block transition-all no-underline text-inherit">Explore Slots</a></li>
                        <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 hover:translate-x-1 inline-block transition-all no-underline text-inherit">Open Space</a></li>
                    </ul>
                </div>
            </div>

            {{-- KANAN: Lokasi & Maps (Lebar 5/12) --}}
            <div class="lg:w-5/12 flex flex-col gap-6">
                <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-500 flex justify-between items-center">
                    <span>Our Basecamp</span>
                    {{-- Tombol Buka Maps di HP --}}
                    <a href="https://maps.google.com/?q=Puncak,Bogor" target="_blank" class="text-emerald-400 hover:text-white transition-colors text-[9px] flex items-center gap-1.5 bg-emerald-500/10 hover:bg-emerald-500 border border-emerald-500/20 px-3 py-1.5 rounded-lg no-underline">
                        <i class="fas fa-external-link-alt"></i> Buka Maps
                    </a>
                </h4>
                
                {{-- MAPS IFRAME (Production Ready) --}}
                <div class="w-full h-48 md:h-96 rounded-2xl overflow-hidden border border-white/10 relative group shadow-lg">
                    {{-- Overlay hijau tipis yang hilang saat di-hover --}}
                    <div class="absolute inset-0 bg-emerald-900/30 mix-blend-overlay pointer-events-none group-hover:opacity-0 transition-opacity duration-500 z-10"></div>
                    
                    {{-- Ganti link src ini nanti dengan Embed dari Google Maps aslimu --}}
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126829.35272635313!2d106.90613280140228!3d-6.702470125211914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69b708309e46eb%3A0xc61d6bc08b98eb!2sPuncak%2C%20Bogor%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid" 
                        class="w-full h-full grayscale-[80%] group-hover:grayscale-0 transition-all duration-700 relative z-0" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                {{-- ALAMAT LENGKAP --}}
                <div class="flex gap-4 items-start mt-2">
                    <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-emerald-500 flex-shrink-0 shadow-inner">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="text-[11px] font-bold text-slate-400 italic leading-relaxed">
                        <p class="m-0 text-white not-italic text-xs mb-1">Kawasan Wisata Alam Puncak</p>
                        <p class="m-0">Jl. Raya Puncak Gadog, Bogor</p>
                        <p class="m-0">Jawa Barat, Indonesia 16750</p>
                        <p class="text-emerald-400 mt-2 mb-0 not-italic"><i class="fas fa-envelope mr-1 text-[10px]"></i> hello@skylinegrounds.id</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- BOTTOM BAR --}}
        <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-[9px] font-bold text-slate-500 uppercase tracking-[0.2em] italic m-0">
                &copy; {{ date('Y') }} Skyline Grounds. All Rights Reserved.
            </p>
            <div class="flex items-center gap-2 opacity-40 hover:opacity-100 transition-opacity cursor-default">
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-tighter">Engine by</span>
                <span class="text-xs font-black italic text-emerald-500/80">CampIn v2.0</span>
            </div>
        </div>
    </div>
</footer>