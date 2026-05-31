@extends('layouts.user.user')

@section('title', 'Lengkapi Data Diri - CampIn')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center bg-gray-50 py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-2xl p-10 border border-gray-100">
        
        {{-- Progress Bar --}}
        <div class="flex justify-between items-center mb-8 px-4">
            {{-- ... (tetap sama) ... --}}
        </div>

        {{-- Header Judul --}}
        <div class="text-center mb-8">
            <h2 class="text-4xl font-black text-neutral tracking-tighter">Data <span class="text-success">Diri.</span></h2>
            <p class="text-gray-400 mt-2 font-medium text-sm">Sedikit lagi! Lengkapi profil penjelajah kamu.</p>
            
            @if ($errors->any())
                <div class="alert alert-error shadow-lg mt-6 mb-2 rounded-2xl text-white font-bold bg-error border-none py-3">
                    <ul class="text-left text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Form --}}
        <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
            @csrf
            
            {{-- Input Email (Hidden/Readonly) --}}
            <div class="form-control">
                <label class="label py-1"><span class="label-text font-bold text-xs text-gray-400 uppercase tracking-wider">Email Terverifikasi</span></label>
                <input type="email" name="email" value="{{ $email }}" class="input input-bordered w-full h-11 rounded-xl bg-gray-100 font-bold text-gray-500 cursor-not-allowed" readonly>
            </div>

            {{-- Nama Depan & Belakang --}}
            <div class="flex gap-4">
                <div class="form-control w-1/2">
                    <label class="label py-1"><span class="label-text font-bold text-xs text-gray-500">Nama Depan</span></label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" class="input input-bordered w-full h-11 rounded-xl focus:outline-success border-gray-200 font-medium" required>
                </div>
                <div class="form-control w-1/2">
                    <label class="label py-1"><span class="label-text font-bold text-xs text-gray-500">Nama Belakang</span></label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" class="input input-bordered w-full h-11 rounded-xl focus:outline-success border-gray-200 font-medium" required>
                </div>
            </div>

            {{-- Nomor Telepon --}}
            <div class="form-control">
                <label class="label py-1"><span class="label-text font-bold text-xs text-gray-500">Nomor Telepon</span></label>
                <input type="tel" name="phone" value="{{ old('phone') }}" class="input input-bordered w-full h-11 rounded-xl focus:outline-success border-gray-200 font-medium" placeholder="08..." required>
            </div>

            {{-- Kota & Negara --}}
            <div class="flex gap-4">
                <div class="form-control w-1/2">
                    <label class="label py-1"><span class="label-text font-bold text-xs text-gray-500">Kota</span></label>
                    <input type="text" name="city" value="{{ old('city') }}" class="input input-bordered w-full h-11 rounded-xl focus:outline-success border-gray-200 font-medium" required>
                </div>
                <div class="form-control w-1/2">
                    <label class="label py-1"><span class="label-text font-bold text-xs text-gray-500">Negara</span></label>
                    <input type="text" name="country" value="{{ old('country', 'Indonesia') }}" class="input input-bordered w-full h-11 rounded-xl focus:outline-success border-gray-200 font-medium" required>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="form-control">
                <label class="label py-1"><span class="label-text font-bold text-xs text-gray-500">Alamat Lengkap</span></label>
                <textarea name="address" class="textarea textarea-bordered w-full rounded-xl focus:outline-success border-gray-200 font-medium" rows="2" required>{{ old('address') }}</textarea>
            </div>

            {{-- Password Fields --}}
            <div class="form-control">
                <label class="label py-1"><span class="label-text font-bold text-xs text-gray-500">Buat Password</span></label>
                <div class="relative flex items-center">
                    <input type="password" id="password" name="password" class="input input-bordered w-full rounded-xl h-11 pr-12 focus:outline-success border-gray-200 font-medium" required />
                    <button type="button" onclick="togglePassword('password', 'eye-icon')" class="absolute right-4 text-gray-400 hover:text-success transition-colors">
                        <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-control">
                <label class="label py-1"><span class="label-text font-bold text-xs text-gray-500">Konfirmasi Password</span></label>
                <div class="relative flex items-center">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="input input-bordered w-full rounded-xl h-11 pr-12 focus:outline-success border-gray-200 font-medium" required />
                    <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-conf')" class="absolute right-4 text-gray-400 hover:text-success transition-colors">
                        <svg id="eye-icon-conf" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-block rounded-2xl h-14 text-white font-black text-lg shadow-lg shadow-success/30 border-none mt-2 hover:scale-[1.02] active:scale-95 transition-all">
                Selesaikan Pendaftaran
            </button>
        </form>
    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        // Cukup ubah attribute input, biarkan SVG-nya statis (hanya toggle class warna)
        if (input.type === "password") {
            input.type = "text";
            icon.classList.add('text-success');
        } else {
            input.type = "password";
            icon.classList.remove('text-success');
        }
    }
</script>
@endsection