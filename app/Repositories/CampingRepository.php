<?php

namespace App\Repositories;

use App\Models\CampingGround;
use Illuminate\Database\Eloquent\Collection;

class CampingRepository
{
    /**
     * Mengambil semua data master area camping (Digunakan untuk halaman Dashboard Admin)
     */
    public function getAll(): Collection
    {
        // Menggunakan latest() agar lahan kemah yang baru ditambahkan muncul paling atas
        return CampingGround::latest()->get();
    }

    /**
     * Mengambil area camping yang HANYA sedang aktif (Digunakan untuk halaman Tamu/Frontend)
     */
    public function getActive(): Collection
    {
        return CampingGround::where('is_active', true)
            ->latest()
            ->get();
    }

    /**
     * Menyimpan data area camping baru ke database
     */
    public function create(array $data): CampingGround
    {
        // Namespace \App\Models\ dihapus karena sudah di-import di atas
        return CampingGround::create($data);
    }
}