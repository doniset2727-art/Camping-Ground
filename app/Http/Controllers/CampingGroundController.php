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
     * Mengambil & Memfilter Katalog Camping Ground (Sisi Publik/API)
     */
    public function index(Request $request)
    {
        // FIX: Menggunakan Eloquent 'when()' agar filter jauh lebih bersih dan elegan
        $results = CampingGround::where('is_active', true)
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            ->when($request->filled('max_price'), function ($query) use ($request) {
                $query->where('price_per_night', '<=', $request->max_price);
            })
            ->latest() // Data terbaru/ter-update muncul paling atas
            ->get();

        return $this->successResponse($results, "Data camping ground berhasil difilter.");
    }

    /**
     * Menyimpan Data Slot Camping Baru (Fungsi Admin Endpoint API)
     */
    public function store(StoreCampingGroundRequest $request)
    {
        
        $camping = $this->service->storeCamping($request->validated());
        
        return $this->successResponse($camping, "Area Skyline berhasil disimpan dan dipublikasikan!", 201);
    }
}