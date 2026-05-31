<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampingGround; // FIX: Menggunakan Single Source of Truth
use App\Services\CampingService;
use App\Http\Requests\StoreCampingGroundRequest;
use App\Http\Requests\Admin\UpdateCampingGroundRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CampsiteController extends Controller
{
    public function __construct(
        protected CampingService $campingService
    ) {}

    public function index()
    {
        // FIX: Menampilkan data terbaru di atas
        $campsites = CampingGround::latest()->get(); 
        return view('admin.campsites.index', compact('campsites'));
    }

    public function create()
    {
        return view('admin.campsites.create');
    }

    public function store(StoreCampingGroundRequest $request)
    {
        // FIX: Pendelegasian penuh ke Service Layer
        $this->campingService->storeCamping($request->validated());

        return redirect()->route('admin.campsites.index')->with('success', 'Area Skyline Berhasil Ditambahkan!');
    }

    public function edit($id)
    {
        $campsite = CampingGround::findOrFail($id);
        return view('admin.campsites.edit', compact('campsite'));
    }

    public function update(UpdateCampingGroundRequest $request, $id)
    {
        $campsite = CampingGround::findOrFail($id);
        $data = $request->validated();

        // Cek duplikasi slug untuk update (mengabaikan ID saat ini)
        $newSlug = Str::slug($data['name']);
        if (CampingGround::where('slug', $newSlug)->where('id', '!=', $id)->exists()) {
            return back()->withInput()->withErrors(['name' => 'Nama area ini sudah digunakan oleh spot lain.']);
        }
        $data['slug'] = $newSlug;

        // Logika upload gambar menggunakan Storage Facade
        if ($request->hasFile('image')) {
            if ($campsite->image) {
                Storage::disk('public')->delete('camping/' . $campsite->image);
            }
            $path = $request->file('image')->store('camping', 'public');
            $data['image'] = basename($path);
        }

        $campsite->update($data);

        return redirect()->route('admin.campsites.index')->with('success', 'Area Skyline Berhasil Diperbarui!');
    }

    public function destroy($id)
    {
        $campsite = CampingGround::findOrFail($id);
        
        // Bersihkan file fisik gambar menggunakan Storage Facade
        if ($campsite->image) {
            Storage::disk('public')->delete('camping/' . $campsite->image);
        }

        $campsite->delete();
        
        return redirect()->route('admin.campsites.index')->with('success', 'Area Skyline Berhasil Dihapus!');
    }

    public function show($id)
    {
        return redirect()->route('admin.campsites.edit', $id);
    }
}