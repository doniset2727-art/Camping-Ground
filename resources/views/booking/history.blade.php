@extends('layouts.user.user')

@section('content')
{{-- Background Putih Abu Lembut --}}
<div class="min-h-screen bg-[#F4F7F5] py-24 px-4 md:px-10">
    <div class="max-w-5xl mx-auto">
        
        {{-- Header dengan Nuansa Hijau PineRiver --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-emerald-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-200 transform transition-transform hover:rotate-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tighter uppercase italic">Riwayat Reservasi</h1>
                    <p class="text-emerald-600 font-bold text-sm tracking-wide uppercase">PineRiver Family Camp — Indonesia</p>
                </div>
            </div>
            <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-emerald-100 flex items-center gap-2">
                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Total Pesanan</span>
                <span class="h-6 w-[2px] bg-emerald-100 mx-2"></span>
                <span class="text-emerald-600 font-black text-lg">{{ $bookings->count() }}</span>
            </div>
        </div>

        @if($bookings->isEmpty())
            <div class="bg-white border-2 border-dashed border-emerald-100 rounded-[3rem] py-24 text-center">
                <p class="text-slate-400 font-medium text-lg italic">"Belum ada jejak petualangan di sini..."</p>
                <a href="{{ route('home') }}" class="mt-6 inline-block bg-emerald-600 text-white px-10 py-4 rounded-full font-black uppercase text-xs tracking-[0.2em] hover:bg-slate-900 transition-all duration-300">Jelajahi Sekarang</a>
            </div>
        @else
            <div class="grid gap-8">
                @foreach($bookings as $booking)
                <div class="group bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-2xl hover:shadow-emerald-900/10 transition-all duration-500 transform hover:-translate-y-1">
                    <div class="p-8 md:p-10">
                        <div class="flex flex-col md:flex-row justify-between gap-10">
                            
                            {{-- Info Pesanan --}}
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-1">
                                    <h3 class="text-2xl font-black text-slate-900 tracking-tight uppercase group-hover:text-emerald-600 transition-colors">
                                        {{ $booking->campsite->name }}
                                    </h3>
                                    <div class="h-1.5 w-1.5 rounded-full bg-emerald-300"></div>
                                    <span class="text-[10px] font-black text-emerald-600 uppercase tracking-[0.2em]">
                                        {{ strtolower($booking->status) == 'success' ? 'TERKONFIRMASI' : 'MENUNGGU' }}
                                    </span>
                                </div>
                                <p class="text-slate-400 text-[11px] font-bold uppercase tracking-[0.2em] mb-8 flex items-center gap-2">
                                    <span class="w-4 h-[1px] bg-slate-200"></span>
                                    No. Invoice: #{{ $booking->invoice_number }}
                                </p>
                                
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 bg-emerald-50/40 rounded-[2.5rem] p-8 border border-emerald-50/50 backdrop-blur-sm">
                                    <div>
                                        <p class="text-[9px] font-black text-emerald-800/40 uppercase tracking-widest mb-2">Check-In</p>
                                        <p class="text-slate-800 font-black">{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-black text-emerald-800/40 uppercase tracking-widest mb-2">Check-Out</p>
                                        <p class="text-slate-800 font-black">{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-black text-emerald-800/40 uppercase tracking-widest mb-2">Anggota</p>
                                        <p class="text-slate-800 font-black text-lg">{{ $booking->guest_count }} <span class="text-[10px] text-slate-400 font-medium">Pax</span></p>
                                    </div>
                                    <div class="md:text-right">
                                        <p class="text-[9px] font-black text-emerald-800/40 uppercase tracking-widest mb-2">Total Harga</p>
                                        <p class="text-emerald-600 font-black text-2xl tracking-tighter">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Status & Action Button --}}
                            <div class="flex flex-col justify-between md:items-end gap-6 md:w-60">
                                {{-- Status Indicator --}}
                                <div class="inline-flex items-center gap-3 px-5 py-3 rounded-2xl border-2 transition-colors duration-300
                                    {{ strtolower($booking->status) == 'success' ? 'bg-emerald-50 border-emerald-100 text-emerald-700' : 'bg-amber-50 border-amber-100 text-amber-700' }}">
                                    <span class="relative flex h-2.5 w-2.5">
                                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 {{ strtolower($booking->status) == 'success' ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                                      <span class="relative inline-flex rounded-full h-2.5 w-2.5 {{ strtolower($booking->status) == 'success' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    </span>
                                    <span class="text-[10px] font-black uppercase tracking-[0.2em]">
                                        {{ strtolower($booking->status) == 'success' ? 'Pembayaran Selesai' : 'Menunggu Bayar' }}
                                    </span>
                                </div>

                                {{-- Logika Tombol yang Diperbaiki --}}
                                <div class="w-full">
                                    @if(strtolower($booking->status) == 'pending')
                                        <a href="{{ route('booking.success', $booking->id) }}" 
                                           class="inline-block w-full text-center bg-emerald-600 text-white px-8 py-5 rounded-3xl font-black text-xs hover:bg-slate-900 transition-all duration-300 shadow-xl shadow-emerald-200 hover:shadow-slate-300 uppercase tracking-[0.2em] transform active:scale-95">
                                           Lanjutkan Pembayaran
                                        </a>
                                    @elseif(strtolower($booking->status) == 'success' || strtolower($booking->status) == 'settlement')
                                        {{-- Tombol E-Ticket yang sekarang bisa diklik --}}
                                        <a href="{{ route('bookings.ticket', $booking->id) }}" 
                                        class="w-full flex items-center justify-center gap-2 bg-emerald-600 text-white px-8 py-5 rounded-3xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-slate-900 transition-all shadow-lg shadow-emerald-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                            </svg>
                                            Buka E-Ticket
                                        </a>
                                    @else
                                        <div class="w-full text-center bg-red-50 text-red-400 px-8 py-5 rounded-3xl font-black text-[10px] uppercase tracking-[0.2em] border border-red-100">
                                            Transaksi Batal
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        <div class="mt-20 text-center">
            <p class="text-slate-300 text-[10px] font-bold uppercase tracking-[0.5em] hover:text-emerald-600 transition-colors cursor-default">
                PineRiver Family Camp — Nature Calling
            </p>
        </div>
    </div>
</div>
@endsection