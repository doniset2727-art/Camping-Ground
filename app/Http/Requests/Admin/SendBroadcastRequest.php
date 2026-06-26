<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SendBroadcastRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Keamanan Mutlak: Hanya user yang login DAN memiliki role admin yang bisa broadcast
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            // FIX: Tambahkan batas maksimal 4000 karakter agar sesuai limit API WhatsApp/Fonnte
            'message' => 'required|string|min:10|max:4000',
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Pesan promosi tidak boleh kosong.',
            'message.string'   => 'Format pesan harus berupa teks.',
            'message.min'      => 'Pesan terlalu singkat. Buat minimal 10 karakter agar lebih informatif.',
            'message.max'      => 'Pesan terlalu panjang. Maksimal 4000 karakter agar tidak ditolak oleh server WhatsApp.',
        ];
    }
}