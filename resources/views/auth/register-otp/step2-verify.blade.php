@extends('layouts.user.user')

@section('title', 'Masukkan Kode OTP - Skyline Grounds')

@section('content')
<div class="min-h-[85vh] flex flex-col items-center justify-center bg-slate-50 px-4 py-12 pt-24">
    <div class="max-w-md w-full bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 relative z-10 transition-all">
        
        {{-- Progress Bar Langkah Pendaftaran --}}
        <div class="flex justify-between items-center mb-8 px-4">
            <div class="flex flex-col items-center">
                <span class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center font-black text-sm shadow-md shadow-emerald-500/30">✓</span>
                <span class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-widest">Email</span>
            </div>
            <div class="flex-grow border-t-2 border-dashed border-emerald-500 mx-2 mb-4"></div>
            <div class="flex flex-col items-center">
                <span class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center font-black text-sm shadow-md shadow-emerald-500/30 animate-pulse">2</span>
                <span class="text-[10px] text-emerald-600 font-black mt-1 uppercase tracking-widest">OTP</span>
            </div>
            <div class="flex-grow border-t-2 border-dashed border-slate-200 mx-2 mb-4"></div>
            <div class="flex flex-col items-center">
                <span class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center font-black text-sm">3</span>
                <span class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-widest">Data</span>
            </div>
        </div>

        {{-- Header Judul --}}
        <div class="text-center mb-8">
            <h2 class="text-4xl font-black text-slate-900 tracking-tighter leading-tight italic uppercase">
                Verifikasi <span class="text-emerald-500">OTP.</span>
            </h2>
            <p class="mt-3 text-slate-500 font-medium text-sm leading-relaxed">
                Kami telah mendaratkan 6 digit kode rahasia ke email <span class="text-slate-900 font-bold italic">{{ session('register_email') }}</span>. Silakan periksa inbox atau folder spam kamu.
            </p>
        </div>

        {{-- AREA NOTIFIKASI (FEEDBACK ALERTS) --}}

        {{-- 1. Notifikasi Sukses --}}
        @if (session('success'))
            <div class="alert shadow-sm mb-6 rounded-xl text-white font-bold py-2 px-4 bg-emerald-500 border-none text-xs flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- 2. Alert Error Validasi Global --}}
        @if ($errors->any())
            <div class="alert shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-rose-500 border-none flex items-center gap-3 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm">{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- 3. Alert Error Session --}}
        @if (session('error'))
            <div class="alert shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-rose-500 border-none flex items-center gap-3 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Form Pengecekan OTP --}}
        <form action="{{ route('register.otp.verify') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="form-control w-full">
                <label class="label py-1 mb-1 text-center flex justify-center">
                    <span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">6 Digit Angka OTP</span>
                </label>
                <div class="relative flex items-center justify-center">
                    <div class="absolute left-6 text-slate-400 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input type="text" id="otp_code" name="otp_code" maxlength="6" inputmode="numeric" pattern="[0-9]*" required autocomplete="off"
                           oninput="this.value = this.value.replace(/[^0-9]/g, ''); handleTracking(this);"
                           class="w-full h-16 pl-14 pr-4 rounded-2xl border-2 border-slate-200 bg-slate-50/50 focus:bg-emerald-50 focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/20 text-center font-black text-3xl text-emerald-700 transition-all shadow-inner" 
                           placeholder="000000">
                </div>
            </div>

            {{-- Tombol Verifikasi --}}
            <button type="submit" class="w-full rounded-2xl h-14 text-lg font-black text-white bg-emerald-600 shadow-xl shadow-emerald-600/20 border-none hover:bg-emerald-500 hover:scale-[1.02] active:scale-95 transition-all mt-2 cursor-pointer">
                VERIFIKASI KODE
            </button>
        </form>

        {{-- Alur Kirim Ulang OTP Jika Belum Masuk --}}
        <div class="mt-8 text-center border-t border-slate-100 pt-6">
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                Tidak menerima kode OTP? 
            </p>
            <form action="{{ route('register.otp.send') }}" method="POST" class="mt-3">
                @csrf
                <input type="hidden" name="email" value="{{ session('register_email') }}">
                <button type="submit" class="text-xs font-black text-emerald-600 hover:text-emerald-500 hover:underline transition-colors focus:outline-none bg-transparent border-none cursor-pointer">
                    Kirim Ulang Kode Baru
                </button>
            </form>
        </div>

    </div>
</div>

<script>
    /**
     * Memastikan spasi jarak antar-angka (letter-spacing) melebar seiring bertambahnya teks 
     */
    function handleTracking(input) {
        if (input.value.length > 0) {
            input.classList.add('tracking-[10px]');
        } else {
            input.classList.remove('tracking-[10px]');
        }
    }
</script>
@endsection