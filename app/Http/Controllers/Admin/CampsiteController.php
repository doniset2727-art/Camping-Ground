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
        $validated = $request->validate([
            'name' => 'required',
            'price_per_night' => 'required|numeric',
            'capacity' => 'required|numeric',
            'category' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/campsites'), $imageName);
            $validated['image'] = $imageName;
        }

        $validated['slug'] = Str::slug($request->name);

        Campsite::create($validated);

        return redirect()->route('admin.campsites.index')->with('success', 'Area Berhasil Ditambahkan!');
    }

    public function edit($id)
    {
        $campsite = Campsite::findOrFail($id);
        return view('admin.campsites.edit', compact('campsite'));
    }

    public function update(Request $request, $id)
    {
        $campsite = Campsite::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required',
            'price_per_night' => 'required|numeric',
            'capacity' => 'required|numeric',
            'category' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus foto lama agar tidak menumpuk di hosting/laptop
            if ($campsite->image && File::exists(public_path('uploads/campsites/' . $campsite->image))) {
                File::delete(public_path('uploads/campsites/' . $campsite->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/campsites'), $imageName);
            $validated['image'] = $imageName;
        }

        $validated['slug'] = Str::slug($request->name);
        $campsite->update($validated);

        return redirect()->route('admin.campsites.index')->with('success', 'Area Berhasil Diperbarui!');
    }

    public function destroy($id)
    {
        $campsite = Campsite::findOrFail($id);
        
        // Hapus foto sebelum datanya dihapus
        if ($campsite->image && File::exists(public_path('uploads/campsites/' . $campsite->image))) {
            File::delete(public_path('uploads/campsites/' . $campsite->image));
        }

        $campsite->delete();
        return redirect()->route('admin.campsites.index')->with('success', 'Area Berhasil Dihapus!');
    }
}