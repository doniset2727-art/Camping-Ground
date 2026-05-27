@extends('layouts.user.user')

@section('title', 'Riwayat Petualangan - Skyline Grounds.')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] pt-32 pb-20 px-6 md:px-12">
    <div class="max-w-6xl mx-auto">
        
        {{-- HEADER DASHBOARD --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6">
            <div class="relative">
                <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-600 px-3 py-1.5 rounded-full mb-4">
                    <i class="fas fa-route text-[10px]"></i>
                    <span class="text-[9px] font-black uppercase tracking-[0.2em]">Adventure Logs</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black italic tracking-tighter uppercase text-slate-900 leading-none">
                    Riwayat <span class="text-emerald-500">Petualangan.</span>
                </h1>
                <p class="text-slate-400 mt-3 text-xs font-bold uppercase tracking-widest italic">Skyline Grounds — Puncak, Indonesia</p>
            </div>
            
            <div class="bg-white px-6 py-4 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-50 flex items-center gap-5">
                <div class="w-10 h-10 bg-slate-900 rounded-xl flex items-center justify-center text-white text-sm shadow-lg">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none">Total Logs</p>
                    <p class="text-xl font-black text-slate-900 mt-1 leading-none">{{ $bookings->count() }}</p>
                </div>
            </div>
        </div>

        {{-- LIST RESERVASI --}}
        @if($bookings->count() > 0)
            <div class="grid grid-cols-1 gap-6">
                @foreach($bookings as $booking)
                @php
                    $status = strtolower($booking->status);
                    $isSuccess = in_array($status, ['success', 'settlement', 'capture']);
                    $statusColor = $isSuccess ? 'emerald' : ($status == 'pending' ? 'amber' : 'rose');
                @endphp
                <div class="group bg-white rounded-[2.5rem] p-6 md:p-8 shadow-lg shadow-slate-200/30 border border-white flex flex-col lg:flex-row items-center gap-8 transition-all hover:shadow-2xl hover:-translate-y-1 relative overflow-hidden">
                    
                    {{-- Status Accent Line --}}
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-{{ $statusColor }}-500"></div>

                    {{-- Thumbnail Area --}}
                    <div class="w-full lg:w-40 h-40 rounded-3xl overflow-hidden flex-shrink-0">
                        <img src="{{ asset('uploads/campsites/' . $booking->campsite->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>

                    {{-- Info Grid --}}
                    <div class="flex-grow grid grid-cols-2 md:grid-cols-4 gap-6 w-full">
                        <div class="col-span-2">
                            <span class="text-[8px] font-black text-emerald-500 uppercase tracking-[0.2em] italic">{{ $booking->campsite->category }}</span>
                            <h3 class="text-xl md:text-2xl font-black italic text-slate-900 mt-1 uppercase tracking-tight">{{ $booking->campsite->name }}</h3>
                            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-widest italic">Invoice: #{{ $booking->invoice_number }}</p>
                        </div>

                        <div class="flex flex-col justify-center">
                            <p class="text-[8px] font-black text-slate-300 uppercase tracking-widest leading-none mb-2">Jadwal</p>
                            <p class="text-xs font-black text-slate-700 italic leading-none">
                                {{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} — {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                            </p>
                        </div>

                        <div class="flex flex-col justify-center">
                            <p class="text-[8px] font-black text-slate-300 uppercase tracking-widest leading-none mb-2">Status</p>
                            <div class="flex items-center gap-2">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 bg-{{ $statusColor }}-400"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-{{ $statusColor }}-500"></span>
                                </span>
                                <span class="text-[10px] font-black uppercase italic text-{{ $statusColor }}-600">
                                    {{ $isSuccess ? 'Confirmed' : ucfirst($booking->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Button --}}
                    <div class="w-full lg:w-48">
                        @if($isSuccess)
                            <a href="{{ route('bookings.ticket', $booking->id) }}" class="w-full bg-slate-900 hover:bg-emerald-600 text-white py-4 rounded-2xl transition-all text-center flex items-center justify-center gap-2 shadow-lg group">
                                <i class="fas fa-qrcode text-sm group-hover:rotate-12 transition-transform"></i>
                                <span class="text-[10px] font-black uppercase tracking-widest">E-Ticket</span>
                            </a>
                        @elseif($status == 'pending')
                            <button onclick="payNow('{{ $booking->snap_token }}')" class="w-full bg-amber-500 hover:bg-slate-900 text-white py-4 rounded-2xl transition-all text-center flex items-center justify-center text-[10px] font-black uppercase tracking-widest shadow-lg">
                                Lanjut Bayar
                            </button>
                        @else
                             <span class="block w-full text-center text-[10px] font-black text-slate-300 uppercase italic">Expired / Cancel</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @else
            {{-- EMPTY STATE --}}
            <div class="bg-white rounded-[3rem] p-16 border-2 border-dashed border-slate-100 flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-6">
                    <i class="fas fa-mountain text-3xl"></i>
                </div>
                <h3 class="text-xl font-black italic text-slate-400 uppercase tracking-widest">Belum Ada Jejak</h3>
                <a href="{{ route('home') }}#explore" class="mt-8 bg-emerald-600 text-white px-8 py-4 rounded-full text-[10px] font-black uppercase tracking-widest italic shadow-xl">Jelajahi Sekarang</a>
            </div>
        @endif
    </div>
</div>

{{-- SCRIPT MIDTRANS SNAP --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script>
    function payNow(snapToken) {
        if(!snapToken) {
            alert('Maaf, Token pembayaran tidak ditemukan. Silakan hubungi admin Skyline.');
            return;
        }

        window.snap.pay(snapToken, {
            onSuccess: function(result) {
                console.log(result);
                window.location.reload(); 
            },
            onPending: function(result) {
                console.log(result);
                window.location.reload();
            },
            onError: function(result) {
                console.log(result);
                alert("Pembayaran gagal, silakan coba lagi atau cek koneksi internet kamu.");
            },
            onClose: function() {
                console.log('Customer closed the popup without finishing the payment');
            }
        });
    }
</script>
@endsection