<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Review extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'user_id',
        'camping_ground_id',
        'booking_id',
        'rating',
        'comment'
    ];

    /**
     * Mengonversi tipe data atribut (Data Casting Laravel 11).
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    // --- LOCAL SCOPES ---

    /**
     * SCOPE: Mengambil ulasan terbaik (Bintang 4 & 5).
     * Berguna banget buat query di halaman utama (Landing Page).
     */
    public function scopeHighlyRated(Builder $query): void
    {
        $query->where('rating', '>=', 4);
    }

    // --- RELATIONSHIPS ---

    /**
     * Relasi: Review ini ditulis oleh satu User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Review ini ditujukan untuk satu Camping Ground.
     */
    public function campingGround(): BelongsTo
    {
        // FIX: Tambahkan parameter 'camping_ground_id' secara eksplisit
        // Biar Laravel nggak salah nebak nama kolom foreign key-nya
        return $this->belongsTo(CampingGround::class, 'camping_ground_id');
    }

    /**
     * Relasi: Review ini terikat dengan satu Booking (Invoice).
     * FIX BARU: Menambahkan jembatan data untuk memperbaiki error di Dashboard Admin.
     */
    public function booking(): BelongsTo
    {
        // Menambahkan parameter 'booking_id' secara eksplisit untuk keamanan
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}