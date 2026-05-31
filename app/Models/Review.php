<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'user_id',
        'camping_ground_id',
        'rating',
        'comment'
    ];

    /**
     * Mengonversi tipe data atribut (Data Casting).
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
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
        return $this->belongsTo(CampingGround::class);
    }
}