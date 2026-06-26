@extends('layouts.user.user')

@section('title', 'Login - Skyline Grounds')

@section('content')
<div class="min-h-[85vh] flex flex-col items-center justify-center bg-slate-50 px-4 py-12 pt-24">
    
    <div class="max-w-md w-full bg-white p-10 rounded-[3rem] shadow-2xl shadow-slate-200/50 border border-slate-100 relative z-10 transition-all" id="loginCard">
        
        {{-- Header Judul --}}
        <div class="text-center mb-10">
            <h2 class="text-5xl font-black text-slate-900 tracking-tighter leading-none italic uppercase">
                Selamat <span class="text-emerald-500">Datang!</span>
            </h2>
            <p class="mt-4 text-slate-500 font-medium italic">Masuk untuk mulai petualanganmu.</p>
        </div>

        {{-- AREA NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-emerald-500 border-none flex items-center gap-3 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any() || session('error'))
            <div class="alert shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-rose-500 border-none flex items-center gap-3 px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm">{{ $errors->first() ?? session('error') }}</span>
            </div>
        @endif

        {{-- Form Login --}}
        <form action="{{ route('login') }}" method="POST" class="space-y-6" id="loginForm">
            @csrf
            
            <div class="form-control">
                <label class="label py-1 mb-1"><span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Email Address</span></label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="penjelajah@skyline.id" required
                        class="w-full h-14 pl-12 pr-4 rounded-2xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all">
                </div>
            </div>

            <div class="form-control">
                <label class="label py-1 mb-1"><span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Password</span></label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input type="password" id="login-pass" name="password" placeholder="••••••••" required
                        class="w-full h-14 pl-12 pr-12 rounded-2xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all">
                    
                    <button type="button" onclick="togglePass('login-pass', 'eye-icon')" class="absolute right-4 text-slate-400 hover:text-emerald-500 transition-colors cursor-pointer border-none bg-transparent">
                        <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between mt-2 px-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" id="remember" value="1" class="checkbox checkbox-sm checkbox-success rounded-md">
                    <span class="text-xs font-medium text-slate-500">Ingat Saya</span>
                </label>
            </div>

            <button type="submit" id="btnSubmit" class="w-full rounded-2xl h-14 text-white font-black text-lg bg-emerald-600 shadow-xl shadow-emerald-600/20 border-none hover:bg-emerald-500 hover:scale-[1.02] active:scale-95 transition-all mt-2 cursor-pointer tracking-widest uppercase">
                MASUK
            </button>
        </form>

        {{-- Social Login (Safe Fallback) --}}
        @if(Route::has('auth.google'))
            <div class="relative flex py-4 items-center my-4">
                <div class="flex-grow border-t border-slate-200"></div>
                <span class="flex-shrink mx-4 text-slate-400 text-[10px] font-black uppercase tracking-widest">atau masuk dengan</span>
                <div class="flex-grow border-t border-slate-200"></div>
            </div>

            <a href="{{ route('auth.google') }}" class="flex items-center justify-center gap-3 w-full h-14 bg-white border-2 border-slate-100 rounded-2xl font-black text-xs text-slate-700 hover:bg-slate-50 hover:border-slate-200 shadow-sm hover:shadow-md transition-all active:scale-95 no-underline uppercase">
                <svg class="h-5 w-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.53 12 5.38z" fill="#EA4335"/>
                </svg>
                MASUK DENGAN GOOGLE
            </a>
        @endif

        <div class="mt-8 text-center flex flex-col gap-2">
            <p class="text-xs text-slate-500 font-bold uppercase tracking-widest">
                Belum punya akun? <a href="{{ route('register') }}" class="font-black text-emerald-600 hover:text-emerald-500 hover:underline transition-colors">Daftar Sekarang</a>
            </p>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-[10px] font-black text-slate-400 hover:text-emerald-500 italic uppercase tracking-widest transition-colors">Lupa password?</a>
            @endif
        </div>
    </div>
</div>

<script>
    function togglePass(inputId, iconId) {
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

    // UX: Cegah double submit
    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin h-5 w-5 mx-auto text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
        btn.classList.add('opacity-80', 'cursor-not-allowed');
    });
</script>
@endsection