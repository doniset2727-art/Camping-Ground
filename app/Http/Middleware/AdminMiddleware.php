<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cek apakah role-nya adalah admin
        if (Auth::user()->role === 'admin') {
            return $next($request);
        }

        // 3. Jika login tapi BUKAN admin, lempar balik ke home dengan pesan error
        return redirect('/')->with('error', 'Akses ditolak! Area ini hanya untuk petugas Skyline.');
    }
}