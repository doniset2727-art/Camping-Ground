@extends('layouts.user.user')

@section('title', 'E-Ticket #' . $booking->invoice_number)

@section('content')
<div class="min-h-screen bg-emerald-900 py-24 px-6 flex flex-col items-center">
    
    {{-- Navigasi & Aksi --}}
    <div class="w-full max-w-sm mb-6 flex justify-between items-center hide-on-print">
        <a href="{{ route('bookings.history') }}" class="text-emerald-100 flex items-center gap-2 text-[10px] font-black uppercase tracking-widest hover:text-white transition-all no-underline">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        
        {{-- Tombol Cetak/Download PDF --}}
        <button onclick="window.print()" class="bg-emerald-800 text-emerald-100 px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-emerald-700 transition-all shadow-lg border border-emerald-700 cursor-pointer">
            <i class="fas fa-download mr-1"></i> Simpan PDF
        </button>
    </div>

    {{-- KARTU TIKET --}}
    <div class="w-full max-w-sm bg-white rounded-[3rem] overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.3)] transform transition-transform hover:scale-[1.02] ticket-container">
        
        {{-- Sisi Atas: Header Info --}}
        <div class="p-10 pb-8 text-center border-b-2 border-dashed border-slate-100 relative">
            {{-- Bulatan Lubang Tiket (Aesthetic Ticket Punch Hole) --}}
            <div class="absolute -bottom-4 -left-4 w-8 h-8 bg-emerald-900 rounded-full shadow-inner ticket-hole"></div>
            <div class="absolute -bottom-4 -right-4 w-8 h-8 bg-emerald-900 rounded-full shadow-inner ticket-hole"></div>

            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-50 text-emerald-600 text-[9px] font-black uppercase tracking-widest mb-6">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                Booking Confirmed
            </div>
            
            {{-- FIX: Standardisasi Single Source of Truth --}}
            <h1 class="text-3xl font-black text-slate-900 tracking-tighter uppercase italic mb-1 leading-none">
                {{ $booking->campingGround->name ?? 'Skyline Space' }}
            </h1>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em] mb-8 italic">
                Invoice: #{{ $booking->invoice_number }}
            </p>

            <div class="grid grid-cols-2 gap-y-6 gap-x-4 text-left bg-slate-50 rounded-[2rem] p-6 border border-slate-100">
                <div>
                    <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Check In</p>
                    <p class="text-xs font-black text-slate-800 italic uppercase">{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Check Out</p>
                    <p class="text-xs font-black text-slate-800 italic uppercase">{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Guest Log</p>
                    <p class="text-xs font-black text-slate-800 italic uppercase">{{ $booking->guest_count }} People</p>
                </div>
                <div>
                    <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Payment</p>
                    <p class="text-[10px] font-black text-emerald-600 uppercase italic">Paid / Lunas</p>
                </div>
            </div>
        </div>

        {{-- Sisi Bawah: QR Code Area --}}
        <div class="p-10 pt-12 text-center bg-white">
            <div class="relative inline-block p-4 bg-white border-2 border-slate-50 rounded-[2.5rem] shadow-sm mb-6">
                {{-- QR Code API Dinamis --}}
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ route('admin.verify', $booking->invoice_number) }}" 
                     alt="QR Code Verification" 
                     class="w-40 h-40 object-contain mx-auto">
            </div>
            
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.4em] mb-2">Scan to Verify</p>
            <p class="text-[8px] font-bold text-slate-300 uppercase tracking-widest leading-relaxed px-4">
                Tunjukkan kode ini kepada petugas di pintu masuk Skyline Grounds.
            </p>
        </div>
        
        {{-- Footer Tiket --}}
        <div class="bg-slate-900 p-5 text-center">
            <p class="text-emerald-400 text-[9px] font-black uppercase tracking-[0.2em] italic">
                Skyline Grounds — Nature Calling.
            </p>
        </div>
    </div>

    <p class="mt-8 text-emerald-100/30 text-[9px] font-bold text-center px-12 leading-relaxed uppercase tracking-widest hide-on-print">
        Diterbitkan oleh Skyline Grounds <br>
        Digital Booking System v2.0
    </p>
</div>

{{-- CSS Khusus Cetak Rapih Tanpa Elemen Pengganggu --}}
<style>
    @media print {
        /* Menyembunyikan elemen UI website agar tidak ikut tercetak */
        nav, footer, .hide-on-print { 
            display: none !important; 
        }
        
        /* Memaksa background putih pada body */
        body, .min-h-screen { 
            background: white !important; 
            padding: 0 !important; 
            margin: 0 !important;
        }

        /* Menghilangkan bayangan agar lebih bersih saat dicetak */
        .ticket-container { 
            box-shadow: none !important; 
            border: 1px solid #e2e8f0 !important; /* Memberikan garis batas tipis saat dicetak */
            margin: 20px auto !important;
        }

        /* Mengubah lubang tiket menjadi putih agar selaras dengan kertas PDF */
        .ticket-hole { 
            background: white !important; 
        }

        /* Memaksa browser (Chrome/Safari) merender warna background/badge Tailwind */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>
@endsection