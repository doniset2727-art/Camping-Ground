<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'phone'            => 'required|string|max:20',
            'address'          => 'required|string|max:500',
            'city'             => 'nullable|string|max:100',
            'country'          => 'nullable|string|max:100',
            'avatar'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'password'         => [
                'nullable', 'string', 'confirmed',
                // Konsisten dengan keamanan standar pendaftaran awal
                Password::min(8)->mixedCase()->numbers()->symbols()->uncompromised()
            ],
            // Menggunakan rule bawaan Laravel untuk mengecek keaslian password saat ini
            'current_password' => ['required_with:password', 'current_password:web'], 
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.current_password' => 'Waduh! Password lama yang kamu masukkan salah. Perubahan digagalkan!',
            'password.uncompromised'            => 'Password terdeteksi tidak aman karena pernah bocor di internet. Gunakan kombinasi lain.',
        ];
    }
}