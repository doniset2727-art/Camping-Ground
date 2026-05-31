<?php

namespace App\Http\Requests;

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
     * Aturan validasi yang ketat
     */
    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'category'        => 'required|string|max:255', 
            'price_per_night' => 'required|numeric|min:0',
            'capacity'        => 'required|integer|min:1',
            'description'     => 'nullable|string',
            'image'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'image.max'   => 'Ukuran gambar maksimal adalah 2MB.',
            'image.mimes' => 'Format gambar harus berupa jpeg, png, jpg, atau webp.',
        ];
    }
}