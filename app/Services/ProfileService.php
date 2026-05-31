<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ProfileService
{
    /**
     * Memproses pembaruan data pengguna dan manajemen file avatar
     */
    public function updateProfile(User $user, array $data): User
    {
        // 1. Tangani Upload Avatar
        if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
            
            // Cegah penghapusan jika avatar lama adalah URL eksternal (Google SSO/UI Avatar) atau file default
            if ($user->avatar && !str_starts_with($user->avatar, 'http') && $user->avatar !== 'default.png') {
                Storage::disk('public')->delete('avatars/' . $user->avatar);
            }
            
            // Simpan ke storage/app/public/avatars
            $path = $data['avatar']->store('avatars', 'public');
            $data['avatar'] = basename($path);
        }

        // 2. Persiapkan array data untuk sinkronisasi Database
        $updateData = [
            'first_name' => strip_tags($data['first_name']),
            'last_name'  => strip_tags($data['last_name']),
            'name'       => trim(strip_tags($data['first_name'] . ' ' . $data['last_name'])),
            'phone'      => strip_tags($data['phone']),
            'address'    => strip_tags($data['address']),
            'city'       => strip_tags($data['city'] ?? ''),
            'country'    => strip_tags($data['country'] ?? ''),
        ];

        // 3. Masukkan avatar baru jika ada
        if (isset($data['avatar'])) {
            $updateData['avatar'] = $data['avatar'];
        }

        // 4. Enkripsi password baru jika diisi
        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        // 5. Eksekusi pembaruan
        $user->update($updateData);

        return $user;
    }
}