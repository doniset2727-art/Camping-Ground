@extends('layouts.user.user') 

@section('content')
{{-- 1. HERO SECTION --}}
<div id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1920&q=90" class="w-full h-full object-cover" alt="Skyline Background">
        <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/30 to-slate-50"></div>
    </div>

    <div class="hero-content text-center text-white relative z-10 px-4">
        <div class="max-w-5xl mx-auto">
            <div class="inline-flex items-center gap-3 bg-white/10 backdrop-blur-md px-6 py-2 rounded-full border border-white/20 mb-8 shadow-xl">
                <span class="text-xs md:text-sm font-bold tracking-[0.3em] text-emerald-400 uppercase leading-none">
                    Premium Outdoor Hospitality
                </span>
            </div>
            
            <h1 class="text-6xl md:text-8xl font-black mb-6 leading-tight tracking-tighter italic uppercase">
                SKYLINE <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-300">HEALING GROUND.</span>
            </h1>
            
            <p class="text-lg md:text-xl mb-10 opacity-80 max-w-2xl mx-auto font-light leading-relaxed italic">
                "Elevating Your Soul, Connecting with Nature"<br>
                Rasakan pengalaman camping eksklusif dengan sistem reservasi digital pertama di Puncak.
            </p>

            <div class="flex flex-col md:flex-row gap-4 justify-center items-center">
                <a href="#explore" class="bg-emerald-600 hover:bg-emerald-500 text-white px-12 py-5 rounded-2xl shadow-2xl shadow-emerald-900/20 transition-all font-black text-lg italic uppercase tracking-widest">
                    Explore Slots
                </a>
            </div>
        </div>
    </div>
</div>

