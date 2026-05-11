<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampingGroundController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;

// Route untuk Registrasi dan Login (Public)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/camping-grounds', [CampingGroundController::class, 'index']);


// Contoh Route yang diproteksi (Hanya bisa diakses kalau sudah login)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function () {
        return auth()->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/camping-grounds', [CampingGroundController::class, 'store']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/history', [BookingController::class, 'history']);
    Route::put('/bookings/{id}/cancel', [BookingController::class, 'cancel']);
    Route::get('/admin/bookings', [BookingController::class, 'adminIndex']);
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::get('/admin/dashboard', [BookingController::class, 'adminDashboard']);
});

