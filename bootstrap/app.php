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
        // 1. Pengecualian CSRF (WAJIB agar Midtrans bisa kirim data ke Ngrok kamu)
        $middleware->validateCsrfTokens(except: [
            'api/payment/callback',   // Untuk Webhook/Notification
            'booking/success/*',      // Untuk Redirect dari Midtrans Snap
            'booking/store',          // Kadang Ngrok butuh ini jika session goyang
        ]);

        // 2. Registrasi Alias Middleware (Untuk Proteksi Admin)
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // 3. Tambahan: Trust Proxies (PENTING untuk Ngrok)
        // Ini supaya Laravel tahu kalau dia lagi jalan di balik tunnel Ngrok (HTTPS)
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();