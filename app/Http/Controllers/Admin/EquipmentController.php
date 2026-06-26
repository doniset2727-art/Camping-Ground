<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EquipmentController extends Controller
{
    /** Menampilkan daftar semua perlengkapan.*/
    public function index()
    {
        // Mengambil semua data alat, diurutkan dari yang terbaru
        $equipments = Equipment::latest()->paginate(10);
        
        return view('admin.equipments.index', compact('equipments'));
    }

    /**Menampilkan form untuk menambah alat baru.*/
    public function create()
    {
        return view('admin.equipments.create');
    }

    /** Menyimpan data alat baru ke database.*/
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validasi gambar
        ]);

        // Set default is_active
        $validated['is_active'] = $request->has('is_active');

        // LOGIKA UPLOAD GAMBAR
        if ($request->hasFile('image')) {
            // Simpan ke storage/app/public/equipments
            $validated['image'] = $request->file('image')->store('equipments', 'public');
        }

        Equipment::create($validated);

        return redirect()->route('admin.equipments.index')->with('success', 'Perlengkapan berhasil ditambahkan!');
    }

    /**Menampilkan form untuk mengedit alat.*/
    public function edit(Equipment $equipment)
    {
        return view('admin.equipments.edit', compact('equipment'));
    }

    /**Memperbarui data alat di database.*/
    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['is_active'] = $request->has('is_active');

        // LOGIKA UPDATE GAMBAR
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($equipment->image && Storage::disk('public')->exists($equipment->image)) {
                Storage::disk('public')->delete($equipment->image);
            }
            
            // Simpan gambar baru
            $validated['image'] = $request->file('image')->store('equipments', 'public');
        }

        $equipment->update($validated);

        return redirect()->route('admin.equipments.index')->with('success', 'Perlengkapan berhasil diperbarui!');
    }

    /*Menghapus (atau menonaktifkan) alat dari database.*/
    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return redirect()->route('admin.equipments.index')
                         ->with('success', 'Perlengkapan berhasil dihapus!');
    }
}