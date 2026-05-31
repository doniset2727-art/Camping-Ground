<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Booking extends Model
{
    use HasFactory;

    // 1. Definisikan Constants untuk status agar terhindar dari typo
    const STATUS_PENDING   = 'pending';
    const STATUS_PAID      = 'paid';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_EXPIRED   = 'expired'; // Tambahkan jika ada status expired

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'user_id',
        'camping_ground_id',
        'invoice_number',
        'check_in',
        'check_out',
        'check_in_at',
        'guest_count',
        'total_price',
        'note',
        'status',
        'snap_token'
    ];

    /**
     * Mengonversi tipe data atribut (Data Casting).
     */
    protected function casts(): array
    {
        return [
            'check_in'    => 'date',
            'check_out'   => 'date',
            'check_in_at' => 'datetime',
            'total_price' => 'decimal:2',
        ];
    }

    /**
     * SCOPE: Memudahkan filter booking berdasarkan status
     */
    public function scopePending(Builder $query): void
    {
        $query->where('status', self::STATUS_PENDING);
    }

    public function scopePaid(Builder $query): void
    {
        $query->where('status', self::STATUS_PAID);
    }

    /**
     * RELASI ELOQUENT: Booking ini milik satu User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * RELASI ELOQUENT: Booking ini memesan satu Campsite (Camping Ground)
     */
    public function campsite(): BelongsTo
    {
        return $this->belongsTo(CampingGround::class, 'camping_ground_id');
    }
}