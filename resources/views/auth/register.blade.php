@extends('layouts.user.user')

@section('title', 'Daftar Akun - CampIn')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center bg-gray-50 py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-2xl p-10 border border-gray-100">
        <div class="text-center mb-10">
            <h2 class="text-4xl font-black text-neutral tracking-tighter">Buat <span class="text-success">Akun.</span></h2>
            <p class="text-gray-400 mt-2 font-medium">Gabung bersama ribuan penjelajah lainnya.</p>
            
            @if ($errors->any())
                <div class="alert alert-error shadow-lg mt-6 mb-2 rounded-2xl text-white font-bold animate-pulse">
                    <ul class="text-left text-sm">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf
            <div class="flex gap-4">
                <div class="form-control w-1/2">
                    <label class="label py-1"><span class="label-text font-bold text-xs">Nama Depan</span></label>
                    <input type="text" name="first_name" class="input input-bordered w-full h-11 rounded-xl" required>
                </div>
                <div class="form-control w-1/2">
                    <label class="label py-1"><span class="label-text font-bold text-xs">Nama Belakang</span></label>
                    <input type="text" name="last_name" class="input input-bordered w-full h-11 rounded-xl" required>
                </div>
            </div>

            <div class="form-control">
                <label class="label py-1"><span class="label-text font-bold text-xs">Email</span></label>
                <input type="email" name="email" class="input input-bordered w-full h-11 rounded-xl" required>
            </div>

            <div class="form-control">
                <label class="label py-1"><span class="label-text font-bold text-xs">Nomor Telepon</span></label>
                <input type="text" name="phone" class="input input-bordered w-full h-11 rounded-xl" placeholder="08..." required>
            </div>

            <div class="form-control">
                <label class="label py-1"><span class="label-text font-bold text-xs">Alamat</span></label>
                <textarea name="address" class="textarea textarea-bordered w-full rounded-xl" rows="2" required></textarea>
            </div>

            <div class="form-control relative">
                <label class="label"><span class="label-text font-bold text-neutral">Password</span></label>
                <div class="relative">
                    <input type="password" id="password" name="password" class="input input-bordered w-full rounded-2xl h-14 pr-12 focus:border-success" required />
                    <button type="button" onclick="togglePassword('password', 'eye-icon')" class="absolute inset-y-0 right-4 flex items-center">
                        <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 hover:text-success transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text font-bold text-neutral">Konfirmasi Password</span></label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="input input-bordered w-full rounded-2xl h-14 pr-12 focus:border-success" required />
                    <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-conf')" class="absolute inset-y-0 right-4 flex items-center">
                        <svg id="eye-icon-conf" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 hover:text-success transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-block rounded-2xl h-14 text-white font-black text-lg shadow-lg shadow-success/30 border-none mt-4 hover:scale-105 transition-all">
                Daftar Sekarang
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-gray-400 font-medium">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="inline-block text-success font-black hover:scale-105 transition-all transform underline decoration-transparent hover:decoration-success">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(iconId);
        
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.add('text-success');
        } else {
            passwordInput.type = "password";
            eyeIcon.classList.remove('text-success');
        }
    }
</script>
@endsection