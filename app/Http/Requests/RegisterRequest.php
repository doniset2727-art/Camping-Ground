<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Session;

class RegisterRequest extends FormRequest
{
    /**
     * Tentukan apakah pengunjung diizinkan untuk membuat request ini.
     */
    public function authorize(): bool
    {
        // Proteksi Lapis Baja: Hanya yang sudah lolos OTP (ada di session) yang boleh mengeksekusi form ini
        return Session::get('email_verified') === true;
    }

    /**
     * Aturan validasi ketat yang diterapkan pada request pendaftaran.
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'phone'      => 'required|string|max:15',
            'city'       => 'required|string|max:100',
            'country'    => 'required|string|max:100',
            'address'    => 'required|string',
            'password'   => [
                'required',
                'string',
                'confirmed', // Otomatis mengecek kecocokan dengan input 'password_confirmation' di form
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(), // Mengecek ke database global agar tidak pakai password pasaran/bocor
            ],
        ];
    }

    /**
     * Pesan kustom bahasa Indonesia jika pengunjung salah isi form.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'Nama depan wajib diisi, Penjelajah.',
            'last_name.required'  => 'Nama belakang tidak boleh kosong.',
            'phone.required'      => 'Nomor WhatsApp wajib diisi.',
            'phone.max'           => 'Nomor WhatsApp maksimal 15 digit.',
            'city.required'       => 'Kota asal wajib diisi.',
            'country.required'    => 'Negara asal wajib diisi.',
            'address.required'    => 'Alamat lengkap wajib diisi untuk keperluan administrasi.',
            
            // Pesan khusus untuk Password
            'password.required'   => 'Password wajib diisi untuk mengamankan akunmu.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok dengan password yang kamu buat.',
            'password.min'        => 'Password minimal harus 8 karakter.',
            'password.mixed_case' => 'Password harus mengandung kombinasi huruf BESAR dan kecil.',
            'password.numbers'    => 'Password wajib mengandung minimal satu angka.',
            'password.symbols'    => 'Password wajib mengandung minimal satu simbol (seperti @, #, $, dll).',
            'password.uncompromised' => 'Password ini terdeteksi pernah bocor di internet. Demi keamanan, silakan gunakan kombinasi lain.',
        ];
    }
}