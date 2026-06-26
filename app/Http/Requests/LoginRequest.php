<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Tentukan apakah pengunjung diizinkan untuk membuat request ini.
     */
    public function authorize(): bool
    {
        return true; // Publik, siapa saja (termasuk tamu) bisa mencoba login
    }

    /**
     * Aturan validasi yang diterapkan pada request login.
     */
    public function rules(): array
    {
        return [
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'], 
        ];
    }

    /**
     * Pesan kustom bahasa Indonesia jika pengunjung salah isi form.
     */
    public function messages(): array
    {
        return [
            'email.required'    => 'Alamat email wajib diisi, Penjelajah.',
            'email.string'      => 'Format input email tidak valid.',
            'email.email'       => 'Format email tidak sesuai atau tidak dikenali.',
            
            'password.required' => 'Kata sandi wajib diisi untuk masuk.',
            'password.string'   => 'Format kata sandi tidak valid.',
            
            'remember.boolean'  => 'Pilihan Ingat Saya tidak valid.',
        ];
    }
}