@extends('layouts.user.user')

@section('content')
<div class="min-h-screen bg-emerald-900 flex items-center justify-center px-6 py-10">
    <div class="bg-white w-full max-w-sm rounded-[3rem] p-10 text-center shadow-2xl">
        <div class="mb-6">
            @if($booking->status == 'success')
                <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h2 class="text-2xl font-black text-slate-900 uppercase italic">Valid Ticket</h2>
                <p class="text-emerald-600 font-bold text-xs uppercase tracking-widest mt-1">Pembayaran Lunas</p>
            @else
                <div class="w-20 h-20 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <h2 class="text-2xl font-black text-red-600 uppercase italic">Invalid / Pending</h2>
                <p class="text-slate-400 text-xs font-bold uppercase mt-1">Belum Melakukan Pembayaran</p>
            @endif
        </div>

        <div class="bg-slate-50 rounded-3xl p-6 text-left space-y-4 mb-8">
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Nama Tamu</p>
                <p class="font-bold text-slate-900">{{ $booking->user->name }}</p>
            </div>
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Area Camping</p>
                <p class="font-bold text-slate-900">{{ $booking->campsite->name }}</p>
            </div>
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Durasi</p>
                <p class="font-bold text-slate-900 text-xs">{{ $booking->check_in }} s/d {{ $booking->check_out }}</p>
            </div>
        </div>

        <button onclick="window.close()" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black uppercase text-xs tracking-widest">
            Tutup Verifikasi
        </button>
    </div>
</div>
@endsection