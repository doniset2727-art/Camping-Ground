<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; 
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Carbon;

class Booking extends Model
{
    use HasFactory;

    // 1. SINKRONISASI CONSTANTS DENGAN MIDTRANS
    const STATUS_PENDING    = 'pending';
    const STATUS_SUCCESS    = 'success';    
    const STATUS_SETTLEMENT = 'settlement'; 
    const STATUS_CANCELLED  = 'cancelled';
    const STATUS_EXPIRED    = 'expired';
    const STATUS_CHECKED_IN = 'checked_in';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
    'user_id',
    'camping_ground_id',
    'invoice_number',
    'contact_whatsapp',
    'check_in',
    'check_out',
    'slot_count', 
    'guest_count',
    'total_price',
    'payment_type',
    'payment_method',
    'note',
    'snap_token',
    'status',
    'check_in_at',
];

    protected $appends = ['status_badge'];

    public function getPaymentMethodLabelAttribute()
    {
        $methodDetail = strtoupper($this->payment_method ?? 'MANUAL');
        
        return match($this->payment_type) {
            'bank_transfer' => 'TRANSFER ' . $methodDetail,
            'gopay'         => 'GO-PAY',
            'shopeepay'     => 'SHOPEEPAY',
            'credit_card'   => 'KARTU KREDIT',
            'cstore'        => $methodDetail, // Alfa/Indomaret
            'qris'          => 'QRIS',
            'akulaku'       => 'AKULAKU PAYLATER',
            'kredivo'       => 'KREDIVO',
            'dana'          => 'DANA',
            'ovo'           => 'OVO',
            default         => $methodDetail,
        };
    }

    /**
     * Mengonversi tipe data atribut (Data Casting Laravel).
     */
    protected function casts(): array
    {
        return [
            'check_in'  => 'datetime',
            'check_out' => 'datetime',
            'check_in_at' => 'datetime',
            'total_price' => 'decimal:2',
        ];
    }

    // --- SCOPES: Memudahkan filter booking ---
    
    public function scopePending(Builder $query): void
    {
        $query->where('status', self::STATUS_PENDING)
              ->where('created_at', '>=', now()->subHours(1));
    }

    public function scopeExpired(Builder $query): void
    {
        $query->where('status', self::STATUS_PENDING)
              ->where('created_at', '<', now()->subHours(1));
    }

    public function scopeSuccess(Builder $query): void
    {
        // Mengambil status success & settlement karena keduanya berarti "Lunas"
        $query->whereIn('status', [self::STATUS_SUCCESS, self::STATUS_SETTLEMENT]);
    }

    public function scopeCheckedIn(Builder $query): void
    {
        $query->where('status', self::STATUS_CHECKED_IN);
    }

    // --- RELASI ELOQUENT ---
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campingGround(): BelongsTo
    {
        return $this->belongsTo(CampingGround::class, 'camping_ground_id');
    }

    // --- HELPER & SMART ACCESSORS ---
    
    /**
     * Bikin view Blade kamu lebih bersih: $booking->isPaid()
     */
    public function isPaid(): bool
    {
        return in_array($this->status, [self::STATUS_SUCCESS, self::STATUS_SETTLEMENT]);
    }

    /**
     * Smart Accessor: Otomatis menerjemahkan status Midtrans menjadi Badge HTML yang elegan
     */
    // app/Models/Booking.php

    public function getStatusBadgeAttribute()
    {
        $status = strtolower($this->status);

        // Fail-safe untuk expired
        if ($status === self::STATUS_PENDING && now()->greaterThan($this->created_at->addHours(1))) {
            $status = self::STATUS_EXPIRED;
        }

        return match ($status) {
            self::STATUS_SUCCESS, self::STATUS_SETTLEMENT, 'capture' => 
                '<span class="inline-flex items-center px-3 py-1 bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-lg text-[9px] font-black uppercase"><i class="fas fa-check-circle mr-1"></i> LUNAS</span>',
            
            self::STATUS_CHECKED_IN => 
                '<span class="inline-flex items-center px-3 py-1 bg-sky-50 text-sky-600 border border-sky-200 rounded-lg text-[9px] font-black uppercase"><i class="fas fa-campground mr-1"></i> DI LOKASI</span>',

            self::STATUS_EXPIRED => 
                '<span class="inline-flex items-center px-3 py-1 bg-rose-50 text-rose-600 border border-rose-200 rounded-lg text-[9px] font-black uppercase"><i class="fas fa-times-circle mr-1"></i> EXPIRED</span>',

            self::STATUS_CANCELLED => 
                '<span class="inline-flex items-center px-3 py-1 bg-slate-50 text-rose-500 border border-rose-200 rounded-lg text-[9px] font-black uppercase"><i class="fas fa-ban mr-1"></i> CANCELLED</span>',

            default => 
                '<span class="inline-flex items-center px-3 py-1 bg-amber-50 text-amber-600 border border-amber-200 rounded-lg text-[9px] font-black uppercase"><i class="far fa-clock mr-1"></i> PENDING</span>',
        };
    }

    public function equipments()
    {
        return $this->belongsToMany(Equipment::class, 'booking_equipments', 'booking_id', 'equipment_id')
                    ->withPivot('quantity', 'price_per_unit', 'subtotal')
                    ->withTimestamps();
    }
}