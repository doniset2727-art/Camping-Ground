<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'first_name', 
        'last_name',  
        'email', 
        'avatar',
        'password',
        'phone', 
        'address', 
        'city', 
        'country',
        'role',
    ];

    /**
     * Atribut yang harus disembunyikan dalam bentuk Array atau JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atribut tambahan yang otomatis disertakan saat User di-convert ke JSON/Array
     */
    protected $appends = ['avatar_url', 'full_name'];

    /**
     * Mengonversi tipe data atribut.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // --- ACCESSORS ---

    /**
     * Gabungan nama untuk tampilan.
     */
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn () => trim("{$this->first_name} {$this->last_name}")
        );
    }

    /**
     * Mendapatkan URL foto profil.
     */
    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->avatar) {
                    return asset('storage/avatars/' . $this->avatar);
                }
                // Pakai full_name untuk inisial
                return 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=random&color=fff';
            }
        );
    }

    // --- RELATIONSHIPS ---

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // --- HELPERS ---

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}