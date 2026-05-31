<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class CampingGround extends Model
{
    use HasFactory;

    /**
     * Boot model untuk menambahkan Global Scope 'is_active'.
     * Dengan ini, semua query otomatis hanya mengambil data yang aktif.
     */
    protected static function booted()
    {
        static::addGlobalScope('active', function (Builder $builder) {
            $builder->where('is_active', true);
        });
    }

    protected $fillable = [
        'name',
        'slug',
        'category',
        'price_per_night',
        'capacity',
        'description',
        'image',
        'is_active'
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
            'capacity'        => 'integer',
            'is_active'       => 'boolean',
        ];
    }

    // --- RELATIONSHIPS ---

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function bookings(): HasMany
    {
        // Pastikan nama kolom foreign key di tabel bookings adalah 'camping_ground_id'
        return $this->hasMany(Booking::class, 'camping_ground_id');
    }

    // --- ACCESSORS ---

    /**
     * FIX: Mengubah jalur asset agar sesuai dengan yang digunakan di Controller/View
     * Menggunakan folder 'uploads/campsites/' agar konsisten.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path('uploads/campsites/' . $this->image))) {
            return asset('uploads/campsites/' . $this->image);
        }
        // Fallback ke gambar default jika tidak ditemukan
        return asset('images/default-campsite.jpg');
    }
}