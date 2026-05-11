@extends('layouts.user.user')

@section('title', 'Lupa Password - CampIn')

@section('content')
<div class="min-h-[80vh] flex flex-col items-center justify-center bg-gray-50 px-4">
    <div class="max-w-md w-full bg-white p-10 rounded-[2.5rem] shadow-2xl border border-gray-100">
        
        <div class="text-center mb-8">
            <h2 class="text-4xl font-black text-neutral tracking-tighter leading-tight">
                Pulihkan <span class="text-success">Akses.</span>
            </h2>
            <p class="mt-3 text-gray-400 font-medium">
                Masukkan email kamu untuk menerima link reset password.
            </p>
        </div>

        @if (session('status'))
            <div class="alert alert-success shadow-lg mb-6 rounded-2xl text-white font-bold">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div class="form-control w-full">
                <label class="label py-1">
                    <span class="label-text font-bold text-neutral text-sm">Email Terdaftar</span>
                </label>
                <div class="relative">
                    <input type="email" name="email" value="{{ old('email') }}" required 
                           class="input input-bordered w-full h-12 pl-12 rounded-2xl focus:border-success transition-all" 
                           placeholder="contoh@email.com">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                    </div>
                </div>
                @error('email')
                    <span class="text-error text-xs mt-1">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-success btn-block rounded-2xl h-14 text-lg font-black text-white shadow-xl shadow-success/30 hover:scale-105 transition-all border-none mt-4">
                Kirim Link Reset
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ route('login') }}" class="text-sm font-bold text-gray-400 hover:text-success transition-all italic">
                ← Kembali ke Login
            </a>
        </div>
    </div>
</div>
@endsection