<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Services\ProfileService;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __construct(
        protected ProfileService $profileService
    ) {}

    /**
     * Tampilkan Halaman Edit Profile
     */
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    /**
     * Proses Update Data Profile
     */
    public function update(UpdateProfileRequest $request)
    {
        // Controller hanya mendelegasikan Request yang sudah LULUS VALIDASI ke Service
        $this->profileService->updateProfile(Auth::user(), $request->validated());

        return back()->with('success', 'Profil petualangmu berhasil diperbarui.');
    }
}