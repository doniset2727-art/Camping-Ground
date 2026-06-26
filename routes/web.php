<?php

use Illuminate\Support\Facades\Route;

//1. IMPORT CONTROLLERS (MEMBER & PUBLIC)// 
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BookingController; 
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\ReviewController; 
use App\Http\Controllers\LandingController;

//  2. IMPORT CONTROLLERS & MIDDLEWARE (ADMIN KHUSUS)// 
use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\Admin\CampsiteController;
use App\Http\Controllers\Admin\EquipmentController;
use App\Http\Controllers\Admin\BroadcastController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| A. Public Routes (Tamu, Pengunjung & API External)
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('home');

// Webhook / API eksternal
Route::post('/midtrans/callback', [BookingController::class, 'callback'])->name('midtrans.callback');
Route::get('/api/check-availability', [BookingController::class, 'checkAvailability'])->name('api.check.availability');

/*
|--------------------------------------------------------------------------
| B. Authentication Routes (Sistem Login & Register)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'showLogin')->name('login');
        Route::post('/login', 'login')->name('login.store');
        
        Route::get('/register', 'showOtpStep1')->name('register');
        Route::post('/register/send-otp', 'sendOtp')->name('register.otp.send');
        Route::get('/register/verify-otp', 'showOtpStep2')->name('register.otp.step2');
        Route::post('/register/check-otp', 'verifyOtp')->name('register.otp.verify');
        Route::get('/register/details', 'showOtpStep3')->name('register.otp.step3');
        Route::post('/register/store', 'register')->name('register.store');
        
        Route::get('/register/success', 'showSuccess')->name('register.success');
        Route::get('/register/failed', 'showFailed')->name('register.failed');
        Route::get('/register/expired', 'showExpired')->name('register.expired');
        Route::get('/register/blocked', 'showBlocked')->name('register.blocked');
        Route::get('/register/limit-reached', 'showLimitReached')->name('register.limit-reached');
        
        Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
        Route::post('/forgot-password', 'sendResetLinkEmail')->name('password.email');
        Route::get('/reset-password/{token}', 'showResetPasswordForm')->name('password.reset');
        Route::post('/reset-password', 'resetPassword')->name('password.update');
    });

    Route::controller(SocialiteController::class)->group(function () {
        Route::get('/google', 'redirectToGoogle')->name('auth.google');
        Route::get('/google/callback', 'handleGoogleCallback')->name('auth.google.callback');
    });
});

/*
|--------------------------------------------------------------------------
| C. Protected Member Area (Wajib Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Modul Booking & Reservasi (Pengunjung)
    Route::prefix('bookings')->name('bookings.')->controller(BookingController::class)->group(function () {
        Route::get('/', 'index')->name('index'); 
        Route::get('/history', 'history')->name('history');

        Route::post('/', 'store')->name('store'); 
        Route::post('/{id}/cancel', 'cancel')->name('cancel');
        
        Route::get('/{id}/success', 'success')->name('success');
        Route::get('/{id}/ticket', 'ticket')->name('ticket');
        Route::get('/{id}/invoice', 'invoice')->name('invoice');
        
        Route::get('/{slug}', 'show')->name('detail'); 
    });

    Route::prefix('profile')->name('profile.')->controller(ProfileController::class)->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->name('update'); 
    });

    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    /*
    |--------------------------------------------------------------------------
    | D. Admin Area (Wajib Login & Wajib Berstatus Admin)
    |--------------------------------------------------------------------------
    */
    Route::middleware(AdminMiddleware::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Verifikasi Manual (Bawaan Lama)
    Route::get('/verify/{invoice}', [DashboardController::class, 'verify'])->name('bookings.verify');
    
    // ==========================================
    // FITUR POS SCANNER (CHECK-IN DESK) - RAPIH
    // ==========================================
    Route::prefix('pos-scan')->name('pos.')->controller(BookingController::class)->group(function () {
        Route::get('/', 'posScanPage')->name('scan');
        Route::post('/verify', 'verifyQrScan')->name('verify');
        Route::get('/history', 'getTodayHistory')->name('history');
    });
    // ==========================================

    Route::get('/bookings', [BookingController::class, 'adminIndex'])->name('bookings.index');
    Route::get('/bookings/{id}/receipt', [BookingController::class, 'printReceipt'])->name('bookings.receipt');
    
    Route::resource('campsites', CampsiteController::class);
    Route::resource('equipments', EquipmentController::class);
    
    Route::prefix('broadcast')->name('broadcast.')->controller(BroadcastController::class)->group(function () {
        Route::get('/', 'index')->name('form');
        Route::post('/', 'send')->name('send');
    });

    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
});

});