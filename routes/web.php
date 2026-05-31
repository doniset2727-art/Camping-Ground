<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    BookingController, 
    ProfileController, 
    AuthController, 
    ReviewController, 
    BroadcastController,
    LandingController,
    Auth\SocialiteController
};
use App\Http\Controllers\Admin\{
    DashboardController, 
    CampsiteController
};

/*
|--------------------------------------------------------------------------
| 1. Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('home');

// Midtrans Callback (Webhook)
Route::post('/booking/callback', [BookingController::class, 'callback'])->name('booking.callback');

// Auth Group
Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.store');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.store');
    // Rute Forgot Password (Placeholder untuk mencegah RouteNotFoundException)
    Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
});

// Google OAuth Group
Route::prefix('auth')->controller(SocialiteController::class)->group(function () {
    Route::get('/google', 'redirectToGoogle')->name('auth.google');
    Route::get('/google/callback', 'handleGoogleCallback')->name('auth.google.callback');
});

/*
|--------------------------------------------------------------------------
| 2. Protected Member Area
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('bookings')->name('bookings.')->controller(BookingController::class)->group(function () {
        Route::get('/history', 'history')->name('history');
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store'); 
        
        Route::get('/{id}/success', 'success')->name('success');
        Route::get('/{id}/ticket', 'ticket')->name('ticket');
        Route::post('/{id}/cancel', 'cancel')->name('cancel');
        
        // Wildcard diletakkan paling bawah agar tidak membajak rute statis
        Route::get('/{slug}', 'show')->name('detail'); 
    });

    Route::prefix('profile')->name('profile.')->controller(ProfileController::class)->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->name('update'); 
    });

    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    /*
    |--------------------------------------------------------------------------
    | 3. Admin Area
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/verify/{invoice}', [DashboardController::class, 'verify'])->name('verify');
        
        Route::get('/bookings', [BookingController::class, 'adminIndex'])->name('bookings.index');
        Route::resource('campsites', CampsiteController::class);
        
        Route::prefix('broadcast')->name('broadcast.')->controller(BroadcastController::class)->group(function () {
            Route::get('/', 'index')->name('form');
            Route::post('/', 'send')->name('send');
        });
    });
});