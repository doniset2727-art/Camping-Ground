<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PaymentCallbackController;
use App\Http\Controllers\Admin\CampsiteController; // Pastikan namespace sesuai

/*
|--------------------------------------------------------------------------
| Public Routes (Akses Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/camping-grounds', [CampsiteController::class, 'index']);

/**
 * MIDTRANS CALLBACK
 * Wajib ditaruh di LUAR middleware auth karena Midtrans adalah server external.
 * URL: https://link-ngrok.ngrok-free.app/api/payment/callback
 */
Route::post('/payment/callback', [BookingController::class, 'callback']);


/*
|--------------------------------------------------------------------------
| Protected Routes (Wajib Login/Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    
    // User Profile
    Route::get('/user', function () {
        return auth()->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    // Booking System
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/history', [BookingController::class, 'history']);
    Route::put('/bookings/{id}/cancel', [BookingController::class, 'cancel']);

    // Review System
    Route::post('/reviews', [ReviewController::class, 'store']);

    // Admin Area (Jika diakses via API)
    Route::get('/admin/bookings', [BookingController::class, 'adminIndex']);
    Route::get('/admin/dashboard', [BookingController::class, 'adminDashboard']);
    Route::post('/camping-grounds', [CampsiteController::class, 'store']);
});