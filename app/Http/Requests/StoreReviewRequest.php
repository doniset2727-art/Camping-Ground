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
            'camping_ground_id' => 'required|exists:camping_grounds,id',
            'rating'            => 'required|integer|min:1|max:5',
            'comment'           => 'required|string|min:5|max:500',
        ];
    }
    
    public function messages(): array
    {
        return [
            'rating.min'    => 'Rating minimal adalah 1 bintang.',
            'rating.max'    => 'Rating maksimal adalah 5 bintang.',
            'comment.min'   => 'Ulasan terlalu singkat, minimal 5 karakter.',
            'comment.max'   => 'Ulasan terlalu panjang, maksimal 500 karakter.',
        ];
    }
}