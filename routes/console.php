<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| File ini mendefinisikan semua perintah console berbasis closure serta
| penjadwalan tugas (Task Scheduling) otomatis untuk aplikasi kamu.
|
*/

// Perintah bawaan Laravel (Bisa dihapus kalau tidak dipakai)
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Petugas Ronda Otomatis: Cek pesanan kedaluwarsa setiap menit.
 * Output akan otomatis dicatat di: storage/logs/booking_cancel.log
 */
Schedule::command('bookings:cancel-expired')
    ->everyMinute()
    ->appendOutputTo(storage_path('logs/booking_cancel.log'))
    ->runInBackground(); // Menjaga agar server tidak freeze jika antrean data sedang padat