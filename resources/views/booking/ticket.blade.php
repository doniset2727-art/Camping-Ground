@extends('layouts.user.user') 

@section('content')
<div class="min-h-screen bg-emerald-900 py-12 px-6 flex flex-col items-center">
    
    {{-- Tombol Kembali --}}
    <div class="w-full max-w-sm mb-6">
        <a href="{{ route('bookings.history') }}" class="text-emerald-100 flex items-center gap-2 text-xs font-bold uppercase tracking-widest">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>

    {{-- KARTU TIKET --}}
    <div class="w-full max-w-sm bg-white rounded-[2.5rem] overflow-hidden shadow-2xl">
        {{-- Sisi Atas: Info Camp --}}
        <div class="p-8 pb-6 text-center border-b-2 border-dashed border-gray-100 relative">
            {{-- Bulatan Lubang Tiket (Kiri & Kanan) --}}
            <div class="absolute -bottom-4 -left-4 w-8 h-8 bg-emerald-900 rounded-full"></div>
            <div class="absolute -bottom-4 -right-4 w-8 h-8 bg-emerald-900 rounded-full"></div>

            <div class="inline-block px-4 py-1.5 rounded-full bg-emerald-100 text-emerald-600 text-[10px] font-black uppercase tracking-widest mb-4">
                Booking Confirmed
            </div>
            
            <h1 class="text-3xl font-black text-slate-900 tracking-tighter uppercase italic mb-1">{{ $booking->campsite->name }}</h1>
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-6">#{{ $booking->invoice_number }}</p>

            <div class="grid grid-cols-2 gap-4 text-left bg-gray-50 rounded-2xl p-4">
                <div>
                    <p class="text-[9px] font-black text-gray-400 uppercase mb-1">Check In</p>
                    <p class="text-sm font-black text-slate-800">{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-[9px] font-black text-gray-400 uppercase mb-1">Check Out</p>
                    <p class="text-sm font-black text-slate-800">{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</p>
                </div>
                <div class="mt-2">
                    <p class="text-[9px] font-black text-gray-400 uppercase mb-1">Guest</p>
                    <p class="text-sm font-black text-slate-800">{{ $booking->guest_count }} People</p>
                </div>
                <div class="mt-2">
                    <p class="text-[9px] font-black text-gray-400 uppercase mb-1">Status</p>
                    <p class="text-sm font-black text-emerald-600 uppercase">Paid / Lunas</p>
                </div>
            </div>
        </div>

        {{-- Sisi Bawah: QR Code --}}
        <div class="p-8 pt-10 text-center">
            {{-- Placeholder QR Code (Kamu bisa pakai package SimpleQRCode nanti) --}}
            <div class="w-40 h-40 bg-gray-100 mx-auto rounded-2xl flex items-center justify-center border-2 border-emerald-50 mb-4">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ route('admin.verify', $booking->invoice_number) }}" alt="QR Code">
            </div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em]">Scan to Verify</p>
        </div>
        
        <div class="bg-slate-900 p-4 text-center">
            <p class="text-emerald-400 text-[9px] font-black uppercase tracking-widest">PineRiver Family Camp - Nature Calling</p>
        </div>
    </div>

    <p class="mt-8 text-emerald-100/50 text-[10px] text-center px-10">
        Silakan tunjukkan QR Code ini kepada petugas loket saat tiba di lokasi untuk proses check-in.
    </p>
</div>
@endsection