<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Repositories\CampingRepository;

class StoreBookingRequest extends FormRequest
{
    /**
     * Pastikan hanya user yang sudah login yang bisa melakukan booking.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Aturan validasi Hibrida (Lahan & Tiket & Alat)
     */
    public function rules(): array
    {
        return [
            'camping_ground_id' => [
                'required', 
                Rule::exists('camping_grounds', 'id')->where('is_active', true)
            ],
            
            // Validasi Tanggal
            'check_in'  => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            
            // Catatan perjalanan opsional
            'note'      => ['nullable', 'string', 'max:500'],

            // Validasi Harga Akhir dari Frontend (Akan di-double-check di Service)
            'total_price' => ['required', 'numeric', 'min:0'],
            
            // KOLOM BARU: Validasi Jumlah Lahan yang disewa
            'slot_count' => [
                'required',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) {
                    $campsite = app(CampingRepository::class)->findById($this->camping_ground_id);
                    // Jika Open Space, cek batas ketersediaan Lahan absolut
                    if ($campsite && $campsite->category === 'Open Space') {
                        if ($value > $campsite->capacity) {
                            $fail("Jumlah lahan yang dipesan melebihi total ketersediaan lahan ({$campsite->capacity} lahan).");
                        }
                    }
                }
            ],

            // KOLOM UPDATE: Validasi Jumlah Orang (Tamu)
            'guest_count' => [
                'required', 
                'integer', 
                'min:1',
                function ($attribute, $value, $fail) {
                    $campsite = app(CampingRepository::class)->findById($this->camping_ground_id);
                    
                    // Jika Privat (Bukan Open Space), batas orang sangat ketat sesuai kapasitas tenda
                    if ($campsite && $campsite->category !== 'Open Space') {
                        $requestedSlots = (int) $this->slot_count ?: 1;
                        $maxPeople = $campsite->capacity * $requestedSlots;
                        
                        if ($value > $maxPeople) {
                            $fail("Jumlah tamu melebihi batas maksimal ({$campsite->capacity} orang per kavling). Tambah jumlah lahan jika ingin membawa lebih banyak orang.");
                        }
                    }
                },
            ],

            // Validasi Nomor WhatsApp (Null-Safe Protection)
            'full_phone' => [
                Rule::requiredIf(function() {
                    return auth()->user() ? empty(auth()->user()->phone) : true;
                }),
                'nullable',
                'string', 
                'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/'
            ],

            // VALIDASI EKSKLUSIF: Sewa Alat (Hanya untuk Open Space)
            'equipments'   => [
                'nullable', 
                'array',
                function ($attribute, $value, $fail) {
                    $campsite = app(CampingRepository::class)->findById($this->camping_ground_id);
                    
                    // Jika mencoba sewa alat di kategori selain Open Space, blokir!
                    if ($campsite && $campsite->category !== 'Open Space') {
                        foreach ($value as $qty) {
                            if ($qty > 0) {
                                $fail("Maaf, fitur sewa perlengkapan hanya tersedia untuk area Open Space.");
                                break;
                            }
                        }
                    }
                }
            ],
            'equipments.*' => ['integer', 'min:0'],
        ];
    }

    /**
     * Pesan error kustom agar UX User tetap elegan
     */
    public function messages(): array
    {
        return [
            'camping_ground_id.required' => 'Area camping wajib dipilih.',
            'camping_ground_id.exists'   => 'Area camping yang dipilih tidak valid atau sedang ditutup.',
            'check_in.required'          => 'Tanggal check-in wajib ditentukan.',
            'check_in.after_or_equal'    => 'Tanggal check-in tidak boleh kurang dari hari ini.',
            'check_out.required'         => 'Tanggal check-out wajib ditentukan.',
            'check_out.after'            => 'Tanggal check-out harus lebih dari tanggal check-in.',
            'slot_count.required'        => 'Jumlah lahan/kavling yang disewa wajib diisi.',
            'slot_count.min'             => 'Minimal menyewa 1 lahan/kavling.',
            'guest_count.required'       => 'Jumlah orang wajib diisi.',
            'guest_count.min'            => 'Jumlah orang minimal 1 orang.',
            'note.max'                   => 'Catatan tambahan maksimal 500 karakter.',
            'full_phone.required'        => 'Nomor WhatsApp wajib diisi untuk pengiriman tiket.',
            'full_phone.regex'           => 'Format nomor tidak valid. Gunakan format (08xxx).',
            'equipments.array'           => 'Format data sewa alat tidak valid.',
            'equipments.*.integer'       => 'Jumlah sewa alat harus berupa angka bulat.',
            'equipments.*.min'           => 'Jumlah sewa alat tidak boleh kurang dari 0.',
        ];
    }
}