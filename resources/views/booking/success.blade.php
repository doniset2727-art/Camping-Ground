@extends('layouts.user.user')

@section('title', 'Status Reservasi - Skyline Grounds')

@section('content')
<div class="min-h-screen bg-slate-50 flex items-center justify-center py-24 px-4 pt-32">
    <div class="max-w-md w-full bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100 p-10 text-center relative">
        
        @php
            $siteData = $booking->campingGround;
            $isOpenSpace = $siteData && $siteData->category === 'Open Space';
            $checkIn = \Carbon\Carbon::parse($booking->check_in);
            $checkOut = \Carbon\Carbon::parse($booking->check_out);
        @endphp

        @if($booking->isPaid() || strtolower($booking->status) == 'checked_in')
            {{-- ========================================== --}}
            {{-- TAMPILAN JIKA PEMBAYARAN SUDAH BERHASIL    --}}
            {{-- ========================================== --}}
            
            {{-- Dekorasi Latar --}}
            <div class="absolute top-0 left-0 w-full h-2 bg-emerald-500"></div>

            <div class="w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-8 shadow-inner border-4 border-white">
                <i class="fas fa-check text-4xl text-emerald-500"></i>
            </div>

            <h1 class="text-2xl font-black italic text-slate-900 uppercase tracking-tighter mb-2">
                Pembayaran Berhasil!
            </h1>
            <p class="text-slate-400 text-xs font-bold mb-8 leading-relaxed">
                Terima kasih! Pembayaran telah diterima. Slot <span class="text-emerald-600 uppercase tracking-tight">{{ $siteData->name ?? 'Skyline Ground' }}</span> sudah resmi menjadi milikmu.
            </p>

            {{-- Detail Rangkuman Transaksi Lunas --}}
            <div class="bg-slate-50 rounded-3xl p-6 mb-8 text-left space-y-4 border border-slate-100">
                <div class="flex justify-between items-end border-b border-slate-200/60 pb-3">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Status</span>
                    <span class="text-[10px] font-black text-emerald-600 uppercase flex items-center gap-1">
                        <i class="fas fa-shield-check"></i> Lunas
                    </span>
                </div>
                <div class="flex justify-between items-end border-b border-slate-200/60 pb-3">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Jadwal Tiba</span>
                    <span class="text-[10px] font-black text-slate-900 uppercase tracking-tight">{{ $checkIn->format($isOpenSpace ? 'd M Y, H:i' : 'd M Y') }}</span>
                </div>
                @if($isOpenSpace)
                <div class="flex justify-between items-end border-b border-slate-200/60 pb-3">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Lahan</span>
                    <span class="text-[10px] font-black text-sky-600 uppercase tracking-tight">{{ $booking->slot_count }} Kavling</span>
                </div>
                @endif
                <div class="flex justify-between items-end border-b border-slate-200/60 pb-3">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Invoice</span>
                    <span class="text-xs font-black text-slate-900 uppercase tracking-tight">#{{ $booking->invoice_number }}</span>
                </div>
                <div class="flex justify-between items-end">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Metode</span>
                    <span class="text-[10px] font-black text-slate-900 uppercase tracking-tight">{{ $booking->payment_method_label }}</span>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex flex-col gap-3 mb-6">
                <a href="{{ route('bookings.invoice', $booking->id) }}" target="_blank" class="w-full h-14 rounded-2xl bg-emerald-500 text-white font-black text-[11px] border-none shadow-lg shadow-emerald-500/30 hover:bg-emerald-600 transition-all hover:-translate-y-0.5 uppercase flex items-center justify-center gap-2 no-underline">
                    <i class="fas fa-file-invoice"></i> Lihat E-Receipt
                </a>
                <a href="{{ route('bookings.history') }}" class="w-full h-14 rounded-2xl bg-slate-900 text-white font-black text-[11px] border-none shadow-xl hover:bg-slate-800 transition-all hover:-translate-y-0.5 uppercase flex items-center justify-center no-underline">
                    Ke Riwayat Pesanan
                </a>
            </div>

        @else
            {{-- ========================================== --}}
            {{-- TAMPILAN JIKA MASIH MENUNGGU PEMBAYARAN    --}}
            {{-- ========================================== --}}
            
            {{-- Dekorasi Latar --}}
            <div class="absolute top-0 left-0 w-full h-2 bg-amber-500"></div>

            <div class="w-24 h-24 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-8 shadow-inner animate-pulse border-4 border-white">
                <i class="fas fa-wallet text-4xl text-amber-500"></i>
            </div>

            <h1 class="text-2xl font-black italic text-slate-900 uppercase tracking-tighter mb-2">
                Pesanan Dibuat!
            </h1>
            <p class="text-slate-400 text-xs font-bold mb-8 leading-relaxed">
                Segera selesaikan pembayaran untuk mengamankan slot <span class="text-emerald-600 uppercase tracking-tight">{{ $siteData->name ?? 'Skyline Ground' }}</span> kamu sebelum hangus!
            </p>

            {{-- Detail Tagihan (Menampilkan Ringkasan Sebelum Bayar) --}}
            <div class="bg-slate-50 rounded-3xl p-6 mb-8 text-left space-y-4 border border-slate-100">
                <div class="flex justify-between items-end border-b border-slate-200/60 pb-3">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Jadwal Tiba</span>
                    <span class="text-[10px] font-black text-slate-900 uppercase tracking-tight">{{ $checkIn->format($isOpenSpace ? 'd M Y, H:i' : 'd M Y') }}</span>
                </div>
                @if($isOpenSpace)
                <div class="flex justify-between items-end border-b border-slate-200/60 pb-3">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Lahan</span>
                    <span class="text-[10px] font-black text-sky-600 uppercase tracking-tight">{{ $booking->slot_count }} Kavling</span>
                </div>
                @endif
                <div class="flex justify-between items-end border-b border-slate-200/60 pb-3">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Tamu</span>
                    <span class="text-[10px] font-black text-slate-900 uppercase tracking-tight">{{ $booking->guest_count }} Orang</span>
                </div>
                <div class="flex justify-between items-end">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Total Tagihan</span>
                    <span class="text-sm font-black text-emerald-600 uppercase italic">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <button id="pay-button" class="w-full h-14 rounded-2xl bg-emerald-600 text-white font-black text-[11px] tracking-widest border-none shadow-xl shadow-emerald-200 transition-all hover:-translate-y-0.5 uppercase mb-6 cursor-pointer flex justify-center items-center gap-2">
                Bayar Sekarang <i class="fas fa-arrow-right"></i>
            </button>
        @endif
        
        <a href="{{ route('home') }}" class="text-[9px] font-black text-slate-300 uppercase tracking-[0.2em] hover:text-emerald-600 transition-colors no-underline">
            Kembali ke Beranda
        </a>
    </div>
</div>

{{-- Dynamic Script URL based on Environment and Safe Client Key call via Config --}}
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
                    alert("Pesanan kamu menunggu pembayaran. Silakan cek aplikasi pembayaran kamu.");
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