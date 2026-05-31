<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCampingGroundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'price_per_night' => 'required|numeric|min:0',
            'capacity'        => 'required|integer|min:1',
            'category'        => 'required|in:Skyline Slots,Explore Slots',
            'description'     => 'required|string',
            'image'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }
}