<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str; // Ditambahkan untuk fitur pengecekan string

class CampingGround extends Model
{
    use HasFactory;

    // Proteksi Keamanan: Hanya kolom ini yang boleh diisi melalui form/service
    protected $fillable = [
        'name',
        'slug',
        'category',
        'price_per_night',
        'ticket_price',
        'capacity',
        'description',
        'image',
        'is_active'
    ];

    // Menambahkan virtual attribute agar otomatis ikut terpanggil saat menjadi JSON/API
    protected $appends = ['image_url', 'avg_rating'];

    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
            'capacity'        => 'integer',
            'is_active'       => 'boolean',
        ];
    }

    // --- 1. LOCAL SCOPES ---
    
    /**
     * Panggil ini di Landing Page: CampingGround::active()->get()
     * Jangan pakai ini di Admin, biar Admin bisa lihat semua data.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    // --- 2. RELATIONSHIPS ---

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'camping_ground_id');
    }

    // --- 3. ACCESSORS (Virtual Attributes) ---

    /**
     * Dapatkan URL gambar dengan aman (Super Smart Fallback)
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                // 1. Cek apakah ada file foto fisik di folder public
                if ($this->image && file_exists(public_path('uploads/campsites/' . $this->image))) {
                    return asset('uploads/campsites/' . $this->image);
                }

                // 2. Jika foto tidak ada/dihapus, Backend otomatis mengirimkan gambar estetik sesuai kategorinya!
                if (Str::contains($this->category, 'Glamping')) {
                    return 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=800&q=80';
                } elseif (Str::contains($this->category, 'Regular')) {
                    return 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=800&q=80';
                }
                
                // 3. Fallback terakhir jika kategori tidak dikenali
                return 'https://images.unsplash.com/photo-1504280390467-3335b40d750d?auto=format&fit=crop&w=800&q=80';
            }
        );
    }

    /**
     * Dapatkan rata-rata rating otomatis untuk ditampilkan di Frontend
     * Bisa langsung dipanggil di blade: {{ $campsite->avg_rating }}
     */
    protected function avgRating(): Attribute
    {
        return Attribute::make(
            get: fn () => round($this->reviews()->avg('rating') ?? 0, 1)
        );
    }
}