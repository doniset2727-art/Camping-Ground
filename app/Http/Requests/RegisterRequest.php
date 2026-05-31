<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Session;

class RegisterRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna diizinkan untuk membuat request ini.
     */
    public function authorize(): bool
    {
        // Proteksi Tambahan: Hanya yang sudah lolos OTP (ada di session) yang boleh submit
        return Session::get('email_verified') === true;
    }

    /**
     * Aturan validasi yang diterapkan pada request.
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'password'   => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(), // Mencegah penggunaan password yang pernah bocor
            ],
            'phone'      => 'required|string|max:15',
            'address'    => 'required|string',
            'city'       => 'required|string|max:100',
            'country'    => 'required|string|max:100',
        ];
    }

    /**
     * Pesan kustom jika validasi gagal.
     */
    public function messages(): array
    {
        return [
            'password.uncompromised' => 'Password terdeteksi tidak aman karena pernah bocor di internet. Silakan gunakan kombinasi lain.',
            'password.min'           => 'Password minimal harus 8 karakter.',
            'password.mixed_case'    => 'Password harus kombinasi huruf besar dan kecil.',
            'password.numbers'       => 'Password wajib mengandung minimal satu angka.',
            'password.symbols'       => 'Password wajib mengandung minimal satu simbol khusus.',
        ];
    }
}