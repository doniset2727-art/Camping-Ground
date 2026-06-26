<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BookingService;
use Illuminate\Support\Facades\Log; // Tambahkan ini untuk Audit Log

class CancelExpiredBookings extends Command
{
    /**
     * Nama perintah CLI
     */
    protected $signature = 'bookings:cancel-expired';

    /**
     * Deskripsi fungsionalitas (Disesuaikan jadi 24 Jam)
     */
    protected $description = 'Membatalkan pesanan pending yang melewati batas 1 jam secara otomatis';

    /**
     * Eksekusi perintah console
     */
    public function handle(BookingService $bookingService)
    {
        $this->info("Memulai proses Night Auditor: Pengecekan pesanan kedaluwarsa (1 jam)...");

        try {
            // Mendelegasikan logika eksekusi bisnis ke Service Layer
            $count = $bookingService->processExpiredBookings();

            if ($count === 0) {
                $this->comment("Tidak ada pesanan pending yang kedaluwarsa saat ini.");
                return Command::SUCCESS;
            }

            // Tambahkan Logging untuk keperluan audit (sangat berguna untuk cron job)
            Log::info("Night Auditor: Berhasil membatalkan {$count} pesanan kedaluwarsa.");

            $this->info("Sukses! Total {$count} pesanan kedaluwarsa berhasil dibatalkan otomatis dan slot tenda kembali tersedia.");
            
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("Terjadi kegagalan sistem saat membatalkan pesanan: " . $e->getMessage());
            // Log error agar bisa dilacak penyebabnya
            Log::error("Night Auditor Gagal: " . $e->getMessage());
            
            return Command::FAILURE;
        }
    }
}