<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentCallbackController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CampsiteController;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $featuredCampsites = \App\Models\Campsite::all(); 
    return view('frontend.landing', compact('featuredCampsites'));
})->name('home');

// Auth Routes
Route::controller(AuthController::class)->group(function () {
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.store');
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.store'); // <--- LOGIC REDIRECT DI SINI
    Route::get('/forgot-password', 'showForgotPassword')->name('password.request');
    Route::post('/forgot-password', 'sendResetLink')->name('password.email');
    Route::get('/reset-password/{token}', 'showResetPassword')->name('password.reset');
    Route::post('/reset-password', 'updatePassword')->name('password.update');
    Route::post('/logout', 'logout')->name('logout');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (User & Admin)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // Fitur Booking
    Route::controller(BookingController::class)->group(function () {
        Route::get('/booking', 'index')->name('bookings.index');
        Route::get('/booking/detail/{slug}', 'show')->name('bookings.detail');
        Route::post('/booking/store', 'store')->name('booking.store');
        Route::get('/booking/success/{id}', 'success')->name('booking.success');
        Route::get('/riwayat', 'history')->name('bookings.history');
        Route::post('/booking/{id}/cancel', 'cancel')->name('bookings.cancel');
        Route::get('/booking/ticket/{id}', 'ticket')->name('bookings.ticket');
    });

    // Fitur Profile
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::post('/profile', 'update')->name('profile.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin Routes (Khusus Role Admin)
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/verify/{invoice}', [DashboardController::class, 'verify'])->name('admin.verify');

        // Route Manajemen Campsite
        Route::resource('campsites', CampsiteController::class, ['as' => 'admin']);
    });
});

// Midtrans Callback (Luar middleware auth karena dipanggil robot Midtrans)
Route::post('/payment/callback', [PaymentCallbackController::class, 'handle']);