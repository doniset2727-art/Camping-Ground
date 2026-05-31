@extends('layouts.user.user')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-24 px-4">
    <div class="max-w-md w-full bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-gray-100 p-10 text-center">
        
        @php
            // FIX: Standardisasi Single Source of Truth
            $siteData = $booking->campingGround;
        @endphp

        {{-- FIX: Memperluas cakupan status sukses sesuai standar Midtrans & Admin --}}
        @if(in_array(strtolower($booking->status), ['success', 'settlement', 'capture', 'checked_in']))
            {{-- ========================================== --}}
            {{-- TAMPILAN JIKA PEMBAYARAN SUDAH BERHASIL    --}}
            {{-- ========================================== --}}
            <div class="w-24 h-24 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-8 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h1 class="text-3xl font-black italic text-slate-900 uppercase tracking-tighter mb-2">
                PEMBAYARAN BERHASIL!
            </h1>
            <p class="text-slate-400 font-medium mb-10 leading-relaxed">
                Terima kasih! Pembayaran kamu sudah kami terima. Slot <span class="text-emerald-600 font-bold">{{ $siteData->name ?? 'Skyline Ground' }}</span> sudah resmi milikmu.
            </p>

            <div class="bg-emerald-50 rounded-3xl p-6 mb-10 text-left space-y-3 border border-emerald-100">
                <div class="flex justify-between border-b border-emerald-200/50 pb-2">
                    <span class="text-[10px] font-black text-emerald-800/40 uppercase tracking-widest">Status</span>
                    <span class="text-xs font-black text-emerald-600 uppercase">Sudah Lunas</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[10px] font-black text-emerald-800/40 uppercase tracking-widest">Invoice</span>
                    <span class="text-xs font-black text-slate-900 uppercase">{{ $booking->invoice_number }}</span>
                </div>
            </div>

            <a href="{{ route('bookings.history') }}" class="btn btn-block h-16 rounded-2xl bg-slate-900 text-white font-black text-lg border-none shadow-xl hover:bg-slate-800 transition-all hover:scale-105 uppercase mb-4 flex items-center justify-center no-underline">
                Lihat Riwayat Pesanan
            </a>

        @else
            {{-- ========================================== --}}
            {{-- TAMPILAN JIKA MASIH MENUNGGU PEMBAYARAN    --}}
            {{-- ========================================== --}}
            <div class="w-24 h-24 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-8 shadow-inner animate-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <h1 class="text-3xl font-black italic text-slate-900 uppercase tracking-tighter mb-2">
                PESANAN DIBUAT!
            </h1>
            <p class="text-slate-400 font-medium mb-10 leading-relaxed">
                Selesaikan pembayaran sekarang untuk mengamankan slot <span class="text-emerald-600 font-bold">{{ $siteData->name ?? 'Skyline Ground' }}</span> kamu sebelum hangus!
            </p>

            <div class="bg-gray-50 rounded-3xl p-6 mb-10 text-left space-y-3 border border-gray-100">
                <div class="flex justify-between border-b border-gray-200 pb-2">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Metode</span>
                    <span class="text-xs font-black text-slate-900 uppercase">Midtrans Gateway</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Tagihan</span>
                    <span class="text-sm font-black text-emerald-600 uppercase">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <button id="pay-button" class="w-full h-16 rounded-2xl bg-emerald-600 text-white font-black text-lg border-none shadow-xl shadow-emerald-200 transition-all hover:scale-105 uppercase mb-4 cursor-pointer">
                Bayar Sekarang
            </button>
        @endif
        
        <a href="{{ route('home') }}" class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] hover:text-emerald-600 transition-colors no-underline">Kembali ke Beranda</a>
    </div>
</div>

{{-- FIX: Dynamic Script URL based on Environment and Safe Client Key call via Config --}}
@php
    $midtransIsProduction = config('services.midtrans.is_production', false);
    $midtransScriptUrl = $midtransIsProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
    $clientKey = config('services.midtrans.client_key') ?? config('midtrans.client_key');
@endphp
<script src="{{ $midtransScriptUrl }}" data-client-key="{{ $clientKey }}"></script>

<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    if(payButton) {
        payButton.addEventListener('click', function () {
            window.snap.pay('{{ $booking->snap_token }}', {
                onSuccess: function(result){
                    window.location.href = "{{ route('bookings.history') }}";
                },
                onPending: function(result){
                    alert("Pesanan kamu menunggu pembayaran. Silakan cek email atau aplikasi pembayaran kamu.");
                    window.location.href = "{{ route('bookings.history') }}";
                },
                onError: function(result){
                    alert("Terjadi kesalahan teknis pada pembayaran.");
                    location.reload();
                },
                onClose: function(){
                    alert('Kamu menutup jendela pembayaran. Slot belum aman sampai pembayaran selesai!');
                }
            });
        });
    }
</script>
@endsection