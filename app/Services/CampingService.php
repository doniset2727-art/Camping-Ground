<?php

namespace App\Services;

use App\Repositories\CampingRepository;
use App\Models\CampingGround;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class CampingService
{
    protected CampingRepository $repository;

    public function __construct(CampingRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Mengambil semua daftar area camping
     */
    public function listAllCamping(): Collection
    {
        return $this->repository->getAll();
    }

    /**
     * Memproses logika pembuatan area camping baru
     */
    public function storeCamping(array $data): CampingGround
    {
        // 1. Generate Slug otomatis dari nama (Misal: "Skyline Royal Camp" -> "skyline-royal-camp")
        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // 2. Set default status aktif jika tidak di-passing dari form
        $data['is_active'] = $data['is_active'] ?? true;

        // 3. Handle File Upload Gambar (Jika admin mengunggah file)
        if (isset($data['image']) && is_file($data['image'])) {
            // Menyimpan file fisik ke folder: storage/app/public/camping
            $path = $data['image']->store('camping', 'public');
            
            // Mengubah nilai array menjadi nama file saja (untuk disimpan ke database)
            $data['image'] = basename($path);
        }

        // 4. Delegasikan ke Repository untuk eksekusi ke Database
        return $this->repository->create($data);
    }
}