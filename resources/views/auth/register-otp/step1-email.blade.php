@extends('layouts.user.user')

@section('title', 'Daftar - Verifikasi Email - Skyline Grounds')

@section('content')
<div class="min-h-[85vh] flex flex-col items-center justify-center bg-slate-50 px-4 py-12 pt-24">
    <div class="max-w-md w-full bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 relative z-10 transition-all">
        
        {{-- Progress Bar Langkah Pendaftaran --}}
        <div class="flex justify-between items-center mb-8 px-4">
            <div class="flex flex-col items-center">
                <span class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center font-black text-sm shadow-md shadow-emerald-500/30">1</span>
                <span class="text-[10px] text-emerald-600 font-black mt-1 uppercase tracking-widest">Email</span>
            </div>
            <div class="flex-grow border-t-2 border-dashed border-slate-200 mx-2 mb-4"></div>
            <div class="flex flex-col items-center">
                <span class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center font-black text-sm">2</span>
                <span class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-widest">OTP</span>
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
                Langkah <span class="text-emerald-500">Awal.</span>
            </h2>
            <p class="mt-3 text-slate-500 font-medium text-sm leading-relaxed">
                Masukkan email aktif kamu. Kami akan mengirimkan 6 digit kode OTP.
            </p>
        </div>

        {{-- AREA NOTIFIKASI (FEEDBACK ALERTS) --}}
        
        {{-- 1. Alert Error Validasi Global --}}
        @if ($errors->any())
            <div class="alert shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-rose-500 border-none flex items-center gap-3 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm">{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- 2. Alert Success Session --}}
        @if (session('success'))
            <div class="alert shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-emerald-500 border-none flex items-center gap-3 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm">{{ session('success') }}</span>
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

        {{-- Form Pengiriman OTP --}}
        <form action="{{ route('register.otp.send') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="form-control w-full">
                <label class="label py-1 mb-1">
                    <span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Alamat Email</span>
                </label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-slate-400 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" required 
                           class="w-full h-14 pl-12 pr-4 rounded-2xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all" 
                           placeholder="penjelajah@gmail.com">
                </div>
            </div>

            {{-- Tombol Submit --}}
            <button type="submit" class="w-full rounded-2xl h-14 text-lg font-black text-white bg-emerald-600 shadow-xl shadow-emerald-600/20 border-none hover:bg-emerald-500 hover:scale-[1.02] active:scale-95 transition-all mt-2 cursor-pointer">
                KIRIM KODE OTP
            </button>
        </form>

        {{-- INTEGRASI: Garis Pembatas ke Google OAuth Cepat --}}
        <div class="relative flex py-2 items-center my-6">
            <div class="flex-grow border-t border-slate-200"></div>
            <span class="flex-shrink mx-4 text-slate-400 text-[10px] font-black uppercase tracking-widest">atau bypass via</span>
            <div class="flex-grow border-t border-slate-200"></div>
        </div>

        {{-- Google SSO tetap kita sediakan sebagai jalur pendaftaran kilat bypass OTP --}}
        <a href="{{ route('auth.google') }}" class="flex items-center justify-center gap-3 w-full h-14 bg-white border-2 border-slate-100 rounded-2xl font-black text-xs text-slate-700 hover:bg-slate-50 hover:border-slate-200 shadow-sm hover:shadow-md transition-all active:scale-95 no-underline">
            <svg class="h-5 w-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.53 12 5.38z" fill="#EA4335"/>
            </svg>
            Sign up with Google
        </a>

        {{-- Footer Link --}}
        <div class="mt-8 text-center">
            <p class="text-xs text-slate-500 font-bold uppercase tracking-wider">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-emerald-600 font-black hover:text-emerald-500 transition-colors no-underline">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</div>
@endsection