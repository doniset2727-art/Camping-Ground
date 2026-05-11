@extends('layouts.user.user')

@section('title', 'Login - CampIn')

@section('content')
<div class="min-h-[90vh] flex flex-col items-center justify-center bg-gray-50 px-4 py-12">
    
    <div class="max-w-md w-full bg-white p-10 rounded-[3rem] shadow-2xl border border-gray-100 relative z-10">
        
        @if (session('success'))
            <div class="alert alert-success shadow-sm mb-6 rounded-2xl text-white font-bold animate-bounce py-3 border-none bg-success">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <div class="text-center mb-10">
            <h2 class="text-5xl font-black text-neutral tracking-tighter leading-none italic">
                Selamat <span class="text-success">Datang!</span>
            </h2>
            <p class="mt-4 text-gray-400 font-medium">
                Masuk untuk mulai petualanganmu.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error shadow-sm mb-6 rounded-2xl text-white font-bold py-3 bg-error border-none">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm">{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="form-control">
                <label class="label py-1"><span class="label-text font-black text-[10px] text-gray-400 uppercase tracking-widest">Email Address</span></label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-gray-400 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 00-2 2z" />
                        </svg>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="doniset2727@gmail.com" 
                        class="input input-bordered w-full h-14 rounded-2xl pl-12 focus:outline-success border-gray-200 font-medium transition-all focus:shadow-md">
                </div>
            </div>

            <div class="form-control">
                <label class="label py-1"><span class="label-text font-black text-[10px] text-gray-400 uppercase tracking-widest">Password</span></label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-gray-400 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input type="password" id="login-pass" name="password" placeholder="••••••••" 
                        class="input input-bordered w-full h-14 rounded-2xl pl-12 pr-12 focus:outline-success border-gray-200 font-medium transition-all focus:shadow-md">
                    
                    <button type="button" onclick="togglePass('login-pass')" class="absolute right-4 text-gray-400 hover:text-success focus:outline-none transition-colors z-30">
                        <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-block rounded-2xl h-14 text-white font-black text-lg shadow-lg border-none hover:scale-[1.02] active:scale-95 transition-all mt-2">
                MASUK
            </button>
        </form>

        <div class="mt-10 flex flex-col items-center gap-4">
            <p class="text-sm text-gray-400 font-medium">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-black text-success hover:underline">
                    Daftar Sekarang
                </a>
            </p>

            <a href="{{ route('password.request') }}" class="text-xs font-bold text-gray-300 hover:text-gray-500 transition-all hover:underline relative z-50 py-2">
                Lupa password?
            </a>
        </div>
    </div>

    <div class="mt-10 text-center text-[11px] text-gray-400 font-bold uppercase tracking-[0.2em] leading-relaxed">
        &copy; {{ date('Y') }} CampIn. <br class="sm:hidden"> 
        <span class="text-success opacity-50">PT Bakrie Autoparts Digital Solution.</span>
    </div>
</div>

<script>
    function togglePass(id) {
        const passwordField = document.getElementById(id);
        const eyeIcon = document.querySelector('#eye-icon');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            eyeIcon.classList.add('text-success');
        } else {
            passwordField.type = 'password';
            eyeIcon.classList.remove('text-success');
        }
    }
</script>
@endsection