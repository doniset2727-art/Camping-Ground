<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Services\BookingService;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| Console Routes (Satpam Virtual / Otomasi)
|--------------------------------------------------------------------------
| Di sini tempat mesin aplikasi kamu mengeksekusi tugas latar belakang.
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * MESIN SORTIR OTOMATIS (Night Auditor)
 * Memanggil class CancelExpiredBookings yang sudah kita buat.
 * Semua logika error handling dan restock sudah ada di dalam class command tersebut.
 */
Schedule::command('bookings:cancel-expired')
    ->everyMinute()
    ->name('auto_cancel_expired_bookings')
    ->withoutOverlapping() // Mencegah script berjalan ganda kalau server lemot
    ->appendOutputTo(storage_path('logs/booking_cancel.log'));