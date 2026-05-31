@extends('layouts.user.user')

@section('title', 'Riwayat Petualangan - Skyline Grounds.')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] pt-32 pb-20 px-6 md:px-12">
    <div class="max-w-6xl mx-auto">
        
        {{-- NOTIFIKASI ALERTS GLOBAL (Gaya DaisyUI Modern) --}}
        <div class="w-full max-w-xl mx-auto mb-6">
            @if(session('success'))
                <div class="alert alert-success rounded-2xl shadow-md py-3 text-xs font-black text-white flex items-center gap-2 justify-center italic animate-bounce">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->has('review_error'))
                <div class="alert alert-error rounded-2xl shadow-md py-3 text-xs font-black text-white flex items-center gap-2 justify-center italic">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first('review_error') }}</span>
                </div>
            @endif
        </div>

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
                    $isSuccess = in_array($status, ['success', 'settlement', 'capture', 'checked_in']);
                    $isExpired = ($status == 'pending' && \Carbon\Carbon::parse($booking->created_at)->addHour()->isPast());
                    
                    if ($isSuccess) {
                        $bgLine  = 'bg-emerald-500';
                        $bgDot   = 'bg-emerald-400';
                        $textCls = 'text-emerald-600';
                    } elseif ($status == 'pending' && !$isExpired) {
                        $bgLine  = 'bg-amber-500';
                        $bgDot   = 'bg-amber-400';
                        $textCls = 'text-amber-600';
                    } else {
                        $bgLine  = 'bg-rose-500';
                        $bgDot   = 'bg-rose-400';
                        $textCls = 'text-rose-600';
                    }

                    // FIX: Standardisasi Single Source of Truth
                    $siteData = $booking->campingGround;
                @endphp
                <div class="group bg-white rounded-[2.5rem] p-6 md:p-8 shadow-lg shadow-slate-200/30 border border-white flex flex-col lg:flex-row items-center gap-8 transition-all hover:shadow-2xl hover:-translate-y-1 relative overflow-hidden">
                    
                    {{-- Status Accent Line --}}
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $bgLine }}"></div>

                    {{-- Thumbnail Area --}}
                    <div class="w-full lg:w-40 h-40 rounded-3xl overflow-hidden flex-shrink-0 bg-slate-100">
                        <img src="{{ asset('uploads/campsites/' . ($siteData->image ?? 'default.jpeg')) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Campsite Image">
                    </div>

                    {{-- Info Grid --}}
                    <div class="flex-grow grid grid-cols-2 md:grid-cols-4 gap-6 w-full">
                        <div class="col-span-2">
                            <span class="text-[8px] font-black text-emerald-500 uppercase tracking-[0.2em] italic">{{ $siteData->category ?? 'Premium' }}</span>
                            <h3 class="text-xl md:text-2xl font-black italic text-slate-900 mt-1 uppercase tracking-tight">{{ $siteData->name ?? 'Skyline Ground Slot' }}</h3>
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
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 {{ $bgDot }}"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 {{ $bgLine }}"></span>
                                </span>
                                <span class="text-[10px] font-black uppercase italic {{ $textCls }}">
                                    @if($isSuccess)
                                        Confirmed
                                    @elseif($isExpired)
                                        Expired
                                    @else
                                        {{ ucfirst($booking->status) }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Button Area --}}
                    <div class="w-full lg:w-48">
                        @if($isSuccess)
                            <div class="flex flex-col gap-2 w-full">
                                {{-- Tombol E-Ticket --}}
                                <a href="{{ route('booking.ticket', $booking->id) }}" class="w-full bg-slate-900 hover:bg-emerald-600 text-white py-3.5 rounded-2xl transition-all text-center flex items-center justify-center gap-2 shadow-lg group border-none no-underline">
                                    <i class="fas fa-qrcode text-sm group-hover:rotate-12 transition-transform"></i>
                                    <span class="text-[10px] font-black uppercase tracking-widest">E-Ticket</span>
                                </a>

                                {{-- SINKRONISASI REVIEW (Refactor dari N+1 Query Manual) --}}
                                @php
                                    // Idealnya ini menggunakan Eager Loading dari controller ($booking->review)
                                    // Sebagai mitigasi sementara jika relasi belum tersedia, kita isolasi query-nya
                                    $alreadyReviewed = false;
                                    if ($siteData) {
                                        $alreadyReviewed = \App\Models\Review::where('user_id', auth()->id())
                                            ->where('camping_ground_id', $siteData->id)
                                            ->exists();
                                    }
                                @endphp

                                @if($siteData)
                                    @if(!$alreadyReviewed)
                                        <label for="modal-review-{{ $booking->id }}" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3.5 rounded-2xl transition-all text-center flex items-center justify-center gap-2 shadow-md text-[10px] font-black uppercase tracking-widest cursor-pointer">
                                            <i class="fas fa-star text-xs"></i>
                                            Beri Ulasan
                                        </label>
                                    @else
                                        <span class="w-full text-center text-[10px] font-black text-slate-400 bg-slate-100 py-3 rounded-2xl uppercase italic border border-slate-200/40 inline-block">
                                            Sudah Diulas
                                        </span>
                                    @endif
                                @endif
                            </div>
                        @elseif($status == 'pending')
                            @if($isExpired)
                                <span class="block w-full text-center text-[10px] font-black text-rose-500 bg-rose-50 border border-rose-100 py-4 rounded-2xl uppercase italic">
                                    Expired / Cancel
                                </span>
                            @else
                                <button onclick="payNow('{{ $booking->snap_token }}')" class="w-full bg-amber-500 hover:bg-slate-900 text-white py-4 rounded-2xl transition-all text-center flex items-center justify-center text-[10px] font-black uppercase tracking-widest shadow-lg border-none cursor-pointer">
                                    Lanjut Bayar
                                </button>
                            @endif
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
                <a href="{{ url('/') }}#explore" class="mt-8 bg-emerald-600 text-white px-8 py-4 rounded-full text-[10px] font-black uppercase tracking-widest italic shadow-xl no-underline">Jelajahi Sekarang</a>
            </div>
        @endif
    </div>
