<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Models\CampingGround; 
use App\Models\Booking;
use App\Models\Equipment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Midtrans\Config; 
use Midtrans\Snap;
use Exception;

class BookingService 
{
    protected BookingRepository $repo;

    public function __construct(BookingRepository $repo) 
    { 
        $this->repo = $repo; 
    }

    /**
     * Memproses Alur Logika Pemesanan & Generate Token Pembayaran Midtrans
     */
    public function processBooking(array $data, int $userId): Booking
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($data, $userId) {
            
            // 1. Ambil data dengan Pessimistic Locking (Mencegah Double-Booking di detik yang sama)
            $camping = \App\Models\CampingGround::where('id', $data['camping_ground_id'])
                        ->lockForUpdate()
                        ->firstOrFail();
            
            // ====================================================================
            // 2. LOGIKA BARU: Suntik Jam Operasional (In 14:00, Out 12:00)
            // ====================================================================
            $checkIn = \Carbon\Carbon::parse($data['check_in'])->setTime(14, 0, 0);
            $checkOut = \Carbon\Carbon::parse($data['check_out'])->setTime(12, 0, 0);
            
            // Validasi: Pastikan tanggal Check-Out masuk akal (minimal besoknya)
            if ($checkOut->lessThanOrEqualTo($checkIn)) {
                throw new \Exception("Tanggal check-out harus lebih dari tanggal check-in.");
            }
            
            // Hitung Durasi
            // Karena Check-in 14:00 dan Check-out 12:00, 1 malam = 22 Jam. 
            // Fungsi ceil() akan membulatkan 22/24 (0.91) menjadi 1 malam. (Sangat Aman!)
            $hours = $checkIn->diffInHours($checkOut);
            $days = (int) ceil($hours / 24);
            
            if ($days < 1) {
                $days = 1; // Minimal hitungan 1 malam
            }

            // Ambil Input Lahan & Orang
            $requestedSlots = (int) ($data['slot_count'] ?? 1);
            $guestCount = (int) $data['guest_count'];

            // 3. LOGIKA HIBRIDA: Cek Ketersediaan Lahan
            if ($camping->category === 'Open Space') {
                // MODEL A: SISTEM KUOTA (Berdasarkan jumlah Lahan/Kavling)
                $totalBookedSlots = $this->repo->getModel()
                    ->where('camping_ground_id', $camping->id)
                    ->whereIn('status', [
                        \App\Models\Booking::STATUS_PENDING, 
                        \App\Models\Booking::STATUS_SUCCESS, 
                        \App\Models\Booking::STATUS_SETTLEMENT, 
                        'checked_in'
                    ])
                    ->where(function ($query) use ($checkIn, $checkOut) {
                        // Gunakan object $checkIn dan $checkOut yang sudah ada jamnya
                        $query->where('check_in', '<', $checkOut)
                            ->where('check_out', '>', $checkIn);
                    })
                    ->sum('slot_count'); // YANG DIJUMLAHKAN ADALAH LAHANNYA

                $sisaLahan = $camping->capacity - $totalBookedSlots;

                if ($requestedSlots > $sisaLahan) {
                    throw new \Exception("Mohon maaf, sisa lahan Open Space untuk tanggal tersebut hanya tersisa {$sisaLahan} kavling.");
                }

            } else {
                // MODEL B: SISTEM TUTUP LAHAN (Kavling Private - 1 Booking = 1 Tempat Terkunci)
                $isBooked = $this->repo->getModel()
                    ->where('camping_ground_id', $camping->id)
                    ->whereIn('status', [
                        \App\Models\Booking::STATUS_PENDING, 
                        \App\Models\Booking::STATUS_SUCCESS, 
                        \App\Models\Booking::STATUS_SETTLEMENT, 
                        'checked_in'
                    ])
                    ->where(function ($query) use ($checkIn, $checkOut) {
                        // Gunakan object $checkIn dan $checkOut yang sudah ada jamnya
                        $query->where('check_in', '<', $checkOut)
                            ->where('check_out', '>', $checkIn);
                    })
                    ->exists();

                if ($isBooked) {
                    throw new \Exception("Maaf, kavling private ini sudah penuh dipesan pada tanggal tersebut.");
                }
            }

            // 4. LOGIKA HIBRIDA: Kalkulasi Harga Akhir Lahan & Tiket
            if ($camping->category === 'Open Space') {
                $biayaLahan = $camping->price_per_night * $requestedSlots * $days;
                $biayaTiket = $camping->ticket_price * $guestCount; // Tiket tidak dikali hari
                $basePrice = $biayaLahan + $biayaTiket;
            } else {
                $basePrice = $camping->price_per_night * $days; // Privat tidak ada tiket
            }

            // ====================================================================
            // 4.5. PROSES SEWA ALAT & STOK KETAT
            // ====================================================================
            $grandTotal = $basePrice;
            $pivotData = [];
            $equipmentItemDetails = []; // Untuk keranjang Midtrans

            if ($camping->category === 'Open Space' && isset($data['equipments']) && is_array($data['equipments'])) {
                foreach ($data['equipments'] as $equipmentId => $quantity) {
                    if ($quantity > 0) {
                        // KUNCI ALAT: Cegah bentrok antar user yang booking di detik yang sama
                        $equipment = \App\Models\Equipment::lockForUpdate()->findOrFail($equipmentId);

                        if ($equipment->stock < $quantity) {
                            throw new \Exception("Mohon maaf, stok untuk {$equipment->name} saat ini tidak mencukupi.");
                        }

                        $subtotal = $equipment->price * $quantity * $days; // Harga alat dikali jumlah hari sewa
                        $grandTotal += $subtotal;

                        $pivotData[$equipmentId] = [
                            'quantity'       => $quantity,
                            'price_per_unit' => $equipment->price,
                            'subtotal'       => $subtotal,
                        ];

                        // Kurangi stok fisik di database
                        $equipment->decrement('stock', $quantity);

                        // Siapkan data untuk tagihan Midtrans
                        $equipmentItemDetails[] = [
                            'id'       => 'EQP-' . $equipment->id,
                            'price'    => (int) ($equipment->price * $days),
                            'quantity' => $quantity,
                            'name'     => "Sewa " . substr($equipment->name, 0, 30) . " ({$days} Mlm)"
                        ];
                    }
                }
            }

            // 5. Simpan Booking ke Database (Hanya dilakukan SATU KALI di sini)
            $booking = $this->repo->create([
                'user_id'           => $userId,
                'camping_ground_id' => $data['camping_ground_id'],
                'invoice_number'    => $data['invoice_number'], 
                'contact_whatsapp'  => $data['full_phone'] ?? auth()->user()->phone ?? null, 
                'check_in'          => $checkIn->format('Y-m-d H:i:s'), // Format akan jadi YYYY-MM-DD 14:00:00
                'check_out'         => $checkOut->format('Y-m-d H:i:s'), // Format akan jadi YYYY-MM-DD 12:00:00
                'slot_count'        => $requestedSlots,
                'guest_count'       => $guestCount,     
                'note'              => $data['note'] ?? null,
                'total_price'       => $grandTotal, 
                'status'            => \App\Models\Booking::STATUS_PENDING
            ]);

            // ====================================================================
            // 5.5. SIMPAN DATA ALAT KE TABEL PIVOT
            // ====================================================================
            if (!empty($pivotData)) {
                $booking->equipments()->attach($pivotData);
            }

            // 6. Konfigurasi Autentikasi SDK Midtrans
            \Midtrans\Config::$serverKey   = env('MIDTRANS_SERVER_KEY');
            \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
            \Midtrans\Config::$isSanitized  = true;
            \Midtrans\Config::$is3ds        = true;

            $midtransOrderId = $booking->invoice_number . '-' . time();

            // Setup detail barang untuk Midtrans
            $itemDetails = [];
            $areaName = substr($camping->name, 0, 30);

            if ($camping->category === 'Open Space') {
                $itemDetails[] = [
                    'id'       => $camping->id . '-LHN',
                    'price'    => (int) ($camping->price_per_night * $days), 
                    'quantity' => $requestedSlots,
                    'name'     => "Sewa Lahan $areaName ({$days} Mlm)"
                ];
                
                if ($camping->ticket_price > 0) {
                    $itemDetails[] = [
                        'id'       => $camping->id . '-TKT',
                        'price'    => (int) $camping->ticket_price,
                        'quantity' => $guestCount,
                        'name'     => "Tiket Masuk Skyline Grounds"
                    ];
                }
            } else {
                $itemDetails[] = [
                    'id'       => $camping->id,
                    'price'    => (int) $camping->price_per_night,
                    'quantity' => $days,
                    'name'     => "Sewa Privat $areaName ({$days} Mlm)"
                ];
            }

            // GABUNGKAN item sewa alat ke dalam tagihan Midtrans
            if (!empty($equipmentItemDetails)) {
                $itemDetails = array_merge($itemDetails, $equipmentItemDetails);
            }

            $params = [
                'transaction_details' => [
                    'order_id'     => $midtransOrderId, 
                    'gross_amount' => (int) $grandTotal, 
                ],
                'customer_details' => [
                    'first_name' => auth()->user()->first_name ?? auth()->user()->name,
                    'last_name'  => auth()->user()->last_name ?? '',
                    'email'      => auth()->user()->email,
                    'phone'      => $booking->contact_whatsapp, 
                ],
                'item_details' => $itemDetails,
                'expiry' => [
                    'start_time' => date("Y-m-d H:i:s O"),
                    'unit'       => 'minute',
                    'duration'   => 60 // Expired dalam 1 Jam
                ]
            ];

            try {
                $snapToken = \Midtrans\Snap::getSnapToken($params);
                
                $booking->update([
                    'snap_token' => $snapToken,
                ]);

                return $booking;

            } catch (\Exception $e) {
                // Jika Midtrans gagal, lemparkan error agar DB Transaction me-rollback semua
                throw new \Exception("Gagal terhubung ke Gateway Pembayaran: " . $e->getMessage());
            }
        });
    }

    /**
     * Membatalkan pesanan mandiri oleh Member
     */
    public function cancelMyBooking(int $id, int $userId): ?Booking
    {
        $booking = $this->repo->findByIdAndUser($id, $userId);

        // Pastikan status dibaca dalam huruf kecil agar tidak terjadi masalah case-sensitive
        if ($booking && strtolower($booking->status) === Booking::STATUS_PENDING) {
            
            try {
                return \Illuminate\Support\Facades\DB::transaction(function () use ($booking) {
                    
                    // 1. KEMBALIKAN STOK ALAT SEWA (RESTOCK)
                    // Wajib di-load eksplisit agar data pivot (quantity) tidak null!
                    $booking->loadMissing('equipments');

                    if ($booking->equipments->isNotEmpty()) {
                        foreach ($booking->equipments as $equipment) {
                            
                            // Pessimistic Locking
                            $lockedEquipment = \App\Models\Equipment::lockForUpdate()->find($equipment->id);
                            
                            // Validasi ekstra: Pastikan alat ditemukan dan pivot quantity ada
                            if ($lockedEquipment && isset($equipment->pivot->quantity)) {
                                $lockedEquipment->increment('stock', $equipment->pivot->quantity);
                            }
                        }
                        \Illuminate\Support\Facades\Log::info("Restock alat berhasil via pembatalan manual User. Invoice: {$booking->invoice_number}");
                    }

                    // 2. Perbarui status booking menjadi CANCELLED
                    $updatedBooking = $this->repo->updateStatus($booking, Booking::STATUS_CANCELLED);
                    
                    \Illuminate\Support\Facades\Log::info("Pesanan sukses dibatalkan oleh User. Invoice: {$booking->invoice_number}");

                    return $updatedBooking;
                });
                
            } catch (\Exception $e) {
                // Tangkap error jika transaksi gagal agar kita tahu penyebab pastinya di log
                \Illuminate\Support\Facades\Log::error("Gagal cancel booking User. Invoice: {$booking->invoice_number}. Error: " . $e->getMessage());
                return null;
            }
        }

        return null;
    }

    /**
     * Memverifikasi tiket pengunjung saat tiba di lokasi (Gate Check-in)
     */
    public function verifyCheckInTicket(string $invoiceNumber): Booking
    {
        // 1. Ambil data booking berdasarkan nomor invoice
        $booking = $this->repo->findByInvoice($invoiceNumber);
        
        // JARING PENGAMAN: Antisipasi jika invoice tidak ditemukan agar tidak menyebabkan error crash
        if (!$booking) {
            throw new \Exception('Gagal! Nomor invoice #' . $invoiceNumber . ' tidak ditemukan dalam sistem.');
        }

        // BARU: Eager Load relasi 'equipments' agar data alat yang disewa langsung terbawa ke layar petugas
        $booking->load('equipments');
        
        $allowedStatus = [Booking::STATUS_SUCCESS, Booking::STATUS_SETTLEMENT, 'checked_in'];

        if (!in_array(strtolower($booking->status), $allowedStatus)) {
            throw new \Exception('Gagal! Status pembayaran #' . $invoiceNumber . ' belum lunas atau dibatalkan.');
        }

        if ($booking->status === 'checked_in') {
            $formattedTime = $booking->check_in_at ? \Carbon\Carbon::parse($booking->check_in_at)->format('H:i') : now()->format('H:i');
            throw new \Exception('ALREADY_SCANNED|Tiket ini sudah pernah di-scan pada pukul ' . $formattedTime . ' WIB.');
        }

        // 2. Proses check-in berhasil, perbarui status dan catat waktunya
        $booking->update([
            'status'      => 'checked_in',
            'check_in_at' => now(), 
        ]);

        return $booking;
    }

    /**
     * Memproses pembatalan massal untuk pesanan yang sudah melewati batas waktu bayar (1 Jam)
     */
    public function processExpiredBookings(): int
    {
        $cancelledCount = 0;

        // Mencari pesanan pending yang dibuat LEBIH DARI 1 JAM yang lalu
        $this->repo->getModel()
            ->with('equipments')
            ->where('status', Booking::STATUS_PENDING)
            ->where('created_at', '<', now()->subHour())
            ->chunk(100, function ($bookings) use (&$cancelledCount) {
                foreach ($bookings as $booking) {
                    try {
                        DB::transaction(function () use ($booking, &$cancelledCount) {
                            
                            // 1. KEMBALIKAN STOK ALAT
                            if ($booking->equipments->isNotEmpty()) {
                                foreach ($booking->equipments as $equipment) {
                                    $lockedEquipment = Equipment::lockForUpdate()->find($equipment->id);
                                    if ($lockedEquipment) {
                                        $lockedEquipment->increment('stock', $equipment->pivot->quantity);
                                    }
                                }
                            }

                            // 2. UBAH STATUS JADI EXPIRED
                            $booking->update(['status' => Booking::STATUS_EXPIRED]); 
                            
                            $cancelledCount++;
                        });
                        
                    } catch (Exception $e) {
                        Log::error("Gagal memproses otomatis Expired pada Booking ID {$booking->id}: " . $e->getMessage());
                    }
                }
            });

        return $cancelledCount;
    }
}