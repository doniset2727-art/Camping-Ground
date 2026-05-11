<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Baris ini yang tadi bermasalah

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
    'first_name', 
    'last_name', 
    'name', 
    'email', 
    'avatar',
    'password',
    'phone', 
    'address', 
    'city', 
    'country'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('uploads/avatars/' . $this->avatar);
        }

        // Kalau user gapunya foto, kasih inisial nama dari UI Avatars
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random';
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}