{{-- 2. EXPLORE SECTION - Ditambahkan Explore Slots --}}
<div id="explore" class="py-32 px-6 md:px-20 bg-slate-50/50">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col items-center mb-20 text-center">
            <span class="text-emerald-600 font-black tracking-[0.3em] uppercase text-[10px] mb-4">Discover Your Peace</span>
            <h2 class="text-5xl md:text-6xl font-black tracking-tighter italic uppercase text-slate-900 mb-10">
                Pilih <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-600">Healing Space</span> Anda
            </h2>
            
            {{-- REVISI: FILTER BUTTONS (Ditambah Explore Slots) --}}
            <div class="flex flex-wrap justify-center gap-6 mb-20">
                <button onclick="filterSelection('all')" class="btn-filter active group">
                    <div class="btn-content relative z-10 flex items-center justify-center">
                        <i class="fas fa-th-large mr-2.5 transition-transform group-hover:scale-110"></i>
                        <span>All Spots</span>
                    </div>
                    <div class="btn-glow"></div>
                </button>

                <button onclick="filterSelection('Regular Camp')" class="btn-filter group">
                    <div class="btn-content relative z-10 flex items-center justify-center">
                        <i class="fas fa-campground mr-2.5 transition-transform group-hover:scale-110"></i>
                        <span>Regular Camp</span>
                    </div>
                    <div class="btn-glow"></div>
                </button>

                <button onclick="filterSelection('Glamping')" class="btn-filter group">
                    <div class="btn-content relative z-10 flex items-center justify-center">
                        <i class="fas fa-star mr-2.5 transition-transform group-hover:scale-110 text-yellow-400"></i>
                        <span>Glamping Luxe</span>
                    </div>
                    <div class="btn-glow"></div>
                </button>

                {{-- TOMBOL BARU: Explore Slots --}}
                <button onclick="filterSelection('Explore Slots')" class="btn-filter group">
                    <div class="btn-content relative z-10 flex items-center justify-center">
                        <i class="fas fa-compass mr-2.5 transition-transform group-hover:scale-110 text-cyan-400"></i>
                        <span>Explore Slots</span>
                    </div>
                    <div class="btn-glow"></div>
                </button>
            </div>

        {{-- Grid Kartu Area --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            @forelse($featuredCampsites as $site)
            {{-- REVISI: Menghilangkan spasi pada class category agar JS filter berjalan mulus --}}
            <div class="filter-item {{ str_replace(' ', '-', $site->category) }} group relative bg-white rounded-[3.5rem] overflow-hidden shadow-2xl shadow-slate-200/60 border border-white transition-all duration-700 hover:-translate-y-5">
                
                {{-- Foto --}}
                <div class="h-[480px] relative overflow-hidden">
                    <img src="{{ asset('uploads/campsites/' . $site->image) }}" 
                         class="w-full h-full object-cover grayscale-[10%] group-hover:grayscale-0 group-hover:scale-110 transition-all duration-1000"
                         onerror="this.src='https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80'">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/20 to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>
                    
                    <div class="absolute top-8 left-8">
                        <span class="bg-emerald-500 text-white px-5 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg italic">
                            {{ $site->category }}
                        </span>
                    </div>

                    <div class="absolute bottom-10 left-10 right-10 text-white">
                        <h3 class="text-3xl font-black italic mb-3 leading-tight uppercase tracking-tighter">{{ $site->name }}</h3>
                        
                        <div class="flex items-center gap-4 mb-6 opacity-80 group-hover:opacity-100 transition-opacity">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-400">
                                Max {{ $site->capacity }} Pers
                            </span>
                            <span class="w-1.5 h-1.5 bg-white/20 rounded-full"></span>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-white/80 italic">Verified Area</span>
                        </div>
                        
                        <div class="flex items-center justify-between pt-6 border-t border-white/10">
                            <div>
                                <p class="text-[9px] font-black text-white/40 uppercase tracking-[0.2em] mb-1 leading-none">Rate /Night</p>
                                <span class="text-2xl font-black italic text-emerald-400">Rp {{ number_format($site->price_per_night, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('bookings.detail', $site->slug) }}" class="w-14 h-14 bg-white text-slate-900 rounded-full flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-all shadow-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
                <div class="col-span-full py-24 text-center bg-white rounded-[3rem] border-2 border-dashed border-slate-200">
                    <p class="text-slate-400 font-bold italic tracking-widest uppercase">Belum Ada Area Healing Tersedia</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    .btn-filter {
        @apply relative px-9 py-4 rounded-3xl font-black text-[11px] uppercase tracking-[0.2em] 
               transition-all duration-500 bg-white border-2 border-slate-100 text-slate-500
               shadow-lg shadow-slate-100/70 overflow-hidden;
    }
    .btn-filter:hover {
        @apply -translate-y-2 border-emerald-200 text-emerald-600 scale-105;
        box-shadow: 0 20px 40px -15px rgba(16, 185, 129, 0.2);
    }
    .btn-filter.active {
        @apply border-transparent text-white shadow-2xl;
        box-shadow: 0 15px 30px -5px rgba(16, 185, 129, 0.4);
    }
    .btn-glow {
        @apply absolute inset-0 bg-gradient-to-r from-emerald-500 to-teal-600 
               opacity-0 transition-opacity duration-500;
    }
    .btn-filter.active .btn-glow {
        @apply opacity-100;
    }
    .filter-item {
        transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
</style>

<script>
    function filterSelection(c) {
        var x, i;
        x = document.getElementsByClassName("filter-item");
        
        // REVISI: Normalisasi input kategori (ganti spasi dengan strip untuk class matching)
        var filterClass = c.replace(/ /g, "-");
        if (c == "all") filterClass = "";
        
        for (i = 0; i < x.length; i++) {
            x[i].classList.add("hidden");
            x[i].classList.remove("block");
            
            // Mencari kecocokan class
            if (x[i].className.indexOf(filterClass) > -1) {
                x[i].classList.remove("hidden");
                x[i].classList.add("block");
            }
        }
        
        // Update class active pada tombol
        var btns = document.getElementsByClassName("btn-filter");
        for (var i = 0; i < btns.length; i++) {
            btns[i].classList.remove("active");
            // Mencocokkan teks tombol dengan kategori pilihan
            if (btns[i].innerText.toLowerCase() === c.toLowerCase() || (c=="all" && btns[i].innerText == "ALL SPOTS")) {
                btns[i].classList.add("active");
            }
        }
    }
</script>
@endsection