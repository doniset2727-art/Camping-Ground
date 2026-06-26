<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Tentukan apakah pengunjung diizinkan membuat request ini.
     */
    public function authorize(): bool
    {
        return auth()->check(); // Hanya pengunjung yang sudah login yang bisa ngedit profilnya
    }

    /**
     * Aturan validasi ketat yang diterapkan pada request update profil.
     */
    public function rules(): array
    {
        return [
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'phone'            => 'required|string|max:15', // Diselaraskan dengan kolom DB (maksimal 15)
            'address'          => 'required|string',
            'city'             => 'required|string|max:100', // Dibuat required agar tidak bisa dikosongkan
            'country'          => 'required|string|max:100',
            
            // Validasi khusus untuk foto profil (maksimal 2MB, format gambar yang aman)
            'avatar'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            
            // Aturan ganti password (opsional)
            'password'         => [
                'nullable', 
                'string', 
                'confirmed',
                // Tetap menggunakan pengamanan standar industri yang sama seperti saat daftar
                Password::min(8)->mixedCase()->numbers()->symbols()->uncompromised()
            ],
            // Jika ada isian di kolom 'password', maka 'current_password' wajib diisi dan harus valid
            'current_password' => ['nullable', 'required_with:password', 'current_password:web'], 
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
            'address.required'    => 'Alamat lengkap wajib diisi untuk keperluan administrasi.',
            'city.required'       => 'Kota asal wajib diisi.',
            'country.required'    => 'Negara asal wajib diisi.',
            
            // Pesan error untuk Avatar
            'avatar.image'        => 'File profil harus berupa gambar.',
            'avatar.mimes'        => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'avatar.max'          => 'Ukuran foto maksimal adalah 2MB. Coba kompres dulu ya!',

            // Pesan error untuk Ganti Password
            'password.confirmed'  => 'Konfirmasi password baru tidak cocok.',
            'password.min'        => 'Password minimal harus 8 karakter.',
            'password.mixed_case' => 'Password harus mengandung huruf BESAR dan kecil.',
            'password.numbers'    => 'Password wajib mengandung minimal satu angka.',
            'password.symbols'    => 'Password wajib mengandung minimal satu simbol (seperti @, #, $, dll).',
            'password.uncompromised'=> 'Password ini terdeteksi pernah bocor di internet. Gunakan kombinasi lain.',
            
            'current_password.required_with' => 'Kamu harus memasukkan password saat ini sebagai bukti persetujuan ganti password.',
            'current_password.current_password' => 'Waduh! Password lama yang kamu masukkan salah. Perubahan digagalkan!',
        ];
    }
}