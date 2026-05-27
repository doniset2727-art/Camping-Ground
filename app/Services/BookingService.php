<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Models\Campsite;
use App\Models\Booking;
use Carbon\Carbon;
use Midtrans\Config; 
use Midtrans\Snap;

class BookingService 
{
    protected $repo;

    public function __construct(BookingRepository $repo) 
    { 
        $this->repo = $repo; 
    }

    public function processBooking($data, $userId) 
    {
        // 1. Ambil data Campsite
        $camping = Campsite::findOrFail($data['camping_ground_id']);
        
        // 2. Hitung Durasi & Total Harga (Gunakan data dari server, jangan percaya input total_price dari user)
        $checkIn = Carbon::parse($data['check_in']);
        $checkOut = Carbon::parse($data['check_out']);
        
        $days = $checkIn->diffInDays($checkOut);
        if ($days < 1) {
            throw new \Exception("Pemesanan minimal harus 1 malam.");
        }

        // 3. Cek Ketersediaan (Overlap Logic) agar tidak double booking di tanggal yang sama
        $isBooked = Booking::where('camping_ground_id', $data['camping_ground_id'])
            ->whereIn('status', ['success', 'settlement', 'checked_in', 'pending'])
            ->where(function ($query) use ($data) {
                $query->where('check_in', '<', $data['check_out'])
                      ->where('check_out', '>', $data['check_in']);
            })
            ->exists();

        if ($isBooked) {
            throw new \Exception("Maaf, slot untuk tanggal tersebut sudah penuh.");
        }

        $totalPrice = $days * $camping->price_per_night;
        
        // 4. GENERATE INVOICE UNIK (Ganti logic lama yang sering duplikat)
        $invoiceNumber = 'INV-' . now()->format('YmdHis') . $userId;

        // 5. Simpan Booking ke Database melalui Repository
        $booking = $this->repo->create([
            'user_id'           => $userId,
            'camping_ground_id' => $data['camping_ground_id'],
            'invoice_number'    => $invoiceNumber,
            'check_in'          => $data['check_in'],
            'check_out'         => $data['check_out'],
            'guest_count'       => $data['guest_count'],
            'note'              => $data['note'] ?? null,
            'total_price'       => $totalPrice,
            'status'            => 'pending'
        ]);

        // 6. Konfigurasi Midtrans
        Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        // Order ID unik untuk Midtrans
        $midtransOrderId = $booking->invoice_number . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId, 
                'gross_amount' => (int)$totalPrice,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email'      => auth()->user()->email,
            ],
            'item_details' => [
                [
                    'id'       => $camping->id,
                    'price'    => (int)$camping->price_per_night,
                    'quantity' => $days,
                    'name'     => substr($camping->name, 0, 45) . ' (' . $days . ' mlam)',
                ]
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            
            $booking->update([
                'snap_token' => $snapToken,
            ]);

            return $booking;

        } catch (\Exception $e) {
            // Jika Midtrans gagal, hapus booking yang baru dibuat agar tidak nyampah
            $booking->delete();
            throw new \Exception("Gagal terhubung ke Midtrans: " . $e->getMessage());
        }
    }
}