@extends('layouts.user.user')

@section('title', 'Explore Campsites - Skyline Grounds')

@section('content')
<div class="min-h-screen bg-slate-50 py-12 px-4 sm:px-6 lg:px-8 pt-32">
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="mb-12 text-center md:text-left flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h1 class="text-5xl font-black text-slate-900 tracking-tighter italic leading-none uppercase">
                    Cari <span class="text-emerald-500">Tempat</span> Camping?
                </h1>
                <p class="mt-4 text-slate-400 font-bold text-sm tracking-widest uppercase italic">
                    Temukan spot terbaik untuk petualanganmu di Skyline Grounds.
                </p>
            </div>
            @auth
            <div>
                <a href="{{ route('bookings.history') }}" class="inline-flex items-center justify-center h-14 px-8 bg-slate-900 hover:bg-emerald-500 text-white border-none rounded-2xl shadow-xl shadow-slate-200 transition-all hover:-translate-y-1 italic font-black uppercase tracking-[0.2em] text-[10px] no-underline">
                    <i class="fas fa-history mr-2 text-sm"></i> Riwayat Saya
                </a>
            </div>
            @endauth
        </div>

        {{-- GRID CAMPSITES --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($campsites as $site)
                <div class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/40 overflow-hidden border border-slate-100 group hover:shadow-2xl hover:shadow-slate-200/60 hover:-translate-y-1 transition-all duration-500 flex flex-col justify-between relative">
                    
                    {{-- THUMBNAIL & BADGES --}}
                    <div class="relative h-72 overflow-hidden bg-slate-800">
                        <img src="{{ $site->image_url }}" 
                             alt="{{ $site->name }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-[2000ms]">
                        
                        {{-- Gradient overlay atas agar badge selalu terbaca --}}
                        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/60 via-transparent to-transparent"></div>
                        
                        {{-- Bintang Rating --}}
                        @if($site->avg_rating > 0)
                        <div class="absolute top-6 left-6 bg-amber-500 text-white px-3 py-1.5 rounded-xl shadow-lg flex items-center gap-1.5 border border-amber-400 z-10">
                            <i class="fas fa-star text-[10px]"></i>
                            <span class="font-black text-xs">{{ $site->avg_rating }}</span>
                        </div>
                        @endif

                        {{-- Label Harga Glassmorphism dengan Logika Hibrida --}}
                        <div class="absolute top-6 right-6 bg-white/95 backdrop-blur-md px-4 py-2 rounded-2xl shadow-lg border border-white/50 z-10 text-right">
                            @if($site->category === 'Open Space')
                                <div class="flex flex-col items-end">
                                    <div>
                                        <span class="text-emerald-600 font-black text-sm italic">Rp {{ number_format($site->price_per_night, 0, ',', '.') }}</span>
                                        <span class="text-slate-400 text-[9px] font-black uppercase tracking-widest">/Lahan</span>
                                    </div>
                                    @if(($site->ticket_price ?? 0) > 0)
                                        <span class="text-sky-500 text-[8px] font-black uppercase tracking-widest mt-0.5">+ Tiket Rp {{ number_format($site->ticket_price, 0, ',', '.') }}/Org</span>
                                    @endif
                                </div>
                            @else
                                <div>
                                    <span class="text-emerald-600 font-black text-sm italic">Rp {{ number_format($site->price_per_night, 0, ',', '.') }}</span>
                                    <span class="text-slate-400 text-[9px] font-black uppercase tracking-widest">/Mlm</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- INFO KONTEN --}}
                    <div class="p-8 flex-grow flex flex-col justify-between">
                        <div>
                            {{-- Badge Kategori & Kapasitas Hibrida --}}
                            <div class="flex items-center gap-3 text-emerald-600 mb-4 flex-wrap">
                                <div class="flex items-center gap-1.5">
                                    <i class="fas fa-map-marker-alt text-[10px]"></i>
                                    <span class="text-[9px] font-black uppercase tracking-[0.2em]">{{ $site->category ?? 'Spot Area' }}</span>
                                </div>
                                
                                <span class="text-slate-300 text-xs">•</span>
                                
                                <div class="flex items-center gap-1.5 text-slate-400">
                                    @if($site->category === 'Open Space')
                                        <i class="fas fa-campground text-[10px]"></i>
                                        <span class="text-[9px] font-black uppercase tracking-[0.2em]">Tersedia {{ $site->capacity }} Lahan</span>
                                    @else
                                        <i class="fas fa-users text-[10px]"></i>
                                        <span class="text-[9px] font-black uppercase tracking-[0.2em]">Maks {{ $site->capacity }} Org</span>
                                    @endif
                                </div>

                                {{-- ========================================================== --}}
                                {{-- FITUR BARU: BADGE SEWA ALAT SEBAGAI TEASER MARKETING --}}
                                {{-- ========================================================== --}}
                                <span class="text-slate-300 text-xs">•</span>
                                <div class="flex items-center gap-1.5 text-amber-500" title="Tersedia penyewaan tenda dan perlengkapan lainnya">
                                    <i class="fas fa-tent text-[10px]"></i>
                                    <span class="text-[9px] font-black uppercase tracking-[0.2em]">Sewa Alat</span>
                                </div>
                            </div>

                            {{-- Nama Area --}}
                            <h3 class="text-2xl font-black text-slate-900 mb-3 tracking-tight group-hover:text-emerald-500 transition-colors line-clamp-1 italic uppercase">
                                {{ $site->name }}
                            </h3>

                            {{-- Deskripsi --}}
                            <p class="text-slate-400 text-sm font-medium leading-relaxed line-clamp-2 mb-8 italic">
                                {{ $site->description ?? 'Nikmati pengalaman berkemah tak terlupakan di ' . $site->name . ' bersama Skyline Grounds.' }}
                            </p>
                        </div>
                        
                        {{-- Tombol CTA --}}
                        <a href="{{ route('bookings.detail', $site->slug) }}" class="w-full bg-slate-900 hover:bg-emerald-500 text-white rounded-2xl h-14 font-black text-[10px] uppercase tracking-[0.2em] shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer no-underline italic">
                            LIHAT DETAIL SPOT <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @empty
                {{-- EMPTY STATE --}}
                <div class="col-span-full text-center py-24 bg-white rounded-[3rem] shadow-sm border-2 border-dashed border-slate-200">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-300 mb-6 mx-auto">
                        <i class="fas fa-campground text-3xl"></i>
                    </div>
                    <p class="text-slate-400 font-black italic text-lg uppercase tracking-widest">Belum ada lokasi camping tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection