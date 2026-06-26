@extends('layouts.user.user')

@section('title', $site->name . ' - Skyline Grounds.')

@section('content')

{{-- REVISI CDN: Menggunakan versi stabil dengan kompatibilitas dropdown tinggi --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<style>
    /*FIX DESIGN: Memaksa Dropdown Bendera & Kode Negara Muncul Sempurna*/
    .iti { width: 100% !important; display: block !important; }
    .iti input { padding-left: 90px !important; }
    .iti__country-list { 
        background-color: #ffffff !important; 
        color: #0f172a !important;
        border-radius: 1.5rem !important;
        padding: 0.6rem !important;
        border: 1px solid #e2e8f0 !important;
        z-index: 9999 !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4) !important;
        max-height: 200px !important;
    }
    .iti__country-name, .iti__dial-code { 
        color: #0f172a !important; 
        font-weight: 700 !important;
        font-size: 13px !important;
    }
    .iti__country { 
        padding: 0.6rem 0.8rem !important; 
        border-radius: 0.75rem !important; 
        transition: all 0.2s ease;
    }
    .iti__country:hover { background-color: #f1f5f9 !important; }
    .iti__selected-dial-code {
        color: #ffffff !important;
        font-weight: 800 !important;
        font-size: 14px !important;
        margin-left: 4px !important;
    }
    .iti__selected-flag { padding-left: 1rem !important; }

    /* Custom Scrollbar untuk Daftar Sewa Alat */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.05); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(16, 185, 129, 0.5); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(16, 185, 129, 1); }
</style>

<nav class="fixed top-0 inset-x-0 z-[100] bg-slate-900 shadow-xl border-b border-white/5 py-4 px-6 md:px-12" id="mainNavbar">
    <div class="max-w-[100%] mx-auto flex items-center justify-between">
        <div class="flex-none">
            <a href="{{ route('home') }}" class="group flex items-center gap-4">
                <div class="bg-emerald-500 p-2.5 rounded-xl shadow-lg group-hover:rotate-6 transition-transform">
                    <i class="fas fa-mountain text-white text-sm"></i>
                </div>
                <span class="text-xl font-black italic uppercase tracking-tighter text-white">
                    Skyline <span class="text-emerald-400">Grounds.</span>
                </span>
            </a>
        </div>

        <div class="flex-none flex items-center gap-8">
            <ul class="hidden md:flex items-center gap-8 font-black text-[11px] uppercase tracking-[0.2em] text-white/90 italic">
                <li><a href="{{ url('/') }}#home" class="hover:text-emerald-400 transition-all">Home</a></li>
                <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 transition-all">Destinasi</a></li>
                @auth
                <li><a href="{{ route('bookings.history') }}" class="hover:text-emerald-400 transition-all">Riwayat</a></li>
                @endauth
            </ul>

            <div class="h-8 w-[1px] bg-white/20 hidden md:block"></div>
            @auth
                <div class="dropdown dropdown-end">
                    <label tabindex="0" class="btn btn-ghost btn-circle avatar border-2 border-white/10 hover:border-emerald-400 transition-all p-0.5 bg-white/5">
                        <div class="w-10 rounded-full bg-slate-700 text-white flex items-center justify-center">
                            @if(auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar_url }}" alt="Profile" class="rounded-full w-full h-full object-cover">
                            @else
                                <span class="text-xs font-black not-italic">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                            @endif
                        </div>
                    </label>

                    <ul tabindex="0" class="dropdown-content z-[110] menu p-4 shadow-2xl bg-white rounded-[2.5rem] w-72 mt-6 border border-slate-100 animate-in fade-in slide-in-from-top-4">
                        <div class="px-6 py-5 mb-4 bg-slate-50 rounded-[2rem]">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Authenticated Explorer</p>
                            <p class="font-black text-slate-900 truncate text-base italic">{{ auth()->user()->name }}</p>
                        </div>
                        <li><a href="{{ route('profile.edit') }}" class="py-4 font-bold text-slate-600 px-6 italic">Profil Saya</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                                @csrf
                                <button type="submit" class="w-full text-left py-4 px-6 font-black text-rose-500 italic border-none bg-transparent cursor-pointer">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </div>
</nav>

