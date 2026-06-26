<?php

namespace App\Services;

use App\Repositories\CampingRepository;
use App\Models\CampingGround;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class CampingService
{
    protected CampingRepository $repository;

    public function __construct(CampingRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Mengambil semua daftar area camping.
     */
    public function listAllCamping(): Collection
    {
        return $this->repository->getAll();
    }

    /**
     * Mengambil daftar area camping yang berstatus aktif.
     */
    public function getActiveCamping(): Collection
    {
        return $this->repository->getActive();
    }

    /**
     * Memproses logika pembuatan area camping baru beserta file gambarnya.
     */
    public function storeCamping(array $data): CampingGround
    {
        // 1. Generate Slug otomatis dari nama area
        if (!empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // 2. Set default status aktif jika tidak disertakan
        $data['is_active'] = $data['is_active'] ?? true;

        // 3. Absolute Safety Net untuk Ticket Price
        $data['ticket_price'] = $data['ticket_price'] ?? 0;

        // 4. Handle File Upload (Sinkron dengan folder public/uploads/campsites/)
        if (isset($data['image']) && is_file($data['image'])) {
            $file = $data['image'];
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            
            // Pindahkan langsung ke public folder
            $file->move(public_path('uploads/campsites'), $filename);
            
            // Simpan nama filenya saja ke array data
            $data['image'] = $filename;
        }

        // 5. Delegasikan ke Repository untuk eksekusi query Insert
        return $this->repository->create($data);
    }

    /**
     * Memproses logika pembaruan (Edit) area camping.
     */
    public function updateCamping($id, array $data): bool
    {
        $campsite = $this->repository->findById($id);

        // Update slug jika nama ikut diubah
        if (!empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // Absolute Safety Net: Jika controller tidak mengirim ticket_price, gunakan yang lama
        if (!isset($data['ticket_price'])) {
            $data['ticket_price'] = $campsite->ticket_price;
        }

        // Handle Update File Gambar (Hapus fisik lama, simpan fisik baru)
        if (isset($data['image']) && is_file($data['image'])) {
            
            // Hapus file fisik lama agar penyimpanan server tidak bengkak
            if ($campsite->image && File::exists(public_path('uploads/campsites/' . $campsite->image))) {
                File::delete(public_path('uploads/campsites/' . $campsite->image));
            }

            // Upload file baru
            $file = $data['image'];
            $filename = time() . '_' . Str::slug($data['name'] ?? $campsite->name) . '.' . $file->getClientOriginalExtension();
            
            $file->move(public_path('uploads/campsites'), $filename);
            $data['image'] = $filename;
        }

        return $this->repository->update($id, $data);
    }

    /**
     * Memproses logika penghapusan area camping secara permanen.
     */
    public function deleteCamping($id): bool
    {
        $campsite = $this->repository->findById($id);
        
        // Bersihkan file foto dari server sebelum baris datanya dihapus
        if ($campsite->image && File::exists(public_path('uploads/campsites/' . $campsite->image))) {
            File::delete(public_path('uploads/campsites/' . $campsite->image));
        }

        return $this->repository->delete($id);
    }
}