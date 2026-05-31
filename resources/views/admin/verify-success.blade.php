@extends('layouts.admin.app') {{-- FIX PATH LAYOUT: Mengarah ke app.blade.php yang sudah kita rapikan --}}

@section('title', 'Hasil Verifikasi Tiket - Skyline Grounds')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-6 py-10">
    <div class="bg-white w-full max-w-sm rounded-[3rem] p-10 text-center shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-100 relative overflow-hidden animate-in fade-in zoom-in-95 duration-300">
        
        {{-- Dekorasi Lubang Karcis Estetik (Aesthetic Ticket Punch Hole) --}}
        <div class="absolute top-1/2 -left-4 w-8 h-8 bg-slate-50 border-r border-slate-100 rounded-full shadow-inner"></div>
        <div class="absolute top-1/2 -right-4 w-8 h-8 bg-slate-50 border-l border-slate-100 rounded-full shadow-inner"></div>

        <div class="mb-6">
            {{-- Logic Status Keamanan: Menyesuaikan kontrak sukses dari DashboardController --}}
            @if(in_array(strtolower($booking->status), ['success', 'settlement', 'capture', 'checked_in']))
                <div class="w-20 h-20 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mx-auto mb-4 border border-emerald-200 shadow-sm">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter">Valid Ticket</h2>
                <p class="text-emerald-600 font-black text-[10px] uppercase tracking-widest mt-1.5 bg-emerald-50 inline-block px-4 py-1 rounded-full border border-emerald-100">
                    {{ strtolower($booking->status) === 'checked_in' ? 'Check-In Sukses' : 'Lunas / Paid' }}
                </p>
            @else
                <div class="w-20 h-20 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-4 border border-rose-200 shadow-sm">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-rose-600 uppercase italic tracking-tighter">Invalid Ticket</h2>
                <p class="text-rose-600 font-black text-[10px] uppercase tracking-widest mt-1.5 bg-rose-50 inline-block px-4 py-1 rounded-full border border-rose-100">
                    Status: {{ strtoupper($booking->status) }}
                </p>
            @endif
        </div>

        {{-- DETAIL INVOICE PELANGGAN --}}
        <div class="bg-slate-50 rounded-3xl p-6 text-left space-y-4 mb-8 border border-slate-100 shadow-inner">
            <div class="relative pb-1">
                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama Penjelajah</p>
                <p class="font-black text-slate-900 uppercase italic text-sm truncate">{{ $booking->user->name ?? 'Grounded Explorer' }}</p>
            </div>
            
            <div class="relative pb-1">
                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Nomor Invoice</p>
                <p class="font-bold text-slate-700 font-mono text-xs">#{{ $booking->invoice_number }}</p>
            </div>

            <div class="relative pb-1">
                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Area Kamping Terpilih</p>
                {{-- FIX: Sinkronisasi Single Source of Truth menggunakan campingGround --}}
                <p class="font-black text-slate-900 uppercase italic text-sm">{{ $booking->campingGround->name ?? 'Skyline Space Slot' }}</p>
            </div>

            <div>
                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Durasi Jadwal Menginap</p>
                <p class="font-black text-slate-800 text-[11px] uppercase tracking-tighter italic">
                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} — 
                    {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                </p>
            </div>

            {{-- TIMESTAMP KEDATANGAN REAL-TIME --}}
            @if($booking->check_in_at)
            <div class="pt-3 border-t border-dashed border-slate-200">
                <p class="text-[8px] font-black text-indigo-500 uppercase tracking-widest mb-1">Waktu Pintu Gate Terbuka</p>
                <p class="font-black text-indigo-600 text-xs italic"><i class="far fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($booking->check_in_at)->format('H:i') }} WIB</p>
            </div>
            @endif
        </div>

        {{-- BUTTON BACK TO MONITOR --}}
        <a href="{{ route('admin.dashboard') }}" class="block w-full bg-slate-900 text-white py-4 rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] hover:bg-emerald-600 transition-all shadow-md shadow-slate-900/10 border-none no-underline">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection