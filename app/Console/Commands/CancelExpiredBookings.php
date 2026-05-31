<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BookingService;

class CancelExpiredBookings extends Command
{
    /**
     * Nama perintah CLI yang dipanggil melalui php artisan
     */
    protected $signature = 'bookings:cancel-expired';

    /**
     * Deskripsi fungsionalitas perintah
     */
    protected $description = 'Membatalkan pesanan yang tidak dibayar dalam waktu 1 jam secara otomatis';

    /**
     * Eksekusi perintah console
     * FIX: Menggunakan Dependency Injection untuk memanggil Service Layer
     */
    public function handle(BookingService $bookingService)
    {
        $this->info("Memulai proses Night Auditor: Pengecekan pesanan kedaluwarsa...");

        try {
            // Mendelegasikan logika eksekusi bisnis ke Service Layer
            $count = $bookingService->processExpiredBookings();

            if ($count === 0) {
                $this->comment("Tidak ada pesanan pending yang kedaluwarsa saat ini.");
                return Command::SUCCESS;
            }

            $this->info("Sukses! Total {$count} pesanan kedaluwarsa berhasil dibatalkan otomatis dan slot tenda kembali tersedia.");
            
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("Terjadi kegagalan sistem saat membatalkan pesanan: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}