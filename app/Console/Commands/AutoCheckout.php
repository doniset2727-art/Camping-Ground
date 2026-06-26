<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

class AutoCheckout extends Command
{
    // Nama perintah yang akan kita ketik di terminal nanti
    protected $signature = 'camp:checkout';

    // Deskripsi tugas robot ini
    protected $description = 'Otomatis mengubah status tamu dari checked_in menjadi completed pada hari kepulangan.';

    public function handle()
    {
        // Ambil tanggal hari ini (contoh: 2026-06-22)
        $today = Carbon::now()->format('Y-m-d');

        // Cari tamu yang masih di lokasi (checked_in) DAN jadwal pulangnya adalah hari ini atau hari-hari sebelumnya
        $bookings = Booking::where('status', 'checked_in')
                           ->whereDate('check_out', '<=', $today)
                           ->get();

        $count = $bookings->count();

        if ($count > 0) {
            // Ubah status mereka semua menjadi completed secara masal
            Booking::whereIn('id', $bookings->pluck('id'))->update(['status' => 'completed']);
            
            $this->info("[SUKSES] Berhasil memulangkan (auto-checkout) {$count} pesanan.");
        } else {
            $this->info("[INFO] Tidak ada tamu yang perlu di-checkout hari ini.");
        }
    }
}