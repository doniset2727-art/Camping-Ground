@extends('layouts.user.user')

@section('title', $site->name . ' - Skyline Grounds.')

@section('content')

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
                                <button type="submit" class="w-full text-left py-4 px-6 font-black text-rose-500 italic">Logout</button>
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

            <div class="lg:col-span-4">
                <div class="sticky top-32">
                    <div class="bg-slate-900 p-10 rounded-[3.5rem] shadow-2xl text-white border border-white/5 relative overflow-hidden">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl"></div>
                        <h3 class="text-2xl font-black mb-8 italic uppercase tracking-tighter">Reservasi <span class="text-emerald-400">Slot.</span></h3>

                        <form action="{{ route('bookings.store') }}" method="POST" class="space-y-6">
                            @csrf
                            <input type="hidden" name="camping_ground_id" value="{{ $site->id }}">
                            {{-- TAMBAHAN: Hidden input untuk menampung total harga --}}
                            <input type="hidden" name="total_price" id="total_price_hidden" value="0">

                            <div class="grid grid-cols-1 gap-5">
                                <div class="space-y-3">
                                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Check-In</label>
                                    <input type="date" name="check_in" id="check_in" min="{{ date('Y-m-d') }}"
                                           class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all" required>
                                </div>
                                <div class="space-y-3">
                                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Check-Out</label>
                                    <input type="date" name="check_out" id="check_out"
                                           class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all" required>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Jumlah Tamu</label>
                                <input type="number" name="guest_count" max="{{ $site->capacity }}" min="1"
                                       class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm font-bold text-white"
                                       placeholder="Maks {{ $site->capacity }} Orang" required>
                            </div>
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40 ml-2">Catatan Khusus</label>
                                <textarea name="note" rows="3"
                                          class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all placeholder:text-white/20"
                                          placeholder="{{ $site->category == 'Explore Slots' ? 'Contoh: Titip bawakan air mineral tambahan...' : 'Contoh: Request tenda dekat pohon...' }}"></textarea>
                            </div>
                            <div class="pt-8 mt-8 border-t border-white/10">
                                <div class="flex justify-between items-end mb-8">
                                    <div>
                                        <p class="text-[10px] font-black text-white/40 uppercase tracking-widest italic leading-none mb-1">Total Harga</p>
                                        <p class="text-[9px] text-white/20 italic tracking-tight">*Estimasi per malam</p>
                                    </div>
                                    <span class="text-2xl font-black italic text-emerald-400" id="totalDisplay">Rp 0</span>
                                </div>
                                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-400 text-white py-6 rounded-3xl font-black text-xs uppercase tracking-[0.3em] shadow-xl transition-all italic active:scale-95">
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
    const totalHidden = document.getElementById('total_price_hidden'); // Ambil input hidden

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
            
            // Update teks di layar
            totalDisplay.innerText = 'Rp ' + total.toLocaleString('id-ID');
            
            // UPDATE: Masukkan angka total ke hidden input supaya terkirim ke database
            totalHidden.value = total;
        } else {
            totalDisplay.innerText = 'Rp 0';
            totalHidden.value = 0;
        }
    }
</script>
@endsection