<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campsite extends Model
{
    use HasFactory;

    protected $table = 'camping_grounds';

    // Field yang boleh diisi (mass assignable)
    protected $fillable = [
    'name',
    'slug',
    'category', 
    'price_per_night',
    'capacity', 
    'description',
    'image'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'camping_ground_id');
    }
}