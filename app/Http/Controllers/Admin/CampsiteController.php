<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campsite;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class CampsiteController extends Controller
{
    public function index()
    {
        $campsites = Campsite::all();
        return view('admin.campsites.index', compact('campsites'));
    }

    public function create()
    {
        return view('admin.campsites.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input - SINKRONISASI KATEGORI KE-3
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_night' => 'required|numeric',
            'capacity' => 'required|integer',
            'category' => 'required|in:Regular Camp,Glamping,Explore Slots', // FIX: Tambahkan Explore Slots
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Olah Foto
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/campsites'), $imageName);
            $validated['image'] = $imageName;
        }

        // 3. Buat Slug Otomatis (Mencegah duplikasi slug jika nama sama bisa ditambah logic unik)
        $validated['slug'] = Str::slug($request->name);

        // 4. Simpan ke Database
        Campsite::create($validated);

        return redirect()->route('admin.campsites.index')->with('success', 'Area Skyline Berhasil Ditambahkan!');
    }

    public function edit($id)
    {
        $campsite = Campsite::findOrFail($id);
        return view('admin.campsites.edit', compact('campsite'));
    }

    public function update(Request $request, $id)
    {
        $campsite = Campsite::findOrFail($id);

        // 1. Validasi
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            // Tambahkan pengecekan slug yang unik tapi mengabaikan ID saat ini
            'price_per_night' => 'required|numeric',
            'capacity' => 'required|integer',
            'category' => 'required|in:Regular Camp,Glamping,Explore Slots',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Update Slug - KHUSUS UNTUK UPDATE
        // Kita generate slug baru dari nama, tapi HANYA jika namanya berubah.
        // Jika tidak ingin ribet, pastikan di database kolom slug tidak bentrok.
        $newSlug = Str::slug($request->name);
        
        // Cek apakah ada campsite LAIN yang pakai slug ini (selain dirinya sendiri)
        $slugExists = Campsite::where('slug', $newSlug)->where('id', '!=', $id)->exists();
        
        if ($slugExists) {
            return back()->withErrors(['name' => 'Nama area ini sudah digunakan, silakan gunakan nama lain.']);
        }

        $validated['slug'] = $newSlug;

        // 3. Logika Ganti Foto (tetap sama)
        if ($request->hasFile('image')) {
            if ($campsite->image && File::exists(public_path('uploads/campsites/' . $campsite->image))) {
                File::delete(public_path('uploads/campsites/' . $campsite->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/campsites'), $imageName);
            $validated['image'] = $imageName;
        }

        // 4. Eksekusi Update
        $campsite->update($validated);

        return redirect()->route('admin.campsites.index')->with('success', 'Area Skyline Berhasil Diperbarui!');
    }

    public function destroy($id)
    {
        $campsite = Campsite::findOrFail($id);
        
        if ($campsite->image && File::exists(public_path('uploads/campsites/' . $campsite->image))) {
            File::delete(public_path('uploads/campsites/' . $campsite->image));
        }

        $campsite->delete();
        return redirect()->route('admin.campsites.index')->with('success', 'Area Skyline Berhasil Dihapus!');
    }

    public function show($id)
    {
        return redirect()->route('admin.campsites.edit', $id);
    }
}