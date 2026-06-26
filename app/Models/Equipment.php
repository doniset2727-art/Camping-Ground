<?php

namespace App\Models;

use App\Services\BookingService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Equipment extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit karena nama "equipment" bersifat uncountable
    protected $table = 'equipments';

    // Kolom yang diizinkan untuk diisi secara massal
    protected $fillable = [
        'name', 
        'description', 
        'price', 
        'stock', 
        'image', 
        'is_active'
    ];

    /**
     * Relasi ke model Booking (Many-to-Many)
     * Menghubungkan alat sewa dengan pesanan melalui tabel pivot booking_equipments
     */
    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_equipments', 'equipment_id', 'booking_id')
                    ->withPivot('quantity', 'price_per_unit', 'subtotal')
                    ->withTimestamps();
    }
}