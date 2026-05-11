<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Models\Campsite; // Sesuaikan dengan nama model yang kita pakai tadi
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
        // 1. Cek ketersediaan (Overlap Logic)
        $isBooked = Booking::where('camping_ground_id', $data['camping_ground_id'])
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($data) {
                $query->where('check_in', '<', $data['check_out'])
                      ->where('check_out', '>', $data['check_in']);
            })
            ->exists();

        if ($isBooked) {
            throw new \Exception("Maaf, slot untuk tanggal tersebut sudah penuh atau bersinggolan dengan pesanan lain.");
        }

        // Gunakan model Campsite karena kita sudah set $table = 'camping_grounds' di sana
        $camping = Campsite::findOrFail($data['camping_ground_id']);
        
        $checkIn = Carbon::parse($data['check_in']);
        $checkOut = Carbon::parse($data['check_out']);
        
        $days = $checkIn->diffInDays($checkOut);
        if ($days < 1) {
            throw new \Exception("Pemesanan minimal harus 1 malam.");
        }

        $totalPrice = $days * $camping->price_per_night;
        
        $invoiceNumber = $this->generateInvoiceNumber();

        // 2. Simpan Booking ke Database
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

        // 3. Konfigurasi Midtrans
        Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id'     => $invoiceNumber, 
                'gross_amount' => (int)$totalPrice,
            ],

            'expiry' => [
                'start_time' => date("Y-m-d H:i:s O"),
                'unit'       => 'day', 
                'duration'   => 1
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
                    'name'     => $camping->name,
                ]
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $booking->update(['snap_token' => $snapToken]);

            return $booking;

        } catch (\Exception $e) {
            throw new \Exception("Gagal mendapatkan akses pembayaran: " . $e->getMessage());
        }
    }

    private function generateInvoiceNumber()
    {
        $date = now()->format('Ymd');
        // Gunakan format yang lebih unik agar tidak bentrok jika server restart
        $countToday = Booking::whereDate('created_at', now()->toDateString())->count();
        $sequence = str_pad($countToday + 1, 3, '0', STR_PAD_LEFT);
        
        return "INV-{$date}-{$sequence}";
    }
}