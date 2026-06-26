<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    /**
     * Mengarahkan user ke halaman login Google
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Menangani callback dari Google setelah user memilih akun
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            
            // Mencari user berdasarkan email
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Jika user sudah ada di database, langsung login
                Auth::login($user);
            } else {
                // Jika user belum ada, buat akun baru secara otomatis
                $fullName = $googleUser->getName();
                $nameParts = explode(' ', $fullName, 2);
                $firstName = $nameParts[0];
                $lastName = $nameParts[1] ?? '';

                $newUser = User::create([
                    'first_name'        => $firstName,
                    'last_name'         => $lastName,
                    'email'             => $googleUser->getEmail(),
                    // Set password acak agar aman. User bisa masuk via Google 
                    // atau ubah sandi lewat fitur "Lupa Password" nanti.
                    'password'          => Hash::make(Str::random(16)), 
                    'avatar'            => $googleUser->getAvatar(), 
                    'role'              => 'user', 
                    'email_verified_at' => now(), 
                    
                    // Beri nilai default untuk data profil lainnya
                    'phone'             => '-',
                    'address'           => '-',
                    'city'              => '-',
                    'country'           => '-',
                ]);

                Auth::login($newUser);
            }

            // =======================================================
            // FIX UX TERBARU: REDIRECT BERDASARKAN ROLE (SINKRONISASI)
            // =======================================================
            $loggedInUser = Auth::user();

            if (strtolower($loggedInUser->role) === 'admin') {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat bekerja, Admin Skyline Grounds!');
            }

            // Arahkan pengunjung biasa kembali ke Landing Page (Beranda)
            return redirect()->intended(route('home'))->with('success', 'Berhasil masuk dengan Google! Siap untuk petualangan selanjutnya?');

        } catch (\Exception $e) {
            // DEBUGGING: Jika login Google gagal, buka komentar di bawah ini untuk melihat pesan error aslinya
            // dd($e->getMessage());
            
            return redirect()->route('login')->with('error', 'Gagal masuk dengan Google. Silakan coba lagi atau gunakan login manual.');
        }
    }
}