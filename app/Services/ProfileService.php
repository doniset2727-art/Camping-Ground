<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class ProfileService
{
    /**
     * Memproses pembaruan data pengunjung dan manajemen file foto profil
     */
    public function updateProfile(User $user, array $data): User
    {
        // 1. Manajemen File: Tangani Upload Avatar
        if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
            
            // Hapus avatar lama jika ada (dan pastikan file tersebut memang ada di storage)
            if ($user->avatar && !str_starts_with($user->avatar, 'http') && $user->avatar !== 'default.png') {
                if (Storage::disk('public')->exists('avatars/' . $user->avatar)) {
                    Storage::disk('public')->delete('avatars/' . $user->avatar);
                }
            }
            
            // Simpan foto baru ke folder storage/app/public/avatars
            $path = $data['avatar']->store('avatars', 'public');
            $data['avatar'] = basename($path);
        }

        // 2. Persiapkan array data untuk sinkronisasi Database
        $updateData = [
            'first_name' => strip_tags($data['first_name']),
            'last_name'  => strip_tags($data['last_name']),
            'phone'      => strip_tags($data['phone']),
            'address'    => strip_tags($data['address']),
            'city'       => strip_tags($data['city']),
            'country'    => strip_tags($data['country']),
        ];

        // 3. Masukkan nama file avatar ke array update hanya jika ada file baru
        if (isset($data['avatar'])) {
            $updateData['avatar'] = $data['avatar'];
        }

        // 4. Update Password hanya jika diisi
        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        // 5. Eksekusi pembaruan ke Database
        $user->update($updateData);

        // DEBUG: Uncomment baris di bawah kalau masih membandel, cek log untuk melihat data yang benar-benar tersimpan
        // Log::info('Profile updated successfully', ['user_id' => $user->id, 'data' => $updateData]);

        return $user;
    }
}