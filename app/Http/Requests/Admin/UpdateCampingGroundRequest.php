<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCampingGroundRequest extends FormRequest
{
    /**
     * Menentukan apakah user diizinkan melakukan request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi (Satpam Data).
     */
    public function rules(): array
    {
        $campsiteId = $this->route('campsite');

        return [
            'name' => [
                'required', 
                'string', 
                'max:255', 
                Rule::unique('camping_grounds', 'name')->ignore($campsiteId)
            ],
            'price_per_night' => 'required|numeric|min:0',
            'ticket_price'    => 'required|numeric|min:0',
            'capacity'        => 'required|integer|min:1',
            'category'        => 'required|in:Regular Camp,Glamping Luxe,Explore Slots,Open Space',
            'description'     => 'required|string',
            'image'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    /**
     * Kustomisasi pesan error.
     */
    public function messages(): array
    {
        return [
            'name.required'           => 'Nama area camping wajib diisi.',
            'name.unique'             => 'Nama area ini sudah digunakan, silakan gunakan nama lain.',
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
            'image.image'             => 'File harus berupa gambar.',
            'image.mimes'             => 'Format wajib: jpeg, png, jpg, atau webp.',
            'image.max'               => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}