</div>

{{-- LOOPING POP-UP MODAL DAISYUI UNTUK FORM INPUT REVIEW --}}
@foreach($bookings as $booking)
    @php
        // FIX: Standardisasi Relasi
        $siteData = $booking->campingGround;
    @endphp
    @if($siteData)
        <input type="checkbox" id="modal-review-{{ $booking->id }}" class="modal-toggle" />
        <div class="modal modal-bottom sm:modal-middle">
            <div class="modal-box bg-white rounded-[2.5rem] p-8 border border-slate-100 text-left">
                <h3 class="text-xl font-black italic text-slate-900 uppercase tracking-tight mb-2">
                    Ulas <span class="text-emerald-500">{{ $siteData->name }}</span>
                </h3>
                <p class="text-xs text-slate-400 font-medium mb-6 leading-relaxed">Bagikan pengalaman serumu selama berkemah di slot eksklusif Skyline Grounds ini kepada penjelajah lainnya!</p>
                
                <form action="{{ route('review.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="camping_ground_id" value="{{ $siteData->id }}">
                    
                    {{-- INPUT BINTANG RATING JALUR DAISYUI --}}
                    <div class="form-control mb-6">
                        <label class="label mb-2">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Berikan Rating Bintang</span>
                        </label>
                        <div class="rating rating-lg gap-2">
                            <input type="radio" name="rating" value="1" class="mask mask-star-2 bg-amber-400" />
                            <input type="radio" name="rating" value="2" class="mask mask-star-2 bg-amber-400" />
                            <input type="radio" name="rating" value="3" class="mask mask-star-2 bg-amber-400" />
                            <input type="radio" name="rating" value="4" class="mask mask-star-2 bg-amber-400" />
                            <input type="radio" name="rating" value="5" class="mask mask-star-2 bg-amber-400" checked />
                        </div>
                    </div>

                    {{-- INPUT TEKS KOTAK ULASAN --}}
                    <div class="form-control mb-6 relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">ULASAN ANDA</span>
                        {{-- FIX XSS: Memastikan tidak ada eksekusi HTML sembarangan di placeholder --}}
                        <textarea name="comment" rows="3" class="textarea textarea-bordered w-full rounded-2xl focus:outline-emerald-500 font-bold text-slate-800 border-slate-200 text-sm pt-4 leading-relaxed" placeholder="Contoh: Pemandangannya luar biasa indah, udaranya sejuk, dan fasilitas kamar mandi sangat bersih. Sangat direkomendasikan!" required></textarea>
                    </div>

                    {{-- TOMBOL AKSI MODAL --}}
                    <div class="modal-action gap-3">
                        <label for="modal-review-{{ $booking->id }}" class="btn bg-slate-100 hover:bg-slate-200 text-slate-600 border-none rounded-xl px-6 cursor-pointer">Batal</label>
                        <button type="submit" class="btn bg-emerald-500 hover:bg-emerald-600 text-white border-none rounded-xl px-6 font-black tracking-wider cursor-pointer">KIRIM REVIEWS</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endforeach

{{-- SCRIPT MIDTRANS SNAP --}}
{{-- FIX: Dynamic Script URL based on Environment and Safe Client Key call via Config --}}
@php
    $midtransIsProduction = config('services.midtrans.is_production', false);
    $midtransScriptUrl = $midtransIsProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp
<script src="{{ $midtransScriptUrl }}" data-client-key="{{ config('services.midtrans.client_key') ?? config('midtrans.client_key') }}"></script>
<script>
    function payNow(snapToken) {
        if(!snapToken) {
            alert('Maaf, Token pembayaran tidak ditemukan. Silakan hubungi admin Skyline.');
            return;
        }

        window.snap.pay(snapToken, {
            onSuccess: function(result) {
                window.location.reload(); 
            },
            onPending: function(result) {
                window.location.reload();
            },
            onError: function(result) {
                alert("Pembayaran gagal, silakan coba lagi atau cek koneksi internet kamu.");
            },
            onClose: function() {
                console.log('Customer closed the popup without finishing the payment');
            }
        });
    }
</script>
@endsection