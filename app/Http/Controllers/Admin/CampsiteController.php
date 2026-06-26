<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampingGround;
use Illuminate\Http\Request;

// FIX 1: Panggil Form Request dengan namespace yang sudah disinkronkan di Tahap 2
use App\Http\Requests\Admin\StoreCampingGroundRequest;
use App\Http\Requests\Admin\UpdateCampingGroundRequest;

// Panggil Service yang menangani logika bisnis
use App\Services\CampingService;

class CampsiteController extends Controller
{
    protected CampingService $campingService;

    // Injeksi Service ke dalam Controller
    public function __construct(CampingService $campingService)
    {
        $this->campingService = $campingService;
    }

    public function index()
    {
        // FIX 2: Gunakan paginate() agar tombol pagination di index.blade.php berfungsi
        $campsites = CampingGround::latest()->paginate(10); 
        return view('admin.campsites.index', compact('campsites'));
    }

    public function create()
    {
        return view('admin.campsites.create');
    }

    public function store(StoreCampingGroundRequest $request)
    {
        $validated = $request->validated();

        // FIX 3: Backend Double-Protection (Keamanan Lapis Dua)
        // Pastikan tiket hanya ada harganya JIKA kategorinya Open Space
        if ($validated['category'] !== 'Open Space') {
            $validated['ticket_price'] = 0;
        }
        
        $this->campingService->storeCamping($validated);

        return redirect()->route('admin.campsites.index')->with('success', 'Area Skyline Berhasil Ditambahkan!');
    }

    public function edit($id)
    {
        $campsite = CampingGround::findOrFail($id);
        return view('admin.campsites.edit', compact('campsite'));
    }

    public function update(UpdateCampingGroundRequest $request, $id)
    {
        $validated = $request->validated();

        // FIX 3: Backend Double-Protection saat update data
        if ($validated['category'] !== 'Open Space') {
            $validated['ticket_price'] = 0;
        }
        
        $this->campingService->updateCamping($id, $validated);

        return redirect()->route('admin.campsites.index')->with('success', 'Area Skyline Berhasil Diperbarui!');
    }

    public function destroy($id)
    {
        // Panggil fungsi delete di Service yang juga akan menghapus file fisik gambarnya
        $this->campingService->deleteCamping($id);
        
        return redirect()->route('admin.campsites.index')->with('success', 'Area Skyline Berhasil Dihapus!');
    }

    public function show($id)
    {
        return redirect()->route('admin.campsites.edit', $id);
    }
}