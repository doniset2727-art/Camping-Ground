@extends('layouts.user.user')

@section('title', 'E-Ticket #' . $booking->invoice_number)

@section('content')
<div class="min-h-screen bg-emerald-900 py-10 px-4 sm:py-24 sm:px-6 flex flex-col items-center justify-center">
    
    {{-- Navigasi & Aksi --}}
    <div class="w-full max-w-[22rem] sm:max-w-md mb-6 flex justify-between items-center hide-on-print">
        <a href="{{ route('bookings.history') }}" class="text-emerald-100 flex items-center gap-2 text-[10px] font-black uppercase tracking-widest hover:text-white transition-all no-underline">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        
        {{-- Tombol Cetak/Download PDF --}}
        <button onclick="window.print()" class="bg-emerald-800 text-emerald-100 px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-emerald-700 transition-all shadow-lg border border-emerald-700 cursor-pointer flex items-center">
            <i class="fas fa-download mr-2"></i> PDF
        </button>
    </div>

    {{-- KARTU TIKET --}}
    <div class="w-full max-w-[22rem] sm:max-w-md bg-white rounded-[2.5rem] sm:rounded-[3rem] overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.3)] transform transition-transform ticket-container relative mx-auto">
        
        {{-- Sisi Atas: Header Info --}}
        <div class="p-6 sm:p-10 pb-8 sm:pb-10 text-center border-b-[3px] border-dashed border-slate-200 relative bg-white z-10">
            {{-- Bulatan Lubang Tiket --}}
            <div class="absolute -bottom-4 -left-4 w-8 h-8 sm:-bottom-5 sm:-left-5 sm:w-10 sm:h-10 bg-emerald-900 rounded-full shadow-inner ticket-hole z-20"></div>
            <div class="absolute -bottom-4 -right-4 w-8 h-8 sm:-bottom-5 sm:-right-5 sm:w-10 sm:h-10 bg-emerald-900 rounded-full shadow-inner ticket-hole z-20"></div>

            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-600 text-[8px] sm:text-[9px] font-black uppercase tracking-widest mb-5">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                Booking Confirmed
            </div>
            
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tighter uppercase italic mb-1 leading-none">
                {{ $booking->campingGround->name ?? 'Skyline Space' }}
            </h1>
            <p class="text-slate-400 text-[9px] sm:text-[10px] font-bold uppercase tracking-[0.2em] sm:tracking-[0.3em] mb-6 italic">
                INV: #{{ $booking->invoice_number }}
            </p>

            @php
                $checkIn = \Carbon\Carbon::parse($booking->check_in);
                $checkOut = \Carbon\Carbon::parse($booking->check_out);
                $isOpenSpace = $booking->campingGround && $booking->campingGround->category === 'Open Space';
                $days = max(1, (int) ceil($checkIn->diffInHours($checkOut) / 24));
            @endphp

            <div class="grid grid-cols-2 gap-y-4 gap-x-3 text-left bg-slate-50 rounded-[1.5rem] sm:rounded-[2rem] p-5 border border-slate-100 mb-4">
                <div>
                    <p class="text-[7px] sm:text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Check In</p>
                    <p class="text-[10px] sm:text-xs font-black text-slate-800 italic uppercase">
                        {{ $checkIn->format($isOpenSpace ? 'd M Y, H:i' : 'd M Y') }}
                    </p>
                </div>
                <div>
                    <p class="text-[7px] sm:text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Check Out</p>
                    <p class="text-[10px] sm:text-xs font-black text-slate-800 italic uppercase">
                        {{ $checkOut->format($isOpenSpace ? 'd M Y, H:i' : 'd M Y') }}
                    </p>
                </div>
                
                <div>
                    <p class="text-[7px] sm:text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">
                        {{ $isOpenSpace ? 'Slot Dipesan' : 'Durasi Sewa' }}
                    </p>
                    <p class="text-[10px] sm:text-xs font-black text-sky-600 italic uppercase">
                        {{ $isOpenSpace ? $booking->slot_count . ' Kavling' : $days . ' Malam' }}
                    </p>
                </div>
                <div>
                    <p class="text-[7px] sm:text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Jumlah Tamu</p>
                    <p class="text-[10px] sm:text-xs font-black text-slate-800 italic uppercase">{{ $booking->guest_count }} Orang</p>
                </div>
            </div>

            {{-- DAFTAR PERLENGKAPAN YANG DISEWA (DISESUAIKAN) --}}
            @if(isset($booking->equipments) && $booking->equipments->isNotEmpty())
            <div class="mt-4 mb-4 text-left border-t border-slate-200 pt-4">
                <div class="flex justify-between items-end mb-2">
                    <p class="text-[7px] sm:text-[8px] font-black text-slate-400 uppercase tracking-widest italic">Perlengkapan Disewa:</p>
                    {{-- Menambahkan konteks durasi malam --}}
                    <p class="text-[7px] font-bold text-sky-500 uppercase tracking-widest bg-sky-50 px-2 py-0.5 rounded">Selama {{ $days }} Malam</p>
                </div>
                <div class="space-y-1">
                    @foreach($booking->equipments as $item)
                    <div class="flex justify-between items-center text-[9px] sm:text-[10px] font-bold text-slate-700">
                        <span><i class="fas fa-check-circle text-emerald-500 mr-1.5"></i> {{ $item->name }}</span>
                        <span class="font-black text-slate-900">{{ $item->pivot->quantity }} Pcs</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Detail Guest & Metode Pembayaran --}}
            <div class="bg-emerald-50/50 rounded-xl sm:rounded-2xl p-3 sm:p-4 text-left border border-emerald-100 flex justify-between items-center mt-4">
                <div>
                    <p class="text-[7px] sm:text-[8px] font-black text-slate-500 uppercase tracking-widest mb-0.5">Penjelajah</p>
                    <p class="text-[9px] sm:text-[10px] font-black text-slate-900 uppercase tracking-tight">{{ $booking->user->first_name ?? $booking->user->name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[7px] sm:text-[8px] font-black text-slate-500 uppercase tracking-widest mb-0.5">Metode</p>
                    <p class="text-[8px] sm:text-[9px] font-black text-slate-900 uppercase tracking-tight">{{ $booking->payment_method_label ?? ($booking->payment_method ?? 'TRANSFER') }}</p>
                </div>
            </div>
        </div>

        {{-- Sisi Bawah: QR Code Area --}}
        <div class="p-6 pt-8 sm:p-10 sm:pt-12 text-center bg-white relative z-0">
            <div class="relative inline-block p-3 sm:p-4 bg-white border border-slate-100 rounded-2xl sm:rounded-3xl shadow-sm mb-4 sm:mb-6">
                
                {{-- FIX: QR Code digenerate langsung oleh server sebagai SVG (Anti-Blank saat sinyal jelek) --}}
                <div class="w-32 h-32 sm:w-40 sm:h-40 mx-auto flex items-center justify-center">
                    {!! QrCode::size(160)->margin(1)->generate($booking->invoice_number) !!}
                </div>

            </div>
            
            <p class="text-[9px] sm:text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] sm:tracking-[0.4em] mb-1.5 sm:mb-2">Scan to Verify</p>
            <p class="text-[8px] sm:text-[9px] font-bold text-slate-400 uppercase tracking-widest leading-relaxed px-2 sm:px-4">
                Tunjukkan kode ini kepada petugas di pintu masuk.
            </p>
        </div>
        
        <div class="bg-slate-900 p-4 sm:p-6 text-center">
            <p class="text-emerald-400 text-[8px] sm:text-[10px] font-black uppercase tracking-[0.2em] italic">
                Skyline Grounds — Nature Calling.
            </p>
        </div>
    </div>

    <p class="mt-8 sm:mt-10 text-emerald-100/30 text-[8px] sm:text-[9px] font-bold text-center px-8 sm:px-12 leading-relaxed uppercase tracking-widest hide-on-print">
        Diterbitkan oleh Skyline Grounds <br>
        Digital Booking System v2.0
    </p>
</div>

<style>
    @media print {
        nav, footer, .hide-on-print { display: none !important; }
        body, .min-h-screen { background: white !important; padding: 0 !important; margin: 0 !important; }
        .ticket-container { box-shadow: none !important; border: 1px solid #e2e8f0 !important; margin: 0 auto !important; }
        .ticket-hole { background: white !important; }
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    }
</style>
@endsection