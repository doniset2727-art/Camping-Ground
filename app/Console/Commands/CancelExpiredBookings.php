<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

class CancelExpiredBookings extends Command
{
    // Nama perintah yang nanti dipanggil
    protected $signature = 'bookings:cancel-expired';
    protected $description = 'Membatalkan pesanan yang tidak dibayar dalam 24 jam';

    public function handle()
    {
        
        $expiredBookings = Booking::where('status', 'pending')
            ->where('created_at', '<', Carbon::now()->subHour()) // subHour() tanpa 's' atau subHours(1)
            ->get();

        $count = $expiredBookings->count();

        foreach ($expiredBookings as $booking) {
            $booking->update(['status' => 'cancelled']);
            $this->info("Invoice #{$booking->invoice_number} telah dibatalkan otomatis.");
        }

        $this->info("Total {$count} pesanan kadaluarsa berhasil dibersihkan.");
    }
}