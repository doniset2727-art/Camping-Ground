<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    BookingController,
    ReviewController
};
use App\Http\Controllers\Admin\CampsiteController; 
// TAMBAHAN: Jangan lupa buat dan import EquipmentController untuk Admin nanti
// use App\Http\Controllers\Admin\EquipmentController;

/*
|--------------------------------------------------------------------------
| Public Routes (Akses Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Menggunakan BookingController@index untuk list area yang aktif (Sama seperti web.php)
Route::get('/camping-grounds', [BookingController::class, 'index']);

/**
 * =========================================================================
 * MIDTRANS CALLBACK (WEBHOOK)
 * =========================================================================
 * Ditaruh di sini SANGAT TEPAT karena rute API otomatis bebas dari CSRF.
 * PASTIKAN URL di Dashboard Midtrans disetting ke:
 * https://domain-kamu.com/api/payment/callback
 */
Route::post('/payment/callback', [BookingController::class, 'callback']);


/*
|--------------------------------------------------------------------------
| Protected Routes (Wajib Login dengan Token Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    
    // User Profile
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    // Booking System Terpusat
    Route::prefix('bookings')->controller(BookingController::class)->group(function () {
        Route::get('/history', 'history'); 
        Route::post('/', 'store'); 
        Route::post('/{id}/cancel', 'cancel');
        Route::get('/check-availability', 'checkAvailability');
        Route::get('/{id}', 'show');
    });

    // Review System
    Route::post('/reviews', [ReviewController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | Admin API Area
    |--------------------------------------------------------------------------
    */
    // Dibungkus dengan middleware 'admin' agar keamanannya setara dengan web
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/bookings', [BookingController::class, 'adminIndex']);
        Route::post('/camping-grounds', [CampsiteController::class, 'store']);
        
        // ==========================================================
        // FITUR BARU: Manajemen Master Data Sewa Alat (Equipments)
        // ==========================================================
        // Gunakan apiResource untuk otomatis membuat rute index, store, show, update, destroy
        // Route::apiResource('equipments', EquipmentController::class);
    });
});