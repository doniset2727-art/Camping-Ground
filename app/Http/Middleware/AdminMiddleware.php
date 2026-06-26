<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Menangani request masuk dan mencegah pengunjung biasa menyusup ke halaman Admin.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Pintu Gerbang Luar: Cek apakah user belum login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Sesi telah habis atau Anda belum login. Silakan masuk terlebih dahulu.');
        }

        // 2. Pintu Gerbang Utama (RBAC): Cek role dengan aman (Case-Insensitive)
        if (strtolower(Auth::user()->role) === 'admin') {
            return $next($request); // Persilakan masuk ke Controller
        }

        // 3. Penyusup Terdeteksi: Jika login tapi BUKAN admin, tendang ke beranda
        return redirect('/')->with('error', 'Akses ditolak! Area ini khusus untuk petugas dan admin Skyline Grounds.');
    }
}