<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $booking->invoice_number }} - Skyline Grounds</title>
    {{-- Tailwind CSS & Google Fonts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background-color: white !important; padding: 0 !important; }
            .invoice-card { box-shadow: none !important; border: none !important; margin-top: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen antialiased py-12 px-4 sm:px-6">

    <div class="invoice-card max-w-3xl mx-auto p-8 sm:p-12 bg-white shadow-xl rounded-[2.5rem] border border-slate-100 relative overflow-hidden">
        
        {{-- Tombol Aksi (Otomatis Hilang saat di-Print) --}}
        <div class="flex justify-between items-center mb-10 no-print">
            <a href="{{ route('bookings.history') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-400 hover:text-slate-900 transition-colors no-underline">
                <i class="fas fa-arrow-left"></i> Kembali ke Riwayat
            </a>
            <button onclick="window.print()" class="px-6 py-2.5 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-emerald-600 transition-all shadow-md">
                <i class="fas fa-print mr-2"></i> Cetak Dokumen
            </button>
        </div>

        {{-- Header: Logo & Judul Utama --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-slate-100 pb-8 mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-900 italic tracking-tighter uppercase">
                    Skyline<span class="text-emerald-500">Grounds.</span>
                </h1>
                <p class="text-[9px] text-slate-400 font-black uppercase tracking-[0.2em] mt-1">E-Receipt / Bukti Pembayaran Resmi</p>
            </div>
            <div class="sm:text-right">
                <h2 class="text-sm font-black text-slate-900 font-mono tracking-tight">#{{ $booking->invoice_number }}</h2>
                <p class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $booking->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
        </div>

        {{-- Grid Info Pelanggan & Status --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-10">
            <div>
                <h3 class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2 italic">Diterbitkan Untuk</h3>
                <p class="text-sm font-black text-slate-900">{{ $booking->user->first_name }} {{ $booking->user->last_name }}</p>
                <p class="text-xs text-slate-500 font-medium mt-1">{{ $booking->user->email }}</p>
                <p class="text-xs text-slate-500 font-medium">{{ $booking->user->phone ?? '-' }}</p>
            </div>
            <div class="sm:text-right">
                <h3 class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2 italic">Status Transaksi</h3>
                <span class="inline-block px-4 py-1.5 text-[9px] font-black uppercase tracking-wider rounded-full 
                    {{ in_array(strtolower($booking->status), ['success', 'settlement', 'checked_in']) ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-amber-50 text-amber-600 border border-amber-100' }}">
                    {{ strtolower($booking->status) == 'success' || strtolower($booking->status) == 'settlement' ? 'Lunas / Paid' : strtoupper($booking->status) }}
                </span>
            </div>
        </div>

        {{-- Kalkulasi Durasi --}}
        @php
            $checkIn = \Carbon\Carbon::parse($booking->check_in);
            $checkOut = \Carbon\Carbon::parse($booking->check_out);
            $hours = $checkIn->diffInHours($checkOut);
            $days = (int) ceil($hours / 24);
            $days = $days < 1 ? 1 : $days;
            
            $campsite = $booking->campingGround;
            $isHibrida = $campsite && $campsite->category === 'Open Space';
            
            $baseSubtotal = 0;
        @endphp

        {{-- Tabel Rincian Pembelian --}}
        <div class="overflow-x-auto mb-10">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[9px] font-black text-slate-400 uppercase tracking-widest">
                        <th class="py-4">Item & Deskripsi Area</th>
                        <th class="py-4 text-center">Durasi / Qty</th>
                        <th class="py-4 text-right">Total Biaya</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700">
                    
                    @if($isHibrida)
                        {{-- BARIS 1: SEWA LAHAN (OPEN SPACE) --}}
                        @php
                            $biayaLahan = ($campsite->price_per_night ?? 0) * ($booking->slot_count ?? 1) * $days;
                            $baseSubtotal += $biayaLahan;
                        @endphp
                        <tr class="border-b border-slate-50">
                            <td class="py-6 max-w-xs">
                                <p class="font-black text-slate-900 text-sm uppercase tracking-tight">Sewa Lahan: {{ $campsite->name }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-1.5 italic">
                                    <i class="far fa-clock mr-1"></i> {{ $checkIn->format('d M Y, H:i') }} — {{ $checkOut->format('d M Y, H:i') }}
                                </p>
                                <p class="text-[10px] text-sky-500 font-bold uppercase tracking-wider mt-1 italic">
                                    <i class="fas fa-campground mr-1"></i> {{ $booking->slot_count ?? 1 }} Kavling / Lahan
                                </p>
                            </td>
                            <td class="py-6 text-center font-bold text-slate-800">
                                {{ $days }} Malam
                            </td>
                            <td class="py-6 text-right font-black text-slate-900 text-sm">
                                Rp {{ number_format($biayaLahan, 0, ',', '.') }}
                            </td>
                        </tr>

                        {{-- BARIS 2: TIKET MASUK ORANG (OPEN SPACE) --}}
                        @if(($campsite->ticket_price ?? 0) > 0)
                        @php
                            $biayaTiket = ($campsite->ticket_price ?? 0) * $booking->guest_count;
                            $baseSubtotal += $biayaTiket;
                        @endphp
                        <tr class="border-b border-slate-50">
                            <td class="py-6 max-w-xs">
                                <p class="font-black text-slate-900 text-sm uppercase tracking-tight">Tiket Masuk Area</p>
                                <p class="text-[10px] text-emerald-500 font-bold uppercase tracking-wider mt-1.5 italic">
                                    <i class="far fa-user mr-1"></i> {{ $booking->guest_count }} Penjelajah / Guests
                                </p>
                            </td>
                            <td class="py-6 text-center font-bold text-slate-800">
                                -
                            </td>
                            <td class="py-6 text-right font-black text-slate-900 text-sm">
                                Rp {{ number_format($biayaTiket, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endif

                    @else
                        {{-- BARIS TUNGGAL: SEWA AREA PRIVAT --}}
                        @php
                            $biayaPrivat = ($campsite->price_per_night ?? 0) * $days;
                            $baseSubtotal += $biayaPrivat;
                        @endphp
                        <tr class="border-b border-slate-50">
                            <td class="py-6 max-w-xs">
                                <p class="font-black text-slate-900 text-sm uppercase tracking-tight">Sewa Area Privat: {{ $campsite->name ?? 'Premium Campsite Slot' }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-1.5 italic">
                                    <i class="far fa-calendar-alt mr-1"></i> {{ $checkIn->format('d M Y') }} — {{ $checkOut->format('d M Y') }}
                                </p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-1 italic">
                                    <i class="far fa-user mr-1"></i> {{ $booking->guest_count }} Penjelajah / Guests
                                </p>
                            </td>
                            <td class="py-6 text-center font-bold text-slate-800">
                                {{ $days }} Malam
                            </td>
                            <td class="py-6 text-right font-black text-slate-900 text-sm">
                                Rp {{ number_format($biayaPrivat, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endif

                    {{-- FITUR BARU: BARIS TAMBAHAN UNTUK SETIAP ALAT YANG DISEWA --}}
                    @if(isset($booking->equipments) && $booking->equipments->count() > 0)
                        
                        {{-- Header Kecil Pembatas --}}
                        <tr>
                            <td colspan="3" class="py-4">
                                <div class="flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-widest mt-2">
                                    <div class="h-px bg-slate-200 flex-grow"></div>
                                    <span>Penyewaan Perlengkapan</span>
                                    <div class="h-px bg-slate-200 flex-grow"></div>
                                </div>
                            </td>
                        </tr>

                        {{-- Looping Alat (DISESUAIKAN) --}}
                        @foreach($booking->equipments as $item)
                        <tr class="border-b border-slate-50">
                            <td class="py-4 max-w-xs pl-4 border-l-2 border-emerald-500">
                                <p class="font-black text-slate-800 text-xs tracking-tight">{{ $item->name }}</p>
                                <p class="text-[9px] text-slate-400 font-bold tracking-wider mt-1">
                                    {{-- Tambahkan teks "/ malam" agar hitungannya logis --}}
                                    @ Rp {{ number_format($item->pivot->price_per_unit, 0, ',', '.') }} / malam
                                </p>
                            </td>
                            <td class="py-4 text-center">
                                <p class="font-bold text-slate-800 text-xs">{{ $item->pivot->quantity }} Pcs</p>
                                {{-- Menegaskan durasi pemakaian --}}
                                <p class="text-[9px] text-sky-500 font-bold tracking-widest uppercase italic mt-0.5">{{ $days }} Malam</p>
                            </td>
                            <td class="py-4 text-right font-black text-slate-800 text-xs">
                                Rp {{ number_format($item->pivot->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    @endif

                </tbody>
                <tfoot>
                    <tr class="text-right border-t-2 border-slate-100">
                        <td colspan="2" class="py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Grand Total</td>
                        <td class="py-6 font-black text-xl text-emerald-600 italic">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Kotak Detail Pembayaran --}}
        <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 mb-10">
            <h4 class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-3 italic">Konfirmasi Pembayaran</h4>
            <div class="flex justify-between text-xs font-bold text-slate-900">
                <span class="text-slate-400 font-medium">Metode Pembayaran:</span>
                <span class="font-black italic text-slate-900 uppercase tracking-tight">
                    <i class="fab fa-buffer mr-1 text-emerald-500"></i> {{ $booking->payment_method_label ?? ($booking->payment_method ?? 'TRANSFER') }}
                </span>
            </div>
        </div>

        {{-- Pesan Penutup --}}
        <div class="text-center border-t border-slate-100 pt-8 mt-8">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Terima kasih telah menjelajah bersama Skyline Grounds</p>
            <p class="text-[9px] text-slate-300 font-bold uppercase mt-1">Simpan e-receipt ini sebagai bukti check-in digital yang sah di area resepsionis kami.</p>
        </div>

    </div>

</body>
</html>