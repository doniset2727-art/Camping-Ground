<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Pastikan hanya user yang sudah login yang bisa mengirim request
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'booking_id'        => 'required|exists:bookings,id',
            'camping_ground_id' => 'required|exists:camping_grounds,id',
            'rating'            => 'required|integer|min:1|max:5',
            'comment'           => 'required|string|min:10|max:500', 
        ];
    }
    
    public function messages(): array
    {
        return [
            'booking_id.required'        => 'Data pesanan tidak ditemukan. Pastikan kamu mengakses dari link yang benar.',
            'booking_id.exists'          => 'Karcis pesanan tidak valid di sistem kami.',
            'camping_ground_id.required' => 'Lokasi camping tidak valid.',
            'rating.required'            => 'Kamu belum memberikan bintang penilaian.',
            'rating.min'                 => 'Penilaian minimal adalah 1 bintang.',
            'rating.max'                 => 'Penilaian maksimal adalah 5 bintang.',
            'comment.required'           => 'Kolom ulasan tidak boleh kosong.',
            'comment.min'                => 'Ulasan terlalu singkat. Bagikan sedikit lebih banyak pengalaman serumu! (min. 10 karakter)',
            'comment.max'                => 'Ulasan terlalu panjang, maksimal 500 karakter.',
        ];
    }
}