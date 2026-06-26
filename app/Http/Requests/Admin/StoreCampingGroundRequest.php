<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCampingGroundRequest extends FormRequest
{
    /**
     * Pastikan hanya Admin yang bisa menambah area camping baru
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    /**
     * Aturan validasi (Satpam Data saat tambah data baru)
     */
    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255|unique:camping_grounds,name',
            'category'        => 'required|in:Regular Camp,Glamping Luxe,Explore Slots,Open Space',
            'price_per_night' => 'required|numeric|min:0',
            'ticket_price'    => 'required|numeric|min:0',
            'capacity'        => 'required|integer|min:1',
            'description'     => 'required|string',
            'image'           => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    /**
     * Pesan error kustom agar Admin tahu apa yang harus diperbaiki
     */
    public function messages(): array
    {
        return [
            'name.required'           => 'Nama area camping wajib diisi.',
            'name.unique'             => 'Nama area camping ini sudah terdaftar di sistem.',
            'category.required'       => 'Kategori area wajib dipilih.',
            'category.in'             => 'Kategori tidak valid.',
            'price_per_night.required'=> 'Harga per malam wajib diisi.',
            'price_per_night.numeric' => 'Harga per malam harus berupa angka.',
            'price_per_night.min'     => 'Harga tidak boleh negatif.',
            'ticket_price.required'   => 'Harga tiket masuk wajib diisi.',
            'ticket_price.numeric'    => 'Harga tiket masuk harus berupa angka.',
            'ticket_price.min'        => 'Harga tiket tidak boleh negatif.',
            'capacity.required'       => 'Maksimal kapasitas wajib ditentukan.',
            'capacity.integer'        => 'Kapasitas harus berupa angka bulat.',
            'capacity.min'            => 'Minimal kapasitas adalah 1 orang.',
            'description.required'    => 'Deskripsi wajib diisi.',
            'image.required'          => 'Foto utama wajib diupload.',
            'image.image'             => 'File harus berupa gambar.',
            'image.mimes'             => 'Format wajib: jpeg, png, jpg, atau webp.',
            'image.max'               => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}