<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\CampingGround; // FIX: Menggunakan model yang benar

class StoreBookingRequest extends FormRequest
{
    /**
     * Tentukan apakah user diizinkan melakukan request ini.
     */
    public function authorize(): bool
    {
        // Hanya pengunjung yang sudah login yang bisa melakukan booking
        return auth()->check();
    }

    /**
     * Dapatkan rules validasi yang berlaku.
     */
    public function rules(): array
    {
        return [
            'camping_ground_id' => ['required', 'exists:camping_grounds,id'],
            'check_in'          => ['required', 'date', 'after_or_equal:today'],
            'check_out'         => ['required', 'date', 'after:check_in'],
            'guest_count'       => [
                'required', 
                'integer', 
                'min:1',
                // Validasi tambahan: Cek kapasitas langsung dari database
                function ($attribute, $value, $fail) {
                    // FIX: Memanggil CampingGround, bukan Campsite
                    $campsite = CampingGround::find($this->camping_ground_id);
                    if ($campsite && $value > $campsite->capacity) {
                        $fail("Jumlah tamu melebihi kapasitas maksimal ({$campsite->capacity} orang).");
                    }
                },
            ],
            // Sanitasi nomor telepon: pastikan numeric dan panjang yang wajar
            'full_phone'        => ['required', 'string', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/'],
        ];
    }

    /**
     * Pesan kustom untuk feedback user yang lebih baik.
     */
    public function messages(): array
    {
        return [
            'full_phone.regex' => 'Format nomor telepon tidak valid. Gunakan format yang benar (contoh: 0812... atau 62812...).',
            'check_out.after'  => 'Tanggal check-out harus setelah tanggal check-in.',
        ];
    }
}