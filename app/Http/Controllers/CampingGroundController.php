<?php

namespace App\Http\Controllers;

use App\Services\CampingService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CampingGroundController extends Controller
{
    use ApiResponse;

    protected $service;

    public function __construct(CampingService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $query = \App\Models\CampingGround::query();

        // Filter berdasarkan Nama
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Filter berdasarkan Lokasi
        if ($request->has('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter berdasarkan Harga Maksimal
        if ($request->has('max_price')) {
            $query->where('price_per_night', '<=', $request->max_price);
        }

        $results = $query->get();

        return $this->successResponse($results, "Data camping ground berhasil difilter.");
    }

    public function store(Request $request)
    {
        // Coba tambahkan ini untuk melihat isi request jika masih gagal
        // return response()->json($request->all());

        $request->validate([
            'name' => 'required|string',
            'location' => 'required|string',
            'price_per_night' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['name', 'location', 'price_per_night', 'description']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Simpan ke folder 'camping' di disk 'public'
            // Secara otomatis akan membuat folder storage/app/public/camping
            $file->storeAs('camping', $filename, 'public');
            
            $data['image'] = $filename;
        }

        $camping = $this->service->storeCamping($data);
        return $this->successResponse($camping, "Camping ground berhasil disimpan!", 201);
    }
}