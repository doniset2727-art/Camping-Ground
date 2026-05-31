<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Models\CampingGround; 
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Midtrans\Config; 
use Midtrans\Snap;

class BookingService 
{
    protected $repo;

    public function __construct(BookingRepository $repo) 
    { 
        $this->repo = $repo; 
    }

    /**
     * Memproses Alur Logika Pemesanan & Generate Token Pembayaran Midtrans
     */
    public function processBooking(array $data, int $userId): Booking
    {
        // FIX: Membungkus seluruh logika dalam Database Transaction yang Atomic
        return DB::transaction(function () use ($data, $userId) {
            
            // 1. Ambil data dengan Pessimistic Locking (mencegah modifikasi dari request lain)
            $camping = CampingGround::where('id', $data['camping_ground_id'])
                        ->lockForUpdate()
                        ->firstOrFail();
            
            // 2. Hitung Durasi & Validasi Minimal Menginap
            $checkIn = Carbon::parse($data['check_in']);
            $checkOut = Carbon::parse($data['check_out']);
            
            $days = $checkIn->diffInDays($checkOut);
            if ($days < 1) {
                throw new \Exception("Pemesanan minimal harus 1 malam.");
            }

            // 3. Cek Ketersediaan Slot (Overlap Logic) Anti Double-Booking
            // FIX: Disesuaikan dengan enum status murni yang ada di tabel bookings kita
            $isBooked = Booking::where('camping_ground_id', $data['camping_ground_id'])
                ->whereIn('status', ['pending', 'success', 'confirmed', 'checked_in'])
                ->where(function ($query) use ($data) {
                    $query->where('check_in', '<', $data['check_out'])
                          ->where('check_out', '>', $data['check_in']);
                })
                ->exists();

            if ($isBooked) {
                throw new \Exception("Maaf, slot area perkemahan untuk tanggal tersebut sudah penuh dipesan.");
            }

            // 4. Kalkulasi Harga
            $totalPrice = $days * $camping->price_per_night;

            // 5. Simpan Booking ke Database melalui Repository
            $booking = $this->repo->create([
                'user_id'           => $userId,
                'camping_ground_id' => $data['camping_ground_id'],
                'invoice_number'    => $data['invoice_number'], 
                'check_in'          => $data['check_in'],
                'check_out'         => $data['check_out'],
                'guest_count'       => $data['guest_count'],
                'note'              => $data['note'] ?? null,
                'total_price'       => $totalPrice,
                'status'            => 'pending'
            ]);

            // 6. Konfigurasi Autentikasi SDK Midtrans Sandbox
            Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
            Config::$isSanitized  = true;
            Config::$is3ds        = true;

            $midtransOrderId = $booking->invoice_number . '-' . time();

            $params = [
                'transaction_details' => [
                    'order_id'     => $midtransOrderId, 
                    'gross_amount' => (int)$totalPrice,
                ],
                'customer_details' => [
                    // FIX: Menggunakan first_name dan last_name sesuai perubahan di tabel users
                    'first_name' => auth()->user()->first_name ?? auth()->user()->name,
                    'last_name'  => auth()->user()->last_name ?? '',
                    'email'      => auth()->user()->email,
                    'phone'      => auth()->user()->phone ?? '', // Mengirimkan nomor HP ke Midtrans
                ],
                'item_details' => [
                    [
                        'id'       => $camping->id,
                        'price'    => (int)$camping->price_per_night,
                        'quantity' => $days,
                        'name'     => substr($camping->name, 0, 40) . ' (' . $days . ' Mlm)',
                    ]
                ],
                'expiry' => [
                    'start_time' => date("Y-m-d H:i:s O"),
                    'unit'       => 'minute',
                    'duration'   => 60
                ]
            ];

            try {
                // Generate Snap Token
                $snapToken = Snap::getSnapToken($params);
                
                // Update token ke dalam tabel
                $booking->update([
                    'snap_token' => $snapToken,
                ]);

                return $booking;

            } catch (\Exception $e) {
                // FIX: Jika Snap gagal, throw Exception. 
                // DB::transaction akan meng-UNDO (rollback) semua record booking di atas secara otomatis!
                throw new \Exception("Gagal terhubung ke Gateway Pembayaran: " . $e->getMessage());
            }
        });
    }

    /**
     * Membatalkan pesanan mandiri oleh Member
     */
    public function cancelMyBooking(int $id, int $userId): ?Booking
    {
        $booking = Booking::where('id', $id)->where('user_id', $userId)->first();

        if ($booking && $booking->status === 'pending') {
            $booking->update(['status' => 'cancelled']);
            return $booking;
        }

        return null;
    }

    /**
     * Memverifikasi tiket pengunjung saat tiba di lokasi (Gate Check-in)
     */
    public function verifyCheckInTicket(string $invoiceNumber): Booking
    {
        $booking = Booking::with(['campsite', 'user'])->where('invoice_number', $invoiceNumber)->firstOrFail();
        
        // FIX: Hanya menggunakan status internal yang valid
        $allowedStatus = ['success', 'confirmed', 'checked_in'];

        if (!in_array(strtolower($booking->status), $allowedStatus)) {
            throw new \Exception('Gagal! Status pembayaran #' . $invoiceNumber . ' belum lunas atau kedaluwarsa.');
        }

        if ($booking->status === 'checked_in') {
            $formattedTime = $booking->check_in_at ? \Carbon\Carbon::parse($booking->check_in_at)->format('H:i') : now()->format('H:i');
            throw new \Exception('ALREADY_SCANNED|Tiket ini sudah pernah di-scan pada pukul ' . $formattedTime . ' WIB.');
        }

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

        // Menggunakan chunk untuk menghemat memori saat memproses ribuan data
        $this->bookingRepository->getModel()
            ->where('status', 'pending')
            ->where('created_at', '<', now()->subHour())
            ->chunk(100, function ($bookings) use (&$cancelledCount) {
                foreach ($bookings as $booking) {
                    
                    // TODO (Future): Tambahkan logika cancel API Midtrans di sini jika diperlukan
                    // $this->midtransService->cancelOrder($booking->invoice_number);

                    // Update satu per satu agar Model Events (Observer) tetap terpicu
                    $booking->update(['status' => 'cancelled']);
                    
                    $cancelledCount++;
                }
            });

        return $cancelledCount;
    }
}