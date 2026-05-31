<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'name', 
        'first_name', // Ditambahkan agar sinkron dengan database
        'last_name',  // Ditambahkan agar sinkron dengan database
        'email', 
        'avatar',
        'password',
        'phone', 
        'address', 
        'city', 
        'country',
        'role',
        // 'email_verified_at' DIHAPUS demi keamanan!
    ];

    /**
     * Atribut yang harus disembunyikan dalam bentuk Array atau JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Mengonversi tipe data atribut (Data Casting).
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * Accessor: Mendapatkan URL foto profil secara dinamis.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            // Umumnya file disimpan di disk 'public' (storage/app/public/avatars)
            // Pastikan Anda sudah menjalankan `php artisan storage:link`
            return asset('storage/avatars/' . $this->avatar);
        }

        // Generate otomatis berbasis inisial nama jika tidak ada foto
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random&color=fff';
    }

    /**
     * RELASI ELOQUENT: Seorang User memiliki banyak Booking
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * RELASI ELOQUENT: Seorang User memiliki banyak Review
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}