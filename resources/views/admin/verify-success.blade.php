@extends('layouts.admin.admin') {{-- Pastikan mengarah ke layout admin --}}

@section('content')
<div class="min-h-screen bg-emerald-900 flex items-center justify-center px-6 py-10">
    <div class="bg-white w-full max-w-sm rounded-[3rem] p-10 text-center shadow-2xl relative overflow-hidden">
        
        {{-- Dekorasi Lubang Tiket --}}
        <div class="absolute top-1/2 -left-4 w-8 h-8 bg-emerald-900 rounded-full"></div>
        <div class="absolute top-1/2 -right-4 w-8 h-8 bg-emerald-900 rounded-full"></div>

        <div class="mb-6">
            {{-- Logic Status: Success atau Checked In dianggap Valid --}}
            @if(in_array($booking->status, ['success', 'settlement', 'checked_in', 'confirmed']))
                <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-slate-900 uppercase italic">Valid Ticket</h2>
                <p class="text-emerald-600 font-black text-[10px] uppercase tracking-widest mt-1">
                    {{ $booking->status == 'checked_in' ? 'Sudah Check-In' : 'Pembayaran Lunas' }}
                </p>
            @else
                <div class="w-20 h-20 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-rose-600 uppercase italic">Invalid Ticket</h2>
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mt-1">Status: {{ strtoupper($booking->status) }}</p>
            @endif
        </div>

        <div class="bg-slate-50 rounded-3xl p-6 text-left space-y-4 mb-8 border border-slate-100">
            <div class="relative pb-2">
                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama Tamu</p>
                <p class="font-black text-slate-900 uppercase italic text-sm">{{ $booking->user->name }}</p>
            </div>
            
            <div class="relative pb-2">
                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Area Camping</p>
                <p class="font-black text-slate-900 uppercase italic text-sm">{{ $booking->campsite->name }}</p>
            </div>

            <div>
                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Durasi Menginap</p>
                <p class="font-black text-slate-700 text-[10px] uppercase tracking-tighter">
                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} - 
                    {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                </p>
            </div>

            {{-- Info Tambahan jika sudah check-in --}}
            @if($booking->check_in_at)
            <div class="pt-2 border-t border-dashed border-slate-200">
                <p class="text-[8px] font-black text-emerald-500 uppercase tracking-widest mb-1">Waktu Kedatangan</p>
                <p class="font-black text-emerald-600 text-xs italic">{{ \Carbon\Carbon::parse($booking->check_in_at)->format('H:i') }} WIB</p>
            </div>
            @endif
        </div>

        <a href="{{ route('admin.dashboard') }}" class="block w-full bg-slate-900 text-white py-4 rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] hover:bg-emerald-600 transition-all shadow-lg shadow-slate-200">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection