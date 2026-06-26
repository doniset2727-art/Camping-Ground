<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // 1. Pengaturan Redirect Lalu Lintas (Sistem Bawaan Laravel 11)
        $middleware->redirectTo(
            guests: '/auth/login', // Tamu tak diundang lempar ke sini
            users: '/bookings'     // Pengguna terdaftar lempar ke katalog
        );

        // 2. Pengecualian CSRF Token
        // HANYA berikan akses bypass untuk server Midtrans. Form lokal wajib pakai @csrf!
        $middleware->validateCsrfTokens(except: [
            'midtrans/callback', 
        ]);

        // 3. Registrasi Alias Middleware (Gembok untuk Panel Admin)
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // 4. Trust Proxies
        // PENTING: Agar Laravel mengenali jalur HTTPS yang di-forward oleh Load Balancer (seperti Railway/Ngrok)
        $middleware->trustProxies(at: '*');
        
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();