<div class="min-h-screen bg-slate-50/50 pt-32 pb-20 px-6 md:px-12">
    <div class="max-w-7xl mx-auto">
        <div class="mb-12">
            <a href="{{ url('/') }}#explore" class="group inline-flex items-center gap-4 text-slate-400 hover:text-emerald-600 transition-all font-black uppercase text-[10px] tracking-[0.2em] italic">
                <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-slate-100 flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-500">
                    <i class="fas fa-th-large text-xs"></i>
                </div>
                Kembali ke Destinasi
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            {{-- BAGIAN KIRI: FOTO & DETAIL --}}
            <div class="lg:col-span-8">
                <div class="relative aspect-video rounded-[3rem] overflow-hidden shadow-2xl shadow-slate-200/60 mb-12 group bg-slate-800 border border-slate-200">
                    <img src="{{ $site->image_url }}"
                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-[3000ms]"
                         alt="{{ $site->name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-8 left-8 flex items-center gap-3">
                        <span class="{{ $site->category == 'Explore Slots' ? 'bg-amber-500' : ($site->category == 'Open Space' ? 'bg-sky-500' : 'bg-emerald-500') }} text-white px-5 py-2 rounded-xl font-black uppercase text-[9px] tracking-[0.3em] shadow-lg italic">
                            {{ $site->category }} Experience
                        </span>
                    </div>
                </div>

                <div class="space-y-10">
                    <div class="border-b border-slate-200 pb-8 flex justify-between items-start">
                        <div>
                            <h1 class="text-4xl md:text-5xl font-black italic text-slate-900 tracking-tighter uppercase leading-tight">{{ $site->name }}</h1>
                            <p class="text-emerald-600 font-bold text-xs tracking-[0.2em] uppercase mt-2 italic">
                                {{ $site->category == 'Explore Slots' ? 'Hidden Gem & Authentic Discovery' : ($site->category == 'Open Space' ? 'Freedom & Nature Immersion' : 'Exclusive Skyline Experience') }}
                            </p>
                        </div>
                        
                        @if($site->avg_rating > 0)
                        <div class="bg-amber-500 text-white px-4 py-2 rounded-2xl flex items-center gap-2 shadow-lg">
                            <i class="fas fa-star text-sm"></i>
                            <span class="font-black text-lg">{{ $site->avg_rating }}</span>
                        </div>
                        @endif
                    </div>

                    @if($site->category == 'Explore Slots')
                    <div class="p-8 bg-amber-50 rounded-[2.5rem] border border-amber-100 flex flex-col md:flex-row gap-6 items-center animate-in fade-in slide-in-from-left-4">
                        <div class="w-16 h-16 shrink-0 rounded-2xl bg-white shadow-sm flex items-center justify-center text-amber-500 text-2xl">
                            <i class="fa-solid fa-person-hiking"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-black uppercase tracking-widest text-amber-900 mb-1">Informasi Jelajah Penting</h4>
                            <p class="text-xs font-bold text-amber-700/70 leading-relaxed italic">
                                Area ini merupakan lokasi tersembunyi. Dibutuhkan trekking ringan sekitar 5-10 menit untuk mencapai lokasi. Porter kami siap menunggu dan membantu perlengkapan Anda di meeting point.
                            </p>
                        </div>
                    </div>
                    @endif

                    <div class="prose prose-slate max-w-none">
                        <h3 class="text-lg font-black italic text-slate-900 uppercase tracking-tighter mb-4">Space Overview</h3>
                        <p class="text-slate-500 font-medium leading-relaxed italic text-lg">
                            {{ $site->description ?? 'Nikmati harmoni alam di ' . $site->name . '. Destinasi terbaik untuk melepas penat dengan fasilitas premium.' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="flex items-center gap-4 p-5 rounded-[1.5rem] border border-white bg-white shadow-sm">
                            <i class="fa-solid fa-mountain-sun text-emerald-500 text-xs"></i>
                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-600">Premium View</span>
                        </div>
                        <div class="flex items-center gap-4 p-5 rounded-[1.5rem] border border-white bg-white shadow-sm">
                            <i class="fa-solid fa-bolt text-emerald-500 text-xs"></i>
                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-600">Electricity</span>
                        </div>
                        <div class="flex items-center gap-4 p-5 rounded-[1.5rem] border border-white bg-white shadow-sm">
                            <i class="fa-solid fa-tent text-emerald-500 text-xs"></i>
                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-600">{{ $site->category == 'Open Space' ? 'Camper Area' : 'Private Slot' }}</span>
                        </div>
                        <div class="flex items-center gap-4 p-5 rounded-[1.5rem] border border-white bg-white shadow-sm">
                            <i class="fa-solid fa-fire text-emerald-500 text-xs"></i>
                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-600">Campfire Pit</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BAGIAN KANAN: FORM RESERVASI SIDEBAR PANEL --}}
            <div class="lg:col-span-4">
                <div class="sticky top-32">
                    <div class="bg-slate-900 p-10 rounded-[3.5rem] shadow-2xl text-white border border-white/5 relative overflow-hidden">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl"></div>
                        <h3 class="text-2xl font-black mb-8 italic uppercase tracking-tighter">Reservasi <span class="text-emerald-400">Slot.</span></h3>

                        @if (session('error'))
                            <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 rounded-2xl flex items-start gap-3">
                                <i class="fas fa-exclamation-triangle text-rose-500 mt-0.5"></i>
                                <p class="text-xs font-bold text-rose-200">{{ session('error') }}</p>
                            </div>
                        @endif

                        <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                            @csrf
                            <input type="hidden" name="camping_ground_id" value="{{ $site->id }}">
                            <input type="hidden" name="total_price" id="total_price_hidden" value="0">
                            <input type="hidden" name="full_phone" id="full_phone">

                            {{-- ========================================== --}}
                            {{-- STEP 1: FORM LAHAN & JADWAL                --}}
                            {{-- ========================================== --}}
                            <div id="step-1-lahan" class="space-y-6 transition-all duration-500">
                                <div class="grid grid-cols-1 gap-5">
                                    {{-- Tanggal Check-In --}}
                                    <div class="space-y-3">
                                        <div class="flex justify-between items-end ml-2 mr-1">
                                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40">Jadwal Tiba (Check-In)</label>
                                            @if($site->category == 'Open Space')
                                                <span class="text-[9px] font-black text-sky-400 bg-sky-400/10 px-2 py-1 rounded-md uppercase tracking-widest italic">Waktu Fleksibel</span>
                                            @else
                                                <span class="text-[9px] font-black text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded-md uppercase tracking-widest italic">Mulai 14:00 WIB</span>
                                            @endif
                                        </div>
                                        @if($site->category == 'Open Space')
                                            <input type="datetime-local" name="check_in" id="check_in" min="{{ date('Y-m-d\TH:i') }}" value="{{ old('check_in') }}"
                                                class="w-full bg-white/5 border @error('check_in') border-rose-500 @else border-white/10 @enderror rounded-2xl px-5 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all" required>
                                        @else
                                            <input type="date" name="check_in" id="check_in" min="{{ date('Y-m-d') }}" value="{{ old('check_in') }}"
                                                class="w-full bg-white/5 border @error('check_in') border-rose-500 @else border-white/10 @enderror rounded-2xl px-5 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all" required>
                                        @endif
                                    </div>
                                    
                                    {{-- Tanggal Check-Out --}}
                                    <div class="space-y-3">
                                        <div class="flex justify-between items-end ml-2 mr-1">
                                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40">Jadwal Pulang (Check-Out)</label>
                                            @if($site->category == 'Open Space')
                                                <span class="text-[9px] font-black text-amber-400 bg-amber-400/10 px-2 py-1 rounded-md uppercase tracking-widest italic">Sistem 24 Jam</span>
                                            @else
                                                <span class="text-[9px] font-black text-rose-400 bg-rose-400/10 px-2 py-1 rounded-md uppercase tracking-widest italic">Maks 12:00 WIB</span>
                                            @endif
                                        </div>
                                        @if($site->category == 'Open Space')
                                            <input type="datetime-local" name="check_out" id="check_out" value="{{ old('check_out') }}"
                                                class="w-full bg-white/5 border @error('check_out') border-rose-500 @else border-white/10 @enderror rounded-2xl px-5 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all" required>
                                        @else
                                            <input type="date" name="check_out" id="check_out" value="{{ old('check_out') }}"
                                                class="w-full bg-white/5 border @error('check_out') border-rose-500 @else border-white/10 @enderror rounded-2xl px-5 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all" required>
                                        @endif
                                    </div>

                                    {{-- UI KETERSEDIAAN (AJAX) --}}
                                    <div id="availabilityBadgeContainer" class="hidden mt-2 mb-1 col-span-1">
                                        <div class="flex items-center gap-2 p-3 rounded-2xl transition-all border" id="availabilityBox">
                                            <i class="fas fa-info-circle text-lg" id="availabilityIcon"></i>
                                            <span class="text-xs font-black uppercase tracking-widest" id="availabilityText">Mengecek Kuota...</span>
                                        </div>
                                    </div>

                                    {{-- LOGIKA HIBRIDA: Lahan & Orang --}}
                                    @if($site->category == 'Open Space')
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="space-y-3">
                                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2 text-sky-400">Jml Area</label>
                                                <input type="number" name="slot_count" id="slot_count" min="1" value="{{ old('slot_count', 1) }}"
                                                       class="w-full bg-white/5 border @error('slot_count') border-rose-500 @else border-white/10 @enderror rounded-2xl px-4 py-4 text-sm font-bold text-white focus:outline-none focus:border-sky-500 transition-all" required>
                                            </div>
                                            <div class="space-y-3">
                                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2 text-emerald-400">Jml Orang</label>
                                                <input type="number" name="guest_count" id="guest_count" min="1" value="{{ old('guest_count', 1) }}"
                                                       class="w-full bg-white/5 border @error('guest_count') border-rose-500 @else border-white/10 @enderror rounded-2xl px-4 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all" required>
                                            </div>
                                        </div>
                                    @else
                                        <input type="hidden" name="slot_count" id="slot_count" value="1">
                                        <div class="space-y-3">
                                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Jumlah Orang</label>
                                            <input type="number" name="guest_count" id="guest_count" max="{{ $site->capacity }}" min="1" value="{{ old('guest_count', 1) }}"
                                                   class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all"
                                                   placeholder="Maks {{ $site->capacity }} Orang" required>
                                        </div>
                                    @endif

                                    {{-- Kontak WA & Catatan --}}
                                    <div class="space-y-3 pt-2">
                                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">WhatsApp Kontak</label>
                                        @php
                                            $dbPhone = auth()->user()->phone ?? '';
                                            $sanitizedPhone = ($dbPhone === '-' || empty($dbPhone)) ? '' : $dbPhone;
                                        @endphp
                                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $sanitizedPhone) }}"
                                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all placeholder:text-white/20"
                                               required>
                                    </div>

                                    <div class="space-y-3">
                                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Catatan (Opsional)</label>
                                        <textarea name="note" rows="2"
                                                  class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all placeholder:text-white/20"
                                                  placeholder="{{ $site->category == 'Explore Slots' ? 'Contoh: Tolong dirapihkan sebelum check-in' : 'Contoh: Semoga Bersih....' }}">{{ old('note') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            {{-- ========================================== --}}
                            {{-- STEP 2: FORM SEWA ALAT (MULTI-STEP)        --}}
                            {{-- ========================================== --}}
                            @if($site->category == 'Open Space' && isset($equipments) && $equipments->count() > 0)
                                <div id="step-2-alat" class="hidden space-y-6 pt-4 animate-in fade-in slide-in-from-right-4 transition-all duration-500">
                                    <div class="space-y-1 mb-4">
                                        <h4 class="text-sm font-black text-white italic uppercase tracking-wider"><i class="fas fa-campground text-emerald-400 mr-2"></i>Sewa Perlengkapan</h4>
                                        <p class="text-[10px] text-white/50">Sewa alat bersifat opsional. Tambahkan jika kamu butuh, atau lewati jika membawa sendiri.</p>
                                    </div>
                                    
                                    <div class="space-y-2 max-h-[350px] overflow-y-auto pr-2 custom-scrollbar">
                                        @foreach($equipments as $item)
                                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-white/5 border border-white/10 hover:border-emerald-500/30 transition-all">
                                            <div class="flex-1 pr-3">
                                                <h4 class="text-xs font-bold text-white">{{ $item->name }}</h4>
                                                <p class="text-sm font-bold text-emerald-400">
                                                    Rp {{ number_format($item->price, 0, ',', '.') }} <span class="text-[10px] text-white/50 font-normal italic">/ malam</span>
                                                </p>
                                                <p class="text-[9px] text-white/30 font-bold mt-1">Stok: <span class="text-amber-400">{{ $item->stock }}</span></p>
                                            </div>
                                            <div class="flex items-center gap-1.5 bg-slate-800 rounded-xl p-1 border border-white/5">
                                                <button type="button" class="btn-minus w-7 h-7 flex items-center justify-center rounded-lg bg-white/5 text-white hover:bg-rose-500 transition-all text-xs" data-id="{{ $item->id }}">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                
                                                {{-- TAMBAHKAN data-name DI SINI --}}
                                                <input type="number" 
                                                    name="equipments[{{ $item->id }}]" 
                                                    id="eq_{{ $item->id }}" 
                                                    value="0" 
                                                    min="0" 
                                                    max="{{ $item->stock }}" 
                                                    class="equipment-qty w-7 text-center bg-transparent text-xs font-black text-white border-none focus:ring-0 p-0" 
                                                    data-price="{{ $item->price }}" 
                                                    data-name="{{ $item->name }}" {{-- INI ATRIBUT BARUNYA --}}
                                                    readonly>
                                        
                                                <button type="button" class="btn-plus w-7 h-7 flex items-center justify-center rounded-lg bg-white/5 text-white hover:bg-emerald-500 transition-all text-xs" data-id="{{ $item->id }}" data-max="{{ $item->stock }}">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- ========================================== --}}
                            {{-- BAGIAN BAWAH: TOTAL BIAYA & TOMBOL AKSI    --}}
                            {{-- ========================================== --}}
                            <div class="pt-8 mt-6 border-t border-white/10">
                                
                                {{-- RINGKASAN PESANAN (INSERT DI SINI) --}}
                                <div class="mt-2 mb-6 p-5 bg-white/5 rounded-2xl border border-white/10 space-y-3">
                                    <p class="text-[10px] font-black uppercase tracking-widest text-white/40 mb-2 italic">Ringkasan Pesanan:</p>
                                    <div id="summary-container" class="space-y-2 text-xs text-white/70 font-medium">
                                        <div class="flex justify-between">
                                            <span>Durasi:</span>
                                            <span id="summary-days" class="font-bold text-emerald-400">-</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Total Alat:</span>
                                            <span id="summary-equipments" class="font-bold text-white">-</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- TOTAL BIAYA --}}
                                <div class="flex justify-between items-end mb-8">
                                    <div>
                                        <p class="text-[10px] font-black text-white/40 uppercase tracking-widest italic leading-none mb-1">Total Biaya</p>
                                        <p class="text-[9px] text-white/20 italic tracking-tight">*Estimasi belum termasuk pajak</p>
                                    </div>
                                    <span class="text-2xl font-black italic text-emerald-400" id="totalDisplay">Rp 0</span>
                                </div>

                                {{-- ACTION BUTTONS STEP 1 --}}
                                <div id="action-step-1">
                                    @if($site->category == 'Open Space' && isset($equipments) && $equipments->count() > 0)
                                        <button type="button" onclick="goToStep2()" id="btnNextStep" class="w-full bg-sky-500 hover:bg-sky-400 text-white py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.3em] shadow-xl shadow-sky-500/20 transition-all italic active:scale-95 border-none cursor-pointer">
                                            LANJUT PILIH ALAT &rarr;
                                        </button>
                                    @else
                                        <button type="submit" id="btnSubmitBooking" class="w-full bg-emerald-500 hover:bg-emerald-400 text-white py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.3em] shadow-xl shadow-emerald-500/20 transition-all italic active:scale-95 border-none cursor-pointer">
                                            AMANKAN SLOT INI
                                        </button>
                                    @endif
                                </div>

                                {{-- ACTION BUTTONS STEP 2 --}}
                                @if($site->category == 'Open Space' && isset($equipments) && $equipments->count() > 0)
                                <div id="action-step-2" class="hidden gap-3">
                                    <button type="button" onclick="goToStep1()" class="w-1/3 bg-white/5 hover:bg-white/10 border border-white/10 text-white py-5 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] transition-all italic active:scale-95 cursor-pointer">
                                        &larr; KEMBALI
                                    </button>
                                    <button type="submit" id="btnSubmitBookingFinal" class="w-2/3 bg-emerald-500 hover:bg-emerald-400 text-white py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.3em] shadow-xl shadow-emerald-500/20 transition-all italic active:scale-95 border-none cursor-pointer">
                                        BAYAR SEKARANG
                                    </button>
                                </div>
                                @endif
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Variabel Fundamental (Termasuk Tiket)
    const pricePerNight = {{ $site->price_per_night ?? 0 }};
    const ticketPrice = {{ $site->ticket_price ?? 0 }};
    const category = '{{ $site->category }}';

    // 2. Deklarasi Elemen DOM
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const slotInput = document.getElementById('slot_count');
    const guestInput = document.getElementById('guest_count');
    const totalDisplay = document.getElementById('totalDisplay');
    const totalHidden = document.getElementById('total_price_hidden');

    // Mengambil semua kemungkinan tombol aksi
    const btnSubmit = document.getElementById('btnSubmitBooking');
    const btnNext = document.getElementById('btnNextStep');
    const btnFinal = document.getElementById('btnSubmitBookingFinal');

    // Helper Fungsi untuk mengontrol Status Tombol (Disabled/Enabled)
    function toggleSubmitButtons(isDisabled) {
        [btnSubmit, btnNext, btnFinal].forEach(btn => {
            if(btn) {
                btn.disabled = isDisabled;
                if(isDisabled) {
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        });
    }

    // 3. MULTI-STEP WIZARD LOGIC
    function goToStep2() {
        // Validasi Form Dasar sebelum lanjut
        if(!checkInInput.value || !checkOutInput.value) {
            alert('Peringatan: Jadwal Check-In dan Check-Out wajib diisi terlebih dahulu.');
            return;
        }
        
        const phone = document.getElementById('phone');
        if(phone && phone.value === '') {
            alert('Peringatan: Nomor WhatsApp kontak wajib diisi.');
            return;
        }

        if(btnNext && btnNext.disabled) {
            alert('Mohon tunggu, kuota lahan tidak tersedia atau sedang dalam pengecekan server.');
            return;
        }

        // Animasi transisi step
        document.getElementById('step-1-lahan').classList.add('hidden');
        document.getElementById('action-step-1').classList.add('hidden');

        document.getElementById('step-2-alat').classList.remove('hidden');
        
        const actionStep2 = document.getElementById('action-step-2');
        actionStep2.classList.remove('hidden');
        actionStep2.classList.add('flex'); // Paksa jadi flex box agar tombol sejajar
    }

    function goToStep1() {
        document.getElementById('step-2-alat').classList.add('hidden');
        
        const actionStep2 = document.getElementById('action-step-2');
        actionStep2.classList.add('hidden');
        actionStep2.classList.remove('flex');

        document.getElementById('step-1-lahan').classList.remove('hidden');
        document.getElementById('action-step-1').classList.remove('hidden');
    }

    // 4. Event Listener Perubahan Tanggal & Otomatisasi 24 Jam
    checkInInput.addEventListener('change', function() {
        if(!this.value) return;
        
        const checkInDate = new Date(this.value);
        const minCheckOut = new Date(checkInDate.getTime() + (24 * 60 * 60 * 1000));
        
        const yyyy = minCheckOut.getFullYear();
        const mm = String(minCheckOut.getMonth() + 1).padStart(2, '0');
        const dd = String(minCheckOut.getDate()).padStart(2, '0');

        if (category === 'Open Space') {
            const hh = String(minCheckOut.getHours()).padStart(2, '0');
            const mins = String(minCheckOut.getMinutes()).padStart(2, '0');
            const formattedDateTime = `${yyyy}-${mm}-${dd}T${hh}:${mins}`;
            
            checkOutInput.min = formattedDateTime;
            
            if (!checkOutInput.value || new Date(checkOutInput.value) <= checkInDate) {
                checkOutInput.value = formattedDateTime;
            }
        } else {
            const formattedDate = `${yyyy}-${mm}-${dd}`;
            checkOutInput.min = formattedDate;
            
            if (!checkOutInput.value || new Date(checkOutInput.value) <= checkInDate) {
                checkOutInput.value = formattedDate;
            }
        }
        
        calculateTotal();
    });

    checkOutInput.addEventListener('change', calculateTotal);

    // 5. Trigger kalkulasi ulang setiap input diubah
    if(slotInput) slotInput.addEventListener('input', calculateTotal);
    if(guestInput) {
        guestInput.addEventListener('input', function() {
            if(category !== 'Open Space' && this.max) {
                if(parseInt(this.value) > parseInt(this.max)) {
                    this.value = this.max;
                }
            }
            calculateTotal();
        });
    }

    // JAVASCRIPT UNTUK TOMBOL QTY SEWA ALAT
    document.querySelectorAll('.btn-plus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const max = parseInt(this.dataset.max);
            const input = document.getElementById('eq_' + id);
            let val = parseInt(input.value) || 0;
            
            if(val < max) {
                input.value = val + 1;
                calculateTotal(); // Update Total Biaya Otomatis
            }
        });
    });

    document.querySelectorAll('.btn-minus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const input = document.getElementById('eq_' + id);
            let val = parseInt(input.value) || 0;
            
            if(val > 0) {
                input.value = val - 1;
                calculateTotal(); // Update Total Biaya Otomatis
            }
        });
    });

    // 6. Fungsi Otak Kalkulasi Hibrida & Live Quota Check
    // =========================================================================
    // 1. FUNGSI UNTUK MENGUPDATE UI RINGKASAN PESANAN
    // =========================================================================
    function updateSummary() {
        if (!checkInInput.value || !checkOutInput.value) return;

        const checkIn = new Date(checkInInput.value);
        const checkOut = new Date(checkOutInput.value);
        
        // Cegah error jika tanggal check-out lebih kecil dari check-in
        if (checkOut <= checkIn) return;

        const diffTime = Math.abs(checkOut - checkIn);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) || 1;
        
        // Update teks Durasi
        const summaryDaysElement = document.getElementById('summary-days');
        if (summaryDaysElement) {
            summaryDaysElement.innerText = diffDays + ' Malam';
        }
        
        // Update teks Daftar Alat
        let equipmentSummary = [];
        document.querySelectorAll('.equipment-qty').forEach(input => {
            let qty = parseInt(input.value) || 0;
            if(qty > 0) {
                // Ambil nama alat dari elemen <h4> terdekat
                let name = input.dataset.name;
                equipmentSummary.push(`${name} x ${qty}`);
            }
        });
        
        const summaryEquipmentsElement = document.getElementById('summary-equipments');
        if (summaryEquipmentsElement) {
            summaryEquipmentsElement.innerText = equipmentSummary.length > 0 
                ? equipmentSummary.join(', ') 
                : 'Tidak ada alat';
        }
    }

    // =========================================================================
    // 2. FUNGSI UTAMA KALKULASI TOTAL BIAYA
    // =========================================================================
    async function calculateTotal() {
        const checkIn = new Date(checkInInput.value);
        const checkOut = new Date(checkOutInput.value);
        const slotCount = slotInput ? (parseInt(slotInput.value) || 1) : 1;
        const guestCount = guestInput ? (parseInt(guestInput.value) || 1) : 1;

        if (checkInInput.value && checkOutInput.value && checkOut > checkIn) {
            const diffTime = Math.abs(checkOut - checkIn);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) || 1;
            
            let total = 0;

            // RUMUS HIBRIDA (Sewa Lahan + Harga Tiket)
            if (category === 'Open Space') {
                const biayaLahan = diffDays * pricePerNight * slotCount;
                const biayaTiket = ticketPrice * guestCount;
                total = biayaLahan + biayaTiket;
            } else {
                total = diffDays * pricePerNight; 
            }

            // KALKULASI ALAT (Dikali diffDays agar hitungan per malam)
            let equipmentTotal = 0;
            document.querySelectorAll('.equipment-qty').forEach(input => {
                let qty = parseInt(input.value) || 0;
                let price = parseInt(input.dataset.price) || 0;
                equipmentTotal += (qty * price * diffDays);
            });
            
            total += equipmentTotal;
            
            totalDisplay.innerText = 'Rp ' + total.toLocaleString('id-ID');
            if(totalHidden) totalHidden.value = total;

            // ---> PEMANGGILAN PERTAMA (Setelah kalkulasi dasar selesai)
            updateSummary();

            // LIVE AVAILABILITY CHECK API
            const badgeContainer = document.getElementById('availabilityBadgeContainer');
            const box = document.getElementById('availabilityBox');
            const icon = document.getElementById('availabilityIcon');
            const text = document.getElementById('availabilityText');

            badgeContainer.classList.remove('hidden');
            text.innerText = 'Mengecek Ketersediaan...';
            box.className = 'flex items-center gap-2 p-3 rounded-2xl transition-all border border-slate-500/30 bg-slate-500/10 text-slate-300';
            
            // Disable tombol saat loading
            toggleSubmitButtons(true);

            try {
                const response = await fetch(`/api/check-availability?camping_ground_id={{ $site->id }}&check_in=${checkInInput.value}&check_out=${checkOutInput.value}`);
                const result = await response.json();

                if (result.available) {
                    if (category === 'Open Space' && slotInput) {
                        slotInput.max = result.sisa_kuota;
                        // Jika user input melebihi kuota yang tersisa, otomatis diturunkan
                        if (parseInt(slotInput.value) > result.sisa_kuota) {
                            slotInput.value = result.sisa_kuota;
                            const newBiayaLahan = diffDays * pricePerNight * parseInt(slotInput.value);
                            const newBiayaTiket = ticketPrice * guestCount;
                            total = newBiayaLahan + newBiayaTiket + equipmentTotal; 
                            totalDisplay.innerText = 'Rp ' + total.toLocaleString('id-ID');
                            if(totalHidden) totalHidden.value = total;
                            
                            // ---> PEMANGGILAN KEDUA (Jika harga berubah karena sisa kuota kurang)
                            updateSummary();
                        }
                    }

                    box.className = 'flex items-center gap-2 p-3 rounded-2xl transition-all border border-emerald-500/30 bg-emerald-500/10 text-emerald-400';
                    icon.className = 'fas fa-check-circle text-lg';
                    text.innerText = result.message;
                    
                    // Kuota aman, buka kembali tombol
                    toggleSubmitButtons(false);
                } else {
                    box.className = 'flex items-center gap-2 p-3 rounded-2xl transition-all border border-rose-500/30 bg-rose-500/10 text-rose-400';
                    icon.className = 'fas fa-times-circle text-lg';
                    text.innerText = result.message;
                    
                    toggleSubmitButtons(true);
                }
            } catch (error) {
                console.error("Gagal mengecek kuota:", error);
                text.innerText = 'Gagal mengecek kuota. Coba lagi.';
            }

        } else {
            // Jika tanggal tidak valid, reset semua harga dan ringkasan
            totalDisplay.innerText = 'Rp 0';
            if(totalHidden) totalHidden.value = 0;
            
            const badgeContainer = document.getElementById('availabilityBadgeContainer');
            if(badgeContainer) badgeContainer.classList.add('hidden');
            
            const summaryDaysElement = document.getElementById('summary-days');
            const summaryEquipmentsElement = document.getElementById('summary-equipments');
            if (summaryDaysElement) summaryDaysElement.innerText = '-';
            if (summaryEquipmentsElement) summaryEquipmentsElement.innerText = '-';
        }
    }

    // INITIALIZATION FOR INTL-TEL-INPUT & DOUBLE-SUBMIT PROTECTION
    document.addEventListener("DOMContentLoaded", function() {
        const phoneInput = document.querySelector("#phone");
        const bookingForm = document.getElementById("bookingForm");
        
        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "id",
            preferredCountries: ["id", "my", "sg", "jp", "us"],
            separateDialCode: true 
        });

        if(checkInInput.value && checkOutInput.value) calculateTotal();

        bookingForm.addEventListener('submit', function(e) {
            if (this.checkValidity()) {
                const cleanNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164).replace('+', '');
                document.getElementById('full_phone').value = cleanNumber;

                // Tangkap tombol mana yang men-trigger submit (bisa btnSubmit atau btnFinal)
                const submitTrigger = e.submitter || btnSubmit || btnFinal;
                
                if(submitTrigger) {
                    submitTrigger.disabled = true;
                    submitTrigger.innerHTML = '<i class="fas fa-spinner animate-spin mr-2"></i> MEMPROSES...';
                    submitTrigger.classList.add('opacity-70', 'cursor-not-allowed');
                }
            }
        });
    });
</script>
@endsection