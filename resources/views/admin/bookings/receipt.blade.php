<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran #{{ $booking->invoice_number }}</title>
    <style>
        /* Pengaturan Standar Kertas Thermal (Fokus 58mm) */
        @page {
            margin: 0;
            size: 58mm auto; /* Spesifik untuk printer 58mm */
        }
        body {
            font-family: 'Courier New', Courier, monospace; 
            font-size: 11px; /* Dikecilkan sedikit agar muat di 58mm */
            line-height: 1.3;
            color: #000;
            background-color: #fff;
            margin: 0;
            padding: 10px;
            width: 58mm; /* Disesuaikan untuk kertas 58mm */
            max-width: 100%;
            box-sizing: border-box;
        }

        /* Desain Header Struk */
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 14px;
            font-weight: bold;
            margin: 0 0 4px 0;
            text-transform: uppercase;
        }
        .header p {
            font-size: 9px;
            margin: 0;
            color: #000;
        }

        /* Garis Pemisah Khas Struk Kasir */
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        /* Tabel Data Transaksi */
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            font-size: 10px;
            padding: 1px 0;
            vertical-align: top;
            word-break: break-all;
        }
        .info-table td:first-child {
            width: 35%;
            word-break: normal;
        }

        /* Rincian Belanjaan / Slot */
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .item-table th {
            font-size: 10px;
            border-bottom: 1px dashed #000;
            text-align: left;
            padding-bottom: 3px;
        }
        .item-table td {
            font-size: 10px;
            padding: 3px 0;
            vertical-align: top;
        }
        .item-table td:first-child {
            width: 65%;
        }
        .text-right {
            text-align: right;
        }

        /* Indentasi khusus untuk sewa alat dan tiket */
        .indent-item {
            padding-left: 8px !important;
            font-size: 9px !important;
        }

        /* Bagian Total & Status Lunas */
        .total-section {
            margin-top: 5px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .total-price {
            font-size: 12px;
        }
        .status-badge {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            border: 1px solid #000;
            padding: 4px;
            margin: 10px 0 5px 0;
            text-transform: uppercase;
        }

        /* Footer Struk */
        .footer {
            text-align: center;
            font-size: 9px;
            margin-top: 10px;
        }

        @media print {
            body {
                margin: 0 !important;
                padding: 5px !important;
                width: 58mm; 
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    {{-- 1. HEADER TOKO/TEMPAT --}}
    <div class="header">
        <h1>Skyline Grounds</h1>
        <p>Kawasan Wisata Puncak</p>
        <p>Telp: +62 812-3456-7890</p>
    </div>

    <div class="divider"></div>

    {{-- 2. INFORMASI NOTA / INVOICE --}}
    <table class="info-table">
        <tr>
            <td>No.Struk</td>
            <td>: {{ $booking->invoice_number }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: {{ $booking->created_at->format('d/m/y H:i') }}</td>
        </tr>
        <tr>
            <td>Tamu</td>
            <td>: {{ Str::limit($booking->user->first_name . ' ' . $booking->user->last_name, 15) }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>: {{ auth()->user()->first_name }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    {{-- 3. RINCIAN ITEM / AREA CAMPING --}}
    <table class="item-table">
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                // 1. Logika Waktu & Kategori
                $checkIn = \Carbon\Carbon::parse($booking->check_in);
                $checkOut = \Carbon\Carbon::parse($booking->check_out);
                $nights = $checkIn->diffInDays($checkOut) ?: 1; // Minimal 1 malam
                $isOpenSpace = $booking->campingGround->category === 'Open Space';
                
                // 2. Hitung Harga Area
                $slotCount = $isOpenSpace ? ($booking->slot_count ?? 1) : 1;
                $areaPricePerNight = $booking->campingGround->price_per_night;
                $totalAreaPrice = $areaPricePerNight * $nights * $slotCount;

                // 3. Hitung Harga Sewa Alat
                $totalEquipmentPrice = 0;
                if($booking->equipments->isNotEmpty()){
                    foreach($booking->equipments as $equipment) {
                        $totalEquipmentPrice += ($equipment->price * $equipment->pivot->quantity);
                    }
                }

                // 4. Hitung Harga Tiket Tamu (Deduksi Terbalik)
                $totalTicketPrice = $booking->total_price - $totalAreaPrice - $totalEquipmentPrice;
                $guestCount = $booking->guest_count ?? 1;
                $ticketUnitPrice = $totalTicketPrice > 0 ? ($totalTicketPrice / $guestCount) : 0;
            @endphp
            
            {{-- List Area Camping --}}
            <tr>
                <td>
                    <b>{{ $booking->campingGround->name }}</b><br>
                    @if($isOpenSpace)
                        {{ $slotCount }} Area x {{ $nights }} Mlm x {{ number_format($areaPricePerNight, 0, ',', '.') }}<br>
                    @else
                        {{ $nights }} Mlm x {{ number_format($areaPricePerNight, 0, ',', '.') }}<br>
                    @endif
                    
                    {{-- UPDATE: Jam Check In & Check Out lebih detail --}}
                    <div style="font-size: 9px; margin-top: 3px; border-top: 1px dotted #ccc; padding-top: 3px;">
                        In : {{ $checkIn->format('d/m/y H:i') }}<br>
                        Out: {{ $checkOut->format('d/m/y H:i') }}
                    </div>
                </td>
                <td class="text-right" style="vertical-align: bottom;">
                    Rp {{ number_format($totalAreaPrice, 0, ',', '.') }}
                </td>
            </tr>

            {{-- 🟠 TIKET MASUK TAMU --}}
            @if($totalTicketPrice > 0)
                <tr>
                    <td colspan="2" style="padding-top: 5px; font-weight: bold; font-size: 9px;">-- Tiket Masuk --</td>
                </tr>
                <tr>
                    <td class="indent-item">
                        Tiket Tamu<br>
                        {{ $guestCount }} Org x {{ number_format($ticketUnitPrice, 0, ',', '.') }}
                    </td>
                    <td class="text-right" style="vertical-align: bottom; font-size: 10px;">
                        Rp {{ number_format($totalTicketPrice, 0, ',', '.') }}
                    </td>
                </tr>
            @endif

            {{-- 🟢 SEWA ALAT --}}
            @if($booking->equipments->isNotEmpty())
                <tr>
                    <td colspan="2" style="padding-top: 5px; font-weight: bold; font-size: 9px;">-- Sewa Alat --</td>
                </tr>
                @foreach($booking->equipments as $equipment)
                    <tr>
                        <td class="indent-item">
                            {{ $equipment->name }}<br>
                            {{ $equipment->pivot->quantity }} x {{ number_format($equipment->price, 0, ',', '.') }}
                        </td>
                        <td class="text-right" style="vertical-align: bottom; font-size: 10px;">
                            Rp {{ number_format($equipment->price * $equipment->pivot->quantity, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>

    <div class="divider"></div>

    {{-- 4. TOTAL & STATUS FINANSIAL --}}
    <div class="total-section">
        <div class="total-row">
            <span>Grand Total:</span>
            <span class="total-price">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
        </div>
    </div>

    @php
        // Ubah status pembayaran dari payment gateway agar ramah dibaca
        $statusPrint = strtoupper($booking->status);
        if (in_array(strtolower($booking->status), ['success', 'settlement', 'capture'])) {
            $statusPrint = 'LUNAS';
        }
    @endphp

    <div class="status-badge">
        *** {{ $statusPrint }} ***
    </div>

    @php
        $methodDetail = strtoupper($booking->payment_method ?? 'MANUAL');
        $method = match($booking->payment_type ?? '') {
            'bank_transfer' => 'TRF ' . $methodDetail,
            'gopay'         => 'GOPAY',
            'shopeepay'     => 'SHOPEE',
            'credit_card'   => 'CC',
            'cstore'        => $methodDetail,
            'qris'          => 'QRIS',
            'akulaku'       => 'AKULAKU',
            'kredivo'       => 'KREDIVO',
            'dana'          => 'DANA',
            'ovo'           => 'OVO',
            default         => $methodDetail,
        };
    @endphp

    <p style="font-size: 9px; text-align: center; margin: 0 0 10px 0;">
        Metode: {{ $method }}
    </p>

    <div class="divider"></div>

    {{-- 5. FOOTER / NOTA OPERASIONAL --}}
    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Harap menjaga kebersihan area.</p>
        <p>- Selamat Berpetualang -</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = function() {
                window.close();
            };
        };
    </script>
</body>
</html>