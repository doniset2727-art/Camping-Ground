<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CampsiteController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $featuredCampsites = \App\Models\Campsite::all(); 
    return view('frontend.landing', compact('featuredCampsites'));
})->name('home');

// Auth System
Route::controller(AuthController::class)->group(function () {
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.store');
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.store');
    Route::post('/logout', 'logout')->name('logout');
    
    Route::get('/forgot-password', 'showForgotPassword')->name('password.request');
    Route::post('/forgot-password', 'sendResetLink')->name('password.email');
    Route::get('/reset-password/{token}', 'showResetPassword')->name('password.reset');
    Route::post('/reset-password', 'updatePassword')->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Member Area (Must be Logged In)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // Booking Management
    Route::controller(BookingController::class)->group(function () {
        // PENTING: Taruh POST di atas agar tidak bentrok dengan {slug}
        Route::post('/booking/store', 'store')->name('bookings.store');
        
        Route::get('/booking', 'index')->name('bookings.index');
        Route::get('/booking/detail/{slug}', 'show')->name('bookings.detail');
        Route::any('/booking/success/{id}', [BookingController::class, 'success'])->name('booking.success');
        Route::get('/booking/ticket/{id}', 'ticket')->name('bookings.ticket');
        
        // User History & Action
        Route::get('/riwayat', 'history')->name('bookings.history');
        Route::post('/booking/{id}/cancel', 'cancel')->name('bookings.cancel');
    });

    // User Profile
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::post('/profile', 'update')->name('profile.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin Area (Staff Only)
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // Monitoring & Verification
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/verify/{invoice}', [DashboardController::class, 'verify'])->name('verify');
        
        // Resource Management
        Route::resource('campsites', CampsiteController::class);
    });
});