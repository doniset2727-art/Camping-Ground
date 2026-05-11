@extends('layouts.user.user')

@section('title', 'Reset Password - CampIn')

@section('content')
<div class="min-h-[85vh] flex flex-col items-center justify-center bg-gray-50 px-4">
    <div class="max-w-md w-full bg-white p-10 rounded-[2.5rem] shadow-2xl border border-gray-100">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-black text-neutral tracking-tighter italic">Password <span class="text-success">Baru.</span></h2>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            
            <div class="form-control w-full">
                <label class="label py-1"><span class="label-text font-bold text-neutral text-sm">Email</span></label>
                <input type="email" name="email" value="{{ $email ?? old('email') }}" required class="input input-bordered w-full h-12 rounded-2xl" readonly>
            </div>

            <div class="form-control w-full">
                <label class="label py-1"><span class="label-text font-bold text-neutral text-sm">Password Baru</span></label>
                <input type="password" name="password" required class="input input-bordered w-full h-12 rounded-2xl focus:border-success">
            </div>

            <div class="form-control w-full">
                <label class="label py-1"><span class="label-text font-bold text-neutral text-sm">Konfirmasi Password</span></label>
                <input type="password" name="password_confirmation" required class="input input-bordered w-full h-12 rounded-2xl focus:border-success">
            </div>

            <button type="submit" class="btn btn-success btn-block rounded-2xl h-14 text-white font-black shadow-lg border-none mt-4">
                Simpan Password Baru
            </button>
        </form>
    </div>
</div>
@endsection