@extends('layouts.user.user')

@section('title', 'Lupa Password - CampIn')

@section('content')
<div class="min-h-[80vh] flex flex-col items-center justify-center bg-gray-50 px-4 py-12">
    <div class="max-w-md w-full bg-white p-10 rounded-[2.5rem] shadow-2xl border border-gray-100 relative z-10">
        
        {{-- Header Judul --}}
        <div class="text-center mb-8">
            <h2 class="text-4xl font-black text-neutral tracking-tighter leading-tight italic">
                Pulihkan <span class="text-success">Akses.</span>
            </h2>
            <p class="mt-3 text-gray-400 font-medium">
                Masukkan email kamu untuk menerima link reset password.
            </p>
        </div>

        {{-- AREA NOTIFIKASI (FEEDBACK ALERTS) --}}

        {{-- Flash Message Sukses Pengiriman Link --}}
        @if (session('status'))
            <div class="alert alert-success shadow-sm mb-6 rounded-2xl text-white font-bold animate-bounce py-3 border-none bg-success">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm leading-snug">{{ session('status') }}</span>
                </div>
            </div>
        @endif

        {{-- Flash Message Error Sistem Umum (Jaring Pengaman) --}}
        @if (session('error'))
            <div class="alert alert-error shadow-sm mb-6 rounded-2xl text-white font-bold py-3 border-none bg-error">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm leading-snug">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{-- Form Permintaan Tautan Reset --}}
        <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="form-control w-full">
                <label class="label py-1">
                    <span class="label-text font-black text-[10px] text-gray-400 uppercase tracking-widest">Email Terdaftar</span>
                </label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-gray-400 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" required 
                           class="input input-bordered w-full h-14 pl-12 rounded-2xl focus:outline-success border-gray-200 font-medium transition-all focus:shadow-md" 
                           placeholder="doni@campin.id">
                </div>
                
                {{-- Error Handle Khusus Input Email --}}
                @error('email')
                    <div class="alert alert-error shadow-sm mt-3 rounded-xl text-white font-bold py-2 px-4 bg-error border-none text-xs">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="leading-normal">{{ $message }}</span>
                        </div>
                    </div>
                @enderror
            </div>

            {{-- Tombol Eksekusi --}}
            <button type="submit" class="btn btn-success btn-block rounded-2xl h-14 text-lg font-black text-white shadow-lg shadow-success/30 border-none hover:scale-[1.02] active:scale-95 transition-all mt-2">
                KIRIM LINK RESET
            </button>
        </form>

        {{-- Alur Navigasi Balik --}}
        <div class="mt-8 text-center">
            <a href="{{ route('login') }}" class="text-sm font-black text-success hover:underline">
                &larr; Kembali ke Login
            </a>
        </div>
    </div>
</div>
@endsection