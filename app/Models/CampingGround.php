<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampingGround extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'location',
        'price_per_night',
        'description',
        'image'
    ];

    /**
     * Atribut tambahan yang akan muncul saat Model dikonversi ke JSON.
     *
     * @var array
     */
    protected $appends = ['image_url'];

    // --- RELATIONSHIPS ---

    /**
     * Relasi ke Review (Satu camping ground punya banyak review).
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // --- ACCESSORS ---

    /**
     * Mendapatkan URL lengkap untuk foto camping.
     * Diakses via $campingGround->image_url
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/camping/' . $this->image);
        }
        return null;
    }
}