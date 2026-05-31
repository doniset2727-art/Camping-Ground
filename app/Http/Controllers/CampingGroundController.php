<?php

namespace App\Http\Controllers;

use App\Services\CampingService;
use App\Traits\ApiResponse;
use App\Models\CampingGround;
use App\Http\Requests\StoreCampingGroundRequest;
use Illuminate\Http\Request;

class CampingGroundController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected CampingService $service
    ) {}

    /**
     * Mengambil & Memfilter Katalog Camping Ground (Sisi Publik/Tamu)
     */
    public function index(Request $request)
    {
        // FIX: Hanya tampilkan area perkemahan yang sedang aktif beroperasi
        $query = CampingGround::where('is_active', true);

        // Filter berdasarkan Nama Area
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Filter berdasarkan Kategori Wisata
        if ($request->filled('category')) {
            $query->where('category', 'like', '%' . $request->category . '%');
        }

        // Filter berdasarkan Harga Maksimal per Malam
        if ($request->filled('max_price')) {
            $query->where('price_per_night', '<=', $request->max_price);
        }

        // FIX: Gunakan latest() agar data terbaru muncul paling atas
        $results = $query->latest()->get();

        return $this->successResponse($results, "Data camping ground berhasil difilter.");
    }

    /**
     * Menyimpan Data Slot Camping Baru (Fungsi Admin)
     */
    public function store(StoreCampingGroundRequest $request)
    {
        // FIX: Seluruh logika validasi, pembuatan slug, dan pemindahan file fisik gambar
        // HANYA ditangani oleh Service Layer (CampingService). Controller mendelegasikan tugas sepenuhnya.
        
        $camping = $this->service->storeCamping($request->validated());
        
        return $this->successResponse($camping, "Camping ground berhasil disimpan!", 201);
    }
}