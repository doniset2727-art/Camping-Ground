@extends('layouts.user.user')

@section('title', 'Atur Ulang Password - Skyline Grounds')

@section('content')
<div class="min-h-[85vh] flex flex-col items-center justify-center bg-slate-50 px-4 py-12 pt-24">
    <div class="max-w-md w-full bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 relative z-10 transition-all">
        
        {{-- Header Judul --}}
        <div class="text-center mb-8">
            <h2 class="text-4xl font-black text-slate-900 tracking-tighter leading-tight italic uppercase">
                Sandi <span class="text-emerald-500">Baru.</span>
            </h2>
            <p class="mt-3 text-slate-500 font-medium text-sm leading-relaxed">
                Silakan buat password baru yang kuat untuk mengamankan akunmu.
            </p>
        </div>

        {{-- AREA NOTIFIKASI (FEEDBACK ALERTS) --}}

        {{-- 1. Notifikasi Error Validasi Global --}}
        @if ($errors->any())
            <div class="alert shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-rose-500 border-none flex items-center gap-3 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm leading-normal">{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- 2. Flash Message Error Sistem Umum (Jaring Pengaman) --}}
        @if (session('error'))
            <div class="alert shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-rose-500 border-none flex items-center gap-3 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm leading-snug">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Form Pembaruan Password --}}
        <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
            @csrf
            
            {{-- Token Rahasia & Email (Hidden tapi Wajib untuk Validasi Laravel) --}}
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

            {{-- Input Password Baru --}}
            <div class="form-control">
                <label class="label py-1 mb-1">
                    <span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Password Baru</span>
                </label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-slate-400 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input type="password" id="password" name="password" required placeholder="••••••••"
                           class="w-full h-14 pl-12 pr-12 rounded-2xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all">
                    
                    <button type="button" onclick="togglePassword('password', 'eye-icon')" class="absolute right-4 text-slate-400 hover:text-emerald-500 transition-colors cursor-pointer border-none bg-transparent">
                        <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Input Konfirmasi Password Baru --}}
            <div class="form-control">
                <label class="label py-1 mb-1">
                    <span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Konfirmasi Password Baru</span>
                </label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-slate-400 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="••••••••"
                           class="w-full h-14 pl-12 pr-12 rounded-2xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all">
                    
                    <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-conf')" class="absolute right-4 text-slate-400 hover:text-emerald-500 transition-colors cursor-pointer border-none bg-transparent">
                        <svg id="eye-icon-conf" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Tombol Submit --}}
            <button type="submit" class="w-full rounded-2xl h-14 text-lg font-black text-white bg-emerald-600 shadow-xl shadow-emerald-600/20 border-none hover:bg-emerald-500 hover:scale-[1.02] active:scale-95 transition-all mt-4 cursor-pointer uppercase tracking-widest">
                PERBARUI PASSWORD
            </button>
        </form>
    </div>
</div>

<script>
    /**
     * Helper Interaktif (Best Practice): Mengubah type input dan warna class icon
     */
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (input.type === "password") {
            input.type = "text";
            icon.classList.add('text-emerald-500');
            icon.classList.remove('text-slate-400');
        } else {
            input.type = "password";
            icon.classList.remove('text-emerald-500');
            icon.classList.add('text-slate-400');
        }
    }
</script>
@endsection