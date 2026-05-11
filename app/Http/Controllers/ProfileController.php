<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Tampilkan halaman edit profile
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    // Proses update data profile
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi data yang masuk
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'phone'      => 'required|string|max:15',
            'address'    => 'required|string',
            'city'       => 'nullable|string',
            'country'    => 'nullable|string',
            'avatar'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password'   => 'nullable|min:8|confirmed',
        ]);

        // Handle Upload Foto jika ada
        if ($request->hasFile('avatar')) {
            $fileName = time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('uploads/avatars'), $fileName);
            $user->avatar = $fileName;
        }

        // Update data (Email TIDAK dimasukkan ke sini agar tidak null)
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->name = $request->first_name . ' ' . $request->last_name;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->city = $request->city;
        $user->country = $request->country;

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profile berhasil diperbarui!');
    }
}