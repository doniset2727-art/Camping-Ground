@extends('layouts.user.user')

@section('title', 'Lengkapi Data Diri - Skyline Grounds')

@section('content')
<div class="min-h-[85vh] flex items-center justify-center bg-slate-50 py-12 px-4 pt-24">
    <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 p-10 border border-slate-100 relative z-10 transition-all">
        
        {{-- Progress Bar --}}
        <div class="flex justify-between items-center mb-8 px-4">
            <div class="flex flex-col items-center">
                <span class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center font-black text-sm shadow-md shadow-emerald-500/30">✓</span>
                <span class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-widest">Email</span>
            </div>
            <div class="flex-grow border-t-2 border-dashed border-emerald-500 mx-2 mb-4"></div>
            <div class="flex flex-col items-center">
                <span class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center font-black text-sm shadow-md shadow-emerald-500/30">✓</span>
                <span class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-widest">OTP</span>
            </div>
            <div class="flex-grow border-t-2 border-dashed border-emerald-500 mx-2 mb-4"></div>
            <div class="flex flex-col items-center">
                <span class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center font-black text-sm shadow-md shadow-emerald-500/30 animate-pulse">3</span>
                <span class="text-[10px] text-emerald-600 font-black mt-1 uppercase tracking-widest">Data</span>
            </div>
        </div>

        {{-- Header Judul --}}
        <div class="text-center mb-8">
            <h2 class="text-4xl font-black text-slate-900 tracking-tighter italic uppercase">
                Data <span class="text-emerald-500">Diri.</span>
            </h2>
            <p class="text-slate-500 mt-2 font-medium text-sm leading-relaxed">
                Sedikit lagi! Lengkapi profil penjelajah kamu.
            </p>
            
            {{-- Alert Error Validasi --}}
            @if ($errors->any())
                <div class="alert shadow-sm mt-6 mb-2 rounded-2xl text-white font-bold bg-rose-500 border-none py-3 px-4 flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <ul class="text-left text-xs space-y-1">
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
                <label class="label py-1"><span class="label-text font-black text-[10px] text-emerald-500 uppercase tracking-widest">Email Terverifikasi</span></label>
                <div class="relative flex items-center">
                    <div class="absolute left-4 text-emerald-500 z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="email" name="email" value="{{ $email }}" class="w-full h-12 pl-11 pr-4 rounded-xl border-2 border-emerald-100 bg-emerald-50/50 font-bold text-emerald-600 cursor-not-allowed focus:outline-none" readonly>
                </div>
            </div>

            {{-- Nama Depan & Belakang --}}
            <div class="flex gap-4">
                <div class="form-control w-1/2">
                    <label class="label py-1"><span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Nama Depan</span></label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" class="w-full h-11 px-4 rounded-xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all" required>
                </div>
                <div class="form-control w-1/2">
                    <label class="label py-1"><span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Nama Blkg</span></label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" class="w-full h-11 px-4 rounded-xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all" required>
                </div>
            </div>

            {{-- Nomor Telepon --}}
            <div class="form-control">
                <label class="label py-1"><span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Nomor Telepon (WA)</span></label>
                <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full h-11 px-4 rounded-xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all" placeholder="08..." required>
            </div>

            {{-- Kota & Negara --}}
            <div class="flex gap-4">
                <div class="form-control w-1/2">
                    <label class="label py-1"><span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Kota Asal</span></label>
                    <input type="text" name="city" value="{{ old('city') }}" class="w-full h-11 px-4 rounded-xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all" required>
                </div>
                <div class="form-control w-1/2">
                    <label class="label py-1"><span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Negara</span></label>
                    <input type="text" name="country" value="{{ old('country', 'Indonesia') }}" class="w-full h-11 px-4 rounded-xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all" required>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="form-control">
                <label class="label py-1"><span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Alamat Lengkap</span></label>
                <textarea name="address" class="w-full p-4 rounded-xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all resize-none" rows="2" required>{{ old('address') }}</textarea>
            </div>

            {{-- Password Fields --}}
            <div class="form-control">
                <label class="label py-1"><span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Buat Password</span></label>
                <div class="relative flex items-center">
                    <input type="password" id="password" name="password" class="w-full h-11 pl-4 pr-12 rounded-xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all" required />
                    <button type="button" onclick="togglePassword('password', 'eye-icon')" class="absolute right-4 text-slate-400 hover:text-emerald-500 transition-colors cursor-pointer">
                        <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-control">
                <label class="label py-1"><span class="label-text font-black text-[10px] text-slate-400 uppercase tracking-widest">Konfirmasi Password</span></label>
                <div class="relative flex items-center">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="w-full h-11 pl-4 pr-12 rounded-xl border-2 border-slate-100 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-400 focus:ring-4 focus:ring-emerald-400/10 font-medium transition-all" required />
                    <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-conf')" class="absolute right-4 text-slate-400 hover:text-emerald-500 transition-colors cursor-pointer">
                        <svg id="eye-icon-conf" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full rounded-2xl h-14 text-white font-black text-lg bg-emerald-600 shadow-xl shadow-emerald-600/20 border-none mt-4 hover:bg-emerald-500 hover:scale-[1.02] active:scale-95 transition-all cursor-pointer uppercase tracking-widest">
                Daftar Sekarang
            </button>
        </form>
    </div>
</div>

<script>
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