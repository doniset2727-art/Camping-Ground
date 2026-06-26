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
     * Mencari data area camping spesifik berdasarkan ID (Digunakan untuk proses Edit & Delete)
     */
    public function findById($id): ?CampingGround
    {
        return CampingGround::findOrFail($id);
    }

    /**
     * Mencari data area camping spesifik berdasarkan Slug (Digunakan untuk URL Detail di Frontend)
     */
    public function findBySlug(string $slug): ?CampingGround
    {
        return CampingGround::where('slug', $slug)
            ->where('is_active', true) // Pastikan hanya bisa dilihat jika statusnya aktif
            ->firstOrFail();
    }

    /**
     * Menyimpan data area camping baru ke database
     */
    public function create(array $data): CampingGround
    {
        return CampingGround::create($data);
    }

    /**
     * Memperbarui data area camping yang sudah ada di database
     */
    public function update($id, array $data): bool
    {
        $campsite = $this->findById($id);
        return $campsite->update($data);
    }

    /**
     * Menghapus data area camping dari database
     */
    public function delete($id): bool
    {
        $campsite = $this->findById($id);
        return $campsite->delete();
    }
}