@extends('layouts.user.user')

@section('title', $site->name . ' - Skyline Grounds.')

@section('content')

{{-- REVISI CDN: Menggunakan versi stabil dengan kompatibilitas dropdown tinggi --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<style>
    /* =========================================================================
       FIX DESIGN: Memaksa Dropdown Bendera & Kode Negara Muncul Sempurna
       ========================================================================= */
    .iti { 
        width: 100% !important; 
        display: block !important;
    }
    .iti input {
        padding-left: 90px !important;
    }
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
    .iti__country:hover {
        background-color: #f1f5f9 !important;
    }
    .iti__selected-dial-code {
        color: #ffffff !important;
        font-weight: 800 !important;
        font-size: 14px !important;
        margin-left: 4px !important;
    }
    .iti__selected-flag {
        padding-left: 1rem !important;
    }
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
                            <span class="text-xs font-black not-italic">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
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
                    <img src="{{ asset('uploads/campsites/' . $site->image) }}"
                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-[3000ms]"
                         alt="{{ $site->name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-8 left-8">
                        <span class="{{ $site->category == 'Explore Slots' ? 'bg-amber-500' : 'bg-emerald-500' }} text-white px-5 py-2 rounded-xl font-black uppercase text-[9px] tracking-[0.3em] shadow-lg italic">
                            {{ $site->category }} Experience
                        </span>
                    </div>
                </div>

                <div class="space-y-10">
                    <div class="border-b border-slate-200 pb-8">
                        <h1 class="text-4xl md:text-5xl font-black italic text-slate-900 tracking-tighter uppercase leading-tight">{{ $site->name }}</h1>
                        <p class="text-emerald-600 font-bold text-xs tracking-[0.2em] uppercase mt-2 italic">
                            {{ $site->category == 'Explore Slots' ? 'Hidden Gem & Authentic Discovery' : 'Exclusive Skyline Experience' }}
                        </p>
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
                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-600">Private Slot</span>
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

                        {{-- NOTIFIKASI ERROR (JARING PENGAMAN) --}}
                        @if (session('error'))
                            <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 rounded-2xl flex items-start gap-3">
                                <i class="fas fa-exclamation-triangle text-rose-500 mt-0.5"></i>
                                <p class="text-xs font-bold text-rose-200">{{ session('error') }}</p>
                            </div>
                        @endif

                        <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm" class="space-y-6">
                            @csrf
                            <input type="hidden" name="camping_ground_id" value="{{ $site->id }}">
                            <input type="hidden" name="total_price" id="total_price_hidden" value="0">
                            
                            {{-- PENAMPUNG FORMAT INTERNASIONAL BERSIH UNTUK FONNTE --}}
                            <input type="hidden" name="full_phone" id="full_phone">

                            <div class="grid grid-cols-1 gap-5">
                                <div class="space-y-3">
                                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Check-In</label>
                                    <input type="date" name="check_in" id="check_in" min="{{ date('Y-m-d') }}" value="{{ old('check_in') }}"
                                           class="w-full bg-white/5 border @error('check_in') border-rose-500 @else border-white/10 @enderror rounded-2xl px-5 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all" required>
                                    @error('check_in')
                                        <p class="text-[10px] font-bold text-rose-400 ml-2"><i class="fas fa-info-circle mr-1"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="space-y-3">
                                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Check-Out</label>
                                    <input type="date" name="check_out" id="check_out" value="{{ old('check_out') }}"
                                           class="w-full bg-white/5 border @error('check_out') border-rose-500 @else border-white/10 @enderror rounded-2xl px-5 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all" required>
                                    @error('check_out')
                                        <p class="text-[10px] font-bold text-rose-400 ml-2"><i class="fas fa-info-circle mr-1"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Jumlah Tamu</label>
                                <input type="number" name="guest_count" max="{{ $site->capacity }}" min="1" value="{{ old('guest_count') }}"
                                       class="w-full bg-white/5 border @error('guest_count') border-rose-500 @else border-white/10 @enderror rounded-2xl px-6 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all"
                                       placeholder="Maks {{ $site->capacity }} Orang" required>
                                @error('guest_count')
                                    <p class="text-[10px] font-bold text-rose-400 ml-2"><i class="fas fa-info-circle mr-1"></i>{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- INTEGRASI INPUT KODE NEGARA INTERNASIONAL --}}
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Nomor WhatsApp (Aktif)</label>
                                
                                @php
                                    // FIX LOGIKA SANITASI: Hancurkan tanda minus '-' default bawaan akun google
                                    $dbPhone = auth()->user()->phone ?? '';
                                    $sanitizedPhone = ($dbPhone === '-' || empty($dbPhone)) ? '' : $dbPhone;
                                @endphp

                                <input type="tel" id="phone" name="phone" value="{{ old('phone', $sanitizedPhone) }}"
                                       class="w-full bg-white/5 border @error('full_phone') border-rose-500 @else border-white/10 @enderror rounded-2xl px-6 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all placeholder:text-white/20"
                                       required>
                                @error('full_phone')
                                    <p class="text-[10px] font-bold text-rose-400 ml-2"><i class="fas fa-info-circle mr-1"></i>{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Catatan Khusus</label>
                                <textarea name="note" rows="3"
                                          class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all placeholder:text-white/20"
                                          placeholder="{{ $site->category == 'Explore Slots' ? 'Contoh: Titip bawakan air mineral tambahan...' : 'Contoh: Request tenda dekat pohon...' }}">{{ old('note') }}</textarea>
                            </div>

                            <div class="pt-8 mt-8 border-t border-white/10">
                                <div class="flex justify-between items-end mb-8">
                                    <div>
                                        <p class="text-[10px] font-black text-white/40 uppercase tracking-widest italic leading-none mb-1">Total Harga</p>
                                        <p class="text-[9px] text-white/20 italic tracking-tight">*Estimasi per malam</p>
                                    </div>
                                    <span class="text-2xl font-black italic text-emerald-400" id="totalDisplay">Rp 0</span>
                                </div>
                                <button type="submit" id="btnSubmitBooking" class="w-full bg-emerald-500 hover:bg-emerald-400 text-white py-6 rounded-3xl font-black text-xs uppercase tracking-[0.3em] shadow-xl transition-all italic active:scale-95 border-none cursor-pointer">
                                    KONFIRMASI RESERVASI
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const pricePerNight = {{ $site->price_per_night }};
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const totalDisplay = document.getElementById('totalDisplay');
    const totalHidden = document.getElementById('total_price_hidden');

    checkInInput.addEventListener('change', function() {
        const checkInDate = new Date(this.value);
        const minCheckOut = new Date(checkInDate);
        minCheckOut.setDate(minCheckOut.getDate() + 1);
        const yyyy = minCheckOut.getFullYear();
        const mm = String(minCheckOut.getMonth() + 1).padStart(2, '0');
        const dd = String(minCheckOut.getDate()).padStart(2, '0');

        checkOutInput.min = `${yyyy}-${mm}-${dd}`;

        if (new Date(checkOutInput.value) <= checkInDate) {
            checkOutInput.value = `${yyyy}-${mm}-${dd}`;
        }
        calculateTotal();
    });

    checkOutInput.addEventListener('change', calculateTotal);

    function calculateTotal() {
        const checkIn = new Date(checkInInput.value);
        const checkOut = new Date(checkOutInput.value);

        if (checkIn && checkOut && checkOut > checkIn) {
            const diffTime = Math.abs(checkOut - checkIn);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            const total = diffDays * pricePerNight;
            
            totalDisplay.innerText = 'Rp ' + total.toLocaleString('id-ID');
            totalHidden.value = total;
        } else {
            totalDisplay.innerText = 'Rp 0';
            totalHidden.value = 0;
        }
    }

    // =========================================================================
    // FIX INITIALIZATION FOR INTL-TEL-INPUT & DOUBLE-SUBMIT PROTECTION
    // =========================================================================
    document.addEventListener("DOMContentLoaded", function() {
        const phoneInput = document.querySelector("#phone");
        const bookingForm = document.getElementById("bookingForm");
        
        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "id",
            preferredCountries: ["id", "my", "sg", "jp", "us"],
            separateDialCode: true // Ini yang memunculkan "+62" terpisah di samping bendera
        });

        // RE-CALCULATE ON LOAD (Jika ada old input)
        if(checkInInput.value && checkOutInput.value) calculateTotal();

        // Ambil nomor bersih internasional sebelum form dikirim ke controller & Cegah Double Submit
        bookingForm.addEventListener('submit', function(e) {
            if (this.checkValidity()) {
                const cleanNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164).replace('+', '');
                document.getElementById('full_phone').value = cleanNumber;

                const btn = document.getElementById('btnSubmitBooking');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner animate-spin mr-2"></i> MEMPROSES...';
                btn.classList.add('opacity-70', 'cursor-not-allowed');
            }
        });
    });
</script>
@endsection