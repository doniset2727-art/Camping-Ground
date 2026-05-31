@extends('layouts.user.user')

@section('title', 'Login - CampIn')

@section('content')
<div class="min-h-[90vh] flex flex-col items-center justify-center bg-gray-50 px-4 py-12">
    
    <div class="max-w-md w-full bg-white p-10 rounded-[3rem] shadow-2xl border border-gray-100 relative z-10" id="loginCard">
        
        {{-- Header Judul --}}
        <div class="text-center mb-10">
            <h2 class="text-5xl font-black text-neutral tracking-tighter leading-none italic">
                Selamat <span class="text-success">Datang!</span>
            </h2>
            <p class="mt-4 text-gray-400 font-medium italic">Masuk untuk mulai petualanganmu.</p>
        </div>

        {{-- AREA NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert alert-success shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-success border-none">
                <span class="text-sm"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any() || session('error'))
            <div class="alert alert-error shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-error border-none">
                <span class="text-sm"><i class="fas fa-exclamation-circle mr-2"></i>{{ $errors->first() ?? session('error') }}</span>
            </div>
        @endif

        {{-- Form Login --}}
        <form action="{{ route('login') }}" method="POST" class="space-y-6" id="loginForm">
            @csrf
            
            <div class="form-control">
                <label class="label py-1"><span class="label-text font-black text-[10px] text-gray-400 uppercase tracking-widest">Email Address</span></label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-gray-400"><i class="fas fa-envelope"></i></div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="doni@campin.id" required
                        class="input input-bordered w-full h-14 rounded-2xl pl-12 focus:outline-success border-gray-200 font-medium transition-all focus:shadow-md">
                </div>
            </div>

            <div class="form-control">
                <label class="label py-1"><span class="label-text font-black text-[10px] text-gray-400 uppercase tracking-widest">Password</span></label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-gray-400"><i class="fas fa-lock"></i></div>
                    <input type="password" id="login-pass" name="password" placeholder="••••••••" required
                        class="input input-bordered w-full h-14 rounded-2xl pl-12 pr-12 focus:outline-success border-gray-200 font-medium transition-all focus:shadow-md">
                    
                    <button type="button" onclick="togglePass('login-pass')" class="absolute right-4 text-gray-400 hover:text-success border-none bg-transparent cursor-pointer">
                        <i id="eye-icon" class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between mt-2 px-1">
                <label class="cursor-pointer flex items-center gap-2">
                    <input type="checkbox" name="remember" class="checkbox checkbox-success checkbox-sm rounded-md border-gray-300">
                    <span class="text-xs font-medium text-gray-500">Ingat Saya</span>
                </label>
            </div>

            <button type="submit" id="btnSubmit" class="btn btn-success btn-block rounded-2xl h-14 text-white font-black text-lg shadow-lg shadow-success/30 border-none hover:scale-[1.02] active:scale-95 transition-all mt-2">
                MASUK
            </button>
        </form>

        {{-- Social Login (Safe Fallback) --}}
        @if(Route::has('auth.google'))
            <div class="relative flex py-4 items-center my-2">
                <div class="flex-grow border-t border-gray-200"></div>
                <span class="flex-shrink mx-4 text-gray-400 text-xs font-bold uppercase tracking-wider">atau masuk dengan</span>
                <div class="flex-grow border-t border-gray-200"></div>
            </div>

            <a href="{{ route('auth.google') }}" class="flex items-center justify-center gap-3 w-full h-14 bg-white border border-gray-200 rounded-2xl font-black text-sm text-gray-700 hover:bg-gray-50 transition-all active:scale-95 no-underline">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="h-5 w-5" alt="Google">
                MASUK DENGAN GOOGLE
            </a>
        @endif

        <div class="mt-8 text-center flex flex-col gap-2">
            <p class="text-sm text-gray-400 font-medium">
                Belum punya akun? <a href="{{ route('register') }}" class="font-black text-success hover:underline">Daftar Sekarang</a>
            </p>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs font-bold text-gray-400 hover:text-success italic">Lupa password?</a>
            @endif
        </div>
    </div>
</div>

<script>
    function togglePass(id) {
        const input = document.getElementById(id);
        const icon = document.getElementById('eye-icon');
        input.type = (input.type === 'password') ? 'text' : 'password';
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    }

    // UX: Cegah double submit
    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        btn.innerText = 'MEMPROSES...';
    });
</script>
@endsection