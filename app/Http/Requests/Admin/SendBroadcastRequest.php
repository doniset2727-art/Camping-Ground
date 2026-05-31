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
            'message' => 'required|string|min:10',
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Pesan promosi tidak boleh kosong.',
            'message.min'      => 'Pesan terlalu singkat. Buat minimal 10 karakter.',
        ];
    }
}