@extends('layouts.user.user')

@section('title', 'Lupa Password - Skyline Grounds')

@section('content')
<div class="min-h-[85vh] flex flex-col items-center justify-center bg-slate-50 px-4 py-12 pt-24">
    <div class="max-w-md w-full bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 relative z-10">
        
        {{-- Header Judul --}}
        <div class="text-center mb-8">
            <h2 class="text-4xl font-black text-slate-900 tracking-tighter leading-tight italic uppercase">
                Pulihkan <span class="text-emerald-500">Akses.</span>
            </h2>
            <p class="mt-3 text-slate-500 font-medium text-sm leading-relaxed">
                Masukkan email kamu untuk menerima link reset password.
            </p>
        </div>

        {{-- AREA NOTIFIKASI (FEEDBACK ALERTS) --}}

        {{-- Flash Message Sukses Pengiriman Link --}}
        @if (session('status'))
            <div class="alert shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-emerald-500 border-none flex items-center gap-3 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm leading-snug">{{ session('status') }}</span>
            </div>
        @endif

        {{-- Flash Message Error Sistem Umum (Jaring Pengaman) --}}
        @if (session('error'))
            <div class="alert shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-rose-500 border-none flex items-center gap-3 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm leading-snug">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Form Permintaan Tautan Reset --}}
        <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="form-control w-full">
                <label class="label py-1 mb-1">
                    <span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Email Terdaftar</span>
                </label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-slate-400 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" required 
                           class="w-full h-14 pl-12 pr-4 rounded-2xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all" 
                           placeholder="penjelajah@skyline.id">
                </div>
                
                {{-- Error Handle Khusus Input Email --}}
                @error('email')
                    <div class="alert shadow-sm mt-3 rounded-xl text-white font-bold py-2 px-4 bg-rose-500 border-none text-xs flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="leading-normal">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            {{-- Tombol Eksekusi --}}
            <button type="submit" class="w-full rounded-2xl h-14 text-lg font-black text-white bg-emerald-600 shadow-xl shadow-emerald-600/20 border-none hover:bg-emerald-500 hover:scale-[1.02] active:scale-95 transition-all mt-2 cursor-pointer uppercase tracking-widest">
                KIRIM LINK RESET
            </button>
        </form>

        {{-- Alur Navigasi Balik --}}
        <div class="mt-8 text-center border-t border-slate-100 pt-6">
            <a href="{{ route('login') }}" class="text-xs font-black text-emerald-600 hover:text-emerald-500 tracking-wider uppercase transition-colors no-underline flex items-center justify-center gap-1">
                &larr; Kembali ke Login
            </a>
        </div>
    </div>
</div>
@endsection