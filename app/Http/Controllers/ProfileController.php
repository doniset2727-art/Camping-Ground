<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Services\ProfileService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    /**
     * Injeksi ProfileService menggunakan Constructor Property Promotion (PHP 8+)
     */
    public function __construct(
        protected ProfileService $profileService
    ) {}

    /**
     * Menampilkan Halaman Pengaturan Profil
     */
    public function edit()
    {
        // Hapus dd() di sini!
        return view('profile.edit', [
            'user' => Auth::user()
        ]);
    }
    /**
     * Memproses Update Data Profil
     */
    public function update(UpdateProfileRequest $request)
    {
        // Debug: Log data yang masuk sebelum diproses (Hapus ini jika sudah jalan)
        // Log::info('Update Data:', $request->validated());

        // Delegate ke Service
        $this->profileService->updateProfile(Auth::user(), $request->validated());

        return back()->with('success', 'Mantap! Profil penjelajahmu berhasil diperbarui.');
    }
}