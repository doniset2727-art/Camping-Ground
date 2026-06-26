@extends('layouts.user.user') 

@section('content')
{{-- BLOK CSS KHUSUS HALAMAN LANDING --}}
<style>
    .btn-filter {
        @apply relative px-9 py-4 rounded-3xl font-black text-[11px] uppercase tracking-[0.2em] 
               transition-all duration-500 bg-white border-2 border-slate-100 text-slate-500
               shadow-lg shadow-slate-100/70 overflow-hidden cursor-pointer;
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
    /* Animasi Bintang Ulasan */
    .star-rating i {
        transition: all 0.2s ease-in-out;
    }
    .star-rating i:hover {
        transform: scale(1.2);
    }
</style>

{{-- 1. HERO SECTION --}}
<div id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1920&q=90" class="w-full h-full object-cover" alt="Skyline Background">
        <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/30 to-slate-50"></div>
    </div>

    <div class="hero-content text-center text-white relative z-10 px-4 mt-16">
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
                <a href="#explore" class="bg-emerald-600 hover:bg-emerald-500 text-white px-12 py-5 rounded-2xl shadow-2xl shadow-emerald-900/20 transition-all font-black text-lg italic uppercase tracking-widest no-underline">
                    Explore Slots
                </a>
            </div>
        </div>
    </div>
</div>

{{-- 2. EXPLORE SECTION (Destinasi Area) --}}
<div id="explore" class="py-32 px-6 md:px-20 bg-slate-50/50">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col items-center mb-20 text-center">
            <span class="text-emerald-600 font-black tracking-[0.3em] uppercase text-[10px] mb-4">Discover Your Peace</span>
            <h2 class="text-5xl md:text-6xl font-black tracking-tighter italic uppercase text-slate-900 mb-10">
                Pilih <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-600">Healing Space</span> Anda
            </h2>
            
            {{-- FILTER BUTTONS --}}
            <div class="flex flex-wrap justify-center gap-4 sm:gap-6 mb-20">
                <button type="button" onclick="window.filterSelection('all')" class="btn-filter active group" data-target="all">
                    <div class="btn-content relative z-10 flex items-center justify-center">
                        <i class="fas fa-th-large mr-2.5 transition-transform group-hover:scale-110"></i>
                        <span>All Spots</span>
                    </div>
                    <div class="btn-glow"></div>
                </button>

                <button type="button" onclick="window.filterSelection('Regular Camp')" class="btn-filter group" data-target="Regular Camp">
                    <div class="btn-content relative z-10 flex items-center justify-center">
                        <i class="fas fa-campground mr-2.5 transition-transform group-hover:scale-110"></i>
                        <span>Regular Camp</span>
                    </div>
                    <div class="btn-glow"></div>
                </button>

                <button type="button" onclick="window.filterSelection('Glamping Luxe')" class="btn-filter group" data-target="Glamping Luxe">
                    <div class="btn-content relative z-10 flex items-center justify-center">
                        <i class="fas fa-star mr-2.5 transition-transform group-hover:scale-110 text-yellow-400"></i>
                        <span>Glamping Luxe</span>
                    </div>
                    <div class="btn-glow"></div>
                </button>

                <button type="button" onclick="window.filterSelection('Explore Slots')" class="btn-filter group" data-target="Explore Slots">
                    <div class="btn-content relative z-10 flex items-center justify-center">
                        <i class="fas fa-compass mr-2.5 transition-transform group-hover:scale-110 text-cyan-400"></i>
                        <span>Explore Slots</span>
                    </div>
                    <div class="btn-glow"></div>
                </button>

                 <button type="button" onclick="window.filterSelection('Open Space')" class="btn-filter group" data-target="Open Space">
                    <div class="btn-content relative z-10 flex items-center justify-center">
                        <i class="fas fa-tree mr-2.5 transition-transform group-hover:scale-110 text-green-400"></i>
                        <span>Open Space</span>
                    </div>
                    <div class="btn-glow"></div>
                </button>
            </div>
        </div>

        {{-- Grid Kartu Katalog Area --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 mb-10" id="portfolio-grid">
            @forelse(($featuredCampsites ?? []) as $site)
            <div class="filter-item group relative bg-white rounded-[3.5rem] overflow-hidden shadow-2xl shadow-slate-200/60 border border-white transition-all duration-700 hover:-translate-y-5 block" data-category="{{ $site->category }}">
                
                {{-- Foto Slot --}}
                <div class="h-[480px] relative overflow-hidden bg-slate-800">
                    @php
                        $defaultImg = 'https://images.unsplash.com/photo-1504280390467-3335b40d750d?auto=format&fit=crop&w=800&q=80';
                        if(Str::contains($site->category, 'Glamping')) {
                            $defaultImg = 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=800&q=80';
                        } elseif(Str::contains($site->category, 'Regular')) {
                            $defaultImg = 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=800&q=80';
                        }
                    @endphp

                    <img src="{{ $site->image_url ?? asset('uploads/campsites/' . $site->image) }}" 
                         onerror="this.onerror=null; this.src='{{ $defaultImg }}';"
                         class="w-full h-full object-cover grayscale-[10%] group-hover:grayscale-0 group-hover:scale-110 transition-all duration-1000"
                         alt="{{ $site->name }}">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/20 to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>
                    
                    <div class="absolute top-8 left-8">
                        <span class="bg-emerald-500 text-white px-5 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg italic">
                            {{ $site->category ?? 'Spot Area' }}
                        </span>
                    </div>

                    @if($site->avg_rating > 0)
                    <div class="absolute top-8 right-8 bg-amber-500 text-white px-3 py-1.5 rounded-xl shadow-lg flex items-center gap-1 border border-amber-400">
                        <i class="fas fa-star text-[10px]"></i>
                        <span class="font-black text-xs">{{ $site->avg_rating }}</span>
                    </div>
                    @endif

                    <div class="absolute bottom-10 left-10 right-10 text-white">
                        <h3 class="text-3xl font-black italic mb-3 leading-tight uppercase tracking-tighter">{{ $site->name }}</h3>
                        
                        <div class="flex items-center gap-4 mb-6 opacity-80 group-hover:opacity-100 transition-opacity">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-400">
                                @if($site->category === 'Open Space')
                                    Max {{ $site->capacity }} Area
                                @else
                                    Max {{ $site->capacity }} Pers
                                @endif
                            </span>
                            @if($site->category !== 'Open Space')
                                <span class="w-1.5 h-1.5 bg-white/20 rounded-full"></span>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-white/80 italic">Verified Area</span>
                            @endif
                        </div>
                        
                        <div class="flex items-center justify-between pt-6 border-t border-white/10">
                            <div>
                                @if($site->category === 'Open Space')
                                    <p class="text-[9px] font-black text-white/40 uppercase tracking-[0.2em] mb-1 leading-none">Rate /Area</p>
                                    <span class="text-2xl font-black italic text-emerald-400">Rp {{ number_format($site->price_per_night, 0, ',', '.') }}</span>
                                    @if(($site->ticket_price ?? 0) > 0)
                                        <p class="text-[8px] font-black text-sky-400 uppercase tracking-widest mt-1">+ Tiket Rp {{ number_format($site->ticket_price, 0, ',', '.') }}/Org</p>
                                    @endif
                                @else
                                    <p class="text-[9px] font-black text-white/40 uppercase tracking-[0.2em] mb-1 leading-none">Rate /Night</p>
                                    <span class="text-2xl font-black italic text-emerald-400">Rp {{ number_format($site->price_per_night, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            
                            <a href="{{ route('bookings.detail', $site->slug ?? $site->id) }}" class="w-14 h-14 bg-white text-slate-900 rounded-full flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-all shadow-xl no-underline">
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

{{-- 3. FASILITAS SEWA ALAT SECTION (BARU & DIPERBAIKI) --}}
<section id="fasilitas-sewa" class="py-32 px-6 md:px-20 bg-white relative">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col items-center mb-16 text-center">
            <span class="text-emerald-600 font-black tracking-[0.3em] uppercase text-[10px] mb-4">Enhance Your Experience</span>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-black tracking-tighter italic uppercase text-slate-900 mb-6">
                {{-- FIX Teks Terpotong: Ditambah pr-2 pb-1 agar huruf t tidak kepotong browser --}}
                Fasilitas <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-600 pr-2 pb-1">Sewa Alat</span>
            </h2>
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest italic max-w-xl mx-auto leading-relaxed">
                Tidak perlu repot membawa perlengkapan dari rumah. Kami menyediakan persewaan tenda dan alat camping berkualitas untuk menyempurnakan kenyamanan petualangan Anda.
            </p>
        </div>

        @if(isset($equipments) && $equipments->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($equipments as $alat)
                    {{-- Tambahkan logika opacity jika alat non-aktif --}}
                    <div class="bg-slate-50 rounded-[2.5rem] p-6 border border-slate-100 transition-all duration-500 flex flex-col justify-between 
                                {{ !$alat->is_active ? 'opacity-75 grayscale-[50%]' : 'hover:shadow-2xl hover:shadow-emerald-500/10 hover:-translate-y-2 group' }}">
                        <div>
                            {{-- FOTO ALAT --}}
                            <div class="w-full h-40 md:h-48 rounded-3xl overflow-hidden mb-6 bg-slate-200 relative shadow-inner">
                                <img src="{{ $alat->image_url ?? asset('storage/' . $alat->image) }}" 
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1504280390467-3335b40d750d?auto=format&fit=crop&w=600&q=80';"
                                     class="w-full h-full object-cover {{ $alat->is_active ? 'group-hover:scale-110 transition-transform duration-700' : '' }}" 
                                     alt="{{ $alat->name }}">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent {{ $alat->is_active ? 'opacity-0 group-hover:opacity-100 transition-opacity duration-300' : 'opacity-30' }}"></div>
                            </div>
                            
                            <h3 class="text-lg font-black italic uppercase tracking-tight text-slate-800 mb-3">{{ $alat->name }}</h3>
                            
                            @if(isset($alat->description))
                            <p class="text-[11px] text-slate-400 font-medium leading-relaxed mb-6 line-clamp-2">
                                {{ $alat->description }}
                            </p>
                            @endif
                        </div>
                        
                        <div class="pt-6 border-t border-slate-200 mt-auto flex items-center justify-between">
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Rate /Malam</p>
                                <span class="text-xl font-black italic {{ $alat->is_active ? 'text-emerald-500' : 'text-slate-400' }}">Rp {{ number_format($alat->price, 0, ',', '.') }}</span>
                            </div>
                            
                            {{-- LOGIKA STATUS BADGE --}}
                            @if(!$alat->is_active)
                                {{-- Jika di Admin diset NON-AKTIF --}}
                                <span class="text-[9px] font-black bg-rose-100 text-rose-600 px-3 py-1.5 rounded-lg uppercase tracking-widest shadow-sm border border-rose-200">Tidak Tersedia</span>
                            @elseif(isset($alat->stock) && $alat->stock > 0)
                                {{-- Jika AKTIF dan STOK ADA --}}
                                <span class="text-[9px] font-black bg-emerald-100 text-emerald-600 px-3 py-1.5 rounded-lg uppercase tracking-widest shadow-sm">Ready</span>
                            @else
                                {{-- Jika AKTIF tapi STOK HABIS (0) --}}
                                <span class="text-[9px] font-black bg-slate-200 text-slate-500 px-3 py-1.5 rounded-lg uppercase tracking-widest border border-slate-300">Habis Stok</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-20 text-center bg-slate-50 rounded-[3.5rem] border-2 border-dashed border-slate-200 max-w-3xl mx-auto flex flex-col items-center">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mb-6 shadow-sm">
                    <i class="fas fa-box-open text-4xl text-slate-300"></i>
                </div>
                <h3 class="text-xl font-black italic text-slate-800 uppercase tracking-tight">Katalog Sedang Diperbarui</h3>
                <p class="text-slate-500 font-semibold text-sm mt-2 max-w-md">Daftar perlengkapan sewa saat ini sedang dikelola oleh pengurus. Silakan cek kembali nanti.</p>
            </div>
        @endif
    </div>
</section>

{{-- 4. INTERACTIVE TESTIMONIALS SECTION --}}
<section id="reviews" class="py-32 bg-[#F8FAFC] relative overflow-hidden border-t border-slate-100/60">
    <div class="absolute top-0 left-1/4 w-[30rem] h-[30rem] bg-emerald-500/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-[30rem] h-[30rem] bg-teal-500/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-6 relative z-10">
        
        {{-- SECTION TITLE --}}
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-600 px-4 py-2 rounded-full mb-4 shadow-sm border border-emerald-100/60">
                <i class="fas fa-comments text-xs"></i>
                <span class="text-[10px] font-black uppercase tracking-[0.2em] leading-none">Explorer Testimonials</span>
            </div>
            <h2 class="text-4xl md:text-5xl font-black italic tracking-tighter uppercase text-slate-900 leading-tight">
                Cerita <span class="text-emerald-500">Pertualangan</span> Mereka
            </h2>
            <p class="text-slate-400 mt-3 text-xs font-bold uppercase tracking-widest italic max-w-md mx-auto leading-relaxed">
                Jejak nyata dari mereka yang telah merasakan magisnya malam di Skyline Grounds.
            </p>
        </div>

        {{-- ALERT SUCCESS/ERROR SUBMIT REVIEW --}}
        @if(session('success'))
            <div class="max-w-3xl mx-auto mb-10 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-2xl shadow-sm">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-emerald-500 text-xl"></i>
                    <p class="text-emerald-800 font-bold text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif
        @if($errors->any())
            <div class="max-w-3xl mx-auto mb-10 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-2xl shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                    <p class="text-red-800 font-bold text-sm">Oops! Ada yang terlewat:</p>
                </div>
                <ul class="list-disc list-inside text-xs text-red-700 ml-8 font-semibold">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORMULIR ULASAN EKSKLUSIF (Hanya Muncul Jika Datang Dari Link WA / Parameter Invoice Valid) --}}
        @if(isset($activeBookingForReview))
        <div class="text-center mb-10 px-4">
                {{-- Menambahkan w-full dan leading-tight agar teks responsif --}}
                <h3 class="w-full text-xl md:text-3xl font-black italic uppercase tracking-tighter text-slate-800 mb-3 leading-tight break-words">
                    Bagaimana Pengalamanmu di <br class="md:hidden"> 
                    <span class="text-emerald-500">{{ $activeBookingForReview->campingGround->name }}</span>?
                </h3>
                
                {{-- Memperbaiki jarak agar lebih estetik --}}
                <p class="text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase mt-2">
                    Invoice: #{{ $activeBookingForReview->invoice_number }}
                </p>
            </div>

            <form action="{{ route('reviews.store') }}" method="POST">
                @csrf
                {{-- Input Tersembunyi (Jangan diubah) --}}
                <input type="hidden" name="booking_id" value="{{ $activeBookingForReview->id }}">
                <input type="hidden" name="camping_ground_id" value="{{ $activeBookingForReview->camping_ground_id }}">
                <input type="hidden" name="rating" id="rating-input" value="{{ old('rating', 5) }}">

                {{-- Input Bintang Interaktif --}}
                <div class="mb-10 text-center">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-4">Berikan Penilaian Bintang</p>
                    <div class="star-rating flex justify-center gap-4 text-4xl text-slate-200 cursor-pointer" id="star-container">
                        <i class="fas fa-star" data-val="1"></i>
                        <i class="fas fa-star" data-val="2"></i>
                        <i class="fas fa-star" data-val="3"></i>
                        <i class="fas fa-star" data-val="4"></i>
                        <i class="fas fa-star" data-val="5"></i>
                    </div>
                </div>

                {{-- Input Teks Ulasan & Tombol (Dibuat Menyatu) --}}
                <div class="mb-10 p-6 bg-slate-50 border border-slate-200 rounded-[3rem] shadow-inner space-y-6">
                    {{-- Area Input & Tombol Menyatu --}}
                    <div class="space-y-4">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Ceritakan Pengalamanmu</label>
                        
                        <textarea name="comment" rows="4" 
                                class="w-full bg-white border border-slate-200 rounded-3xl p-6 text-sm font-medium text-slate-700 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all resize-none shadow-sm" 
                                placeholder="Fasilitasnya lengkap, pelayanannya ramah, udaranya sangat sejuk! Sangat direkomendasikan... (Minimal 10 Karakter)">{{ old('comment') }}</textarea>

                        {{-- Tombol Terbitkan Ulasan (Terintegrasi) --}}
                        <div class="text-center md:text-right">
                            <button type="submit" class="btn-filter active w-full md:w-auto px-10 py-3 rounded-full text-xs shadow-lg shadow-emerald-500/20">
                                <span class="relative z-10 flex items-center justify-center gap-2">
                                    <i class="fas fa-paper-plane"></i> Terbitkan Ulasan
                                </span>
                                <div class="btn-glow"></div>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        @endif

        {{-- DISPLAY KARTU REVIEW USER DARI DATABASE --}}
        @if(isset($latestReviews) && $latestReviews->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($latestReviews as $review)
                <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-slate-200/40 border border-slate-50 flex flex-col justify-between transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 group">
                    
                    <div>
                        {{-- STAR RATING --}}
                        <div class="flex items-center gap-1 text-amber-400 mb-5">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <i class="fas fa-star text-sm"></i>
                                @else
                                    <i class="far fa-star text-sm text-slate-200"></i>
                                @endif
                            @endfor
                        </div>

                        {{-- ISI ULASAN USER --}}
                        <p class="text-slate-600 font-medium text-sm leading-relaxed italic mb-6 before:content-['\201C'] after:content-['\201D']">
                            {{ $review->comment }}
                        </p>
                    </div>

                    {{-- FOOTER KARTU REVIEW --}}
                    <div class="flex items-center gap-4 pt-6 border-t border-slate-100 mt-auto">
                        <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-emerald-500/20 bg-slate-50 flex-shrink-0 shadow-inner">
                            <img src="{{ $review->user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($review->user->first_name.' '.$review->user->last_name).'&background=10b981&color=fff&bold=true' }}" 
                                 class="w-full h-full object-cover" alt="User Avatar">
                        </div>
                        
                        <div>
                            <h4 class="font-black text-slate-900 text-sm leading-none uppercase tracking-tight">
                                {{ $review->user->first_name }} {{ $review->user->last_name }}
                            </h4>
                            <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest mt-2 flex items-center gap-1 leading-none italic">
                                <i class="fas fa-campground text-[9px]"></i>
                                {{ $review->campingGround->name ?? 'Skyline Slot' }}
                            </p>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>
        @else
            {{-- EMPTY TESTIMONIALS STATE --}}
            <div class="bg-white rounded-[3rem] p-16 border-2 border-dashed border-slate-200 text-center max-w-xl mx-auto flex flex-col items-center shadow-sm">
                <div class="w-16 h-16 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center text-xl mb-4 animate-pulse">
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="text-lg font-black italic text-slate-800 uppercase tracking-tight">Menanti Jejak Pertama</h3>
                <p class="text-xs text-slate-400 font-semibold mt-2 max-w-sm leading-relaxed">Belum ada ulasan yang diterbitkan. Jadilah petualang pertama yang memberikan ulasan petualangan setelah di-scan petugas kasir lapangan!</p>
            </div>
        @endif
    </div>
</section>

{{-- Eksekusi JS ditarik ke dalam stack layout induk agar performa stabil --}}
@push('scripts')
<script>
    // JS Untuk Filter Kategori
    window.filterSelection = function(category) {
        var items = document.getElementsByClassName("filter-item");
        
        for (var i = 0; i < items.length; i++) {
            items[i].classList.remove("block");
            items[i].classList.add("hidden");
            
            if (category === "all" || items[i].getAttribute('data-category') === category) {
                items[i].classList.remove("hidden");
                items[i].classList.add("block");
            }
        }
        
        var btns = document.getElementsByClassName("btn-filter");
        for (var j = 0; j < btns.length; j++) {
            btns[j].classList.remove("active");
            if (btns[j].getAttribute('data-target') === category) {
                btns[j].classList.add("active");
            }
        }
    }

    // JS Untuk Interactive Star Rating
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('#star-container i');
        const ratingInput = document.getElementById('rating-input');

        if(stars.length > 0) {
            // Fungsi untuk mewarnai bintang sesuai nilai
            function updateStars(value) {
                stars.forEach((star, index) => {
                    if (index < value) {
                        star.classList.remove('text-slate-200');
                        star.classList.add('text-amber-400');
                    } else {
                        star.classList.remove('text-amber-400');
                        star.classList.add('text-slate-200');
                    }
                });
            }

            // Inisialisasi awal (jika ada old input)
            updateStars(ratingInput.value);

            // Efek Hover
            stars.forEach(star => {
                star.addEventListener('mouseover', function() {
                    updateStars(this.getAttribute('data-val'));
                });

                star.addEventListener('mouseout', function() {
                    updateStars(ratingInput.value);
                });

                // Efek Klik (Simpan Nilai)
                star.addEventListener('click', function() {
                    ratingInput.value = this.getAttribute('data-val');
                    updateStars(ratingInput.value);
                });
            });
        }
    });
</script>
@endpush
@endsection