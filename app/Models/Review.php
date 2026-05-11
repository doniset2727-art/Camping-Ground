<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'camping_ground_id',
        'rating',
        'comment'
    ];

    // Relasi: Review ini milik siapa?
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Review ini untuk tempat camping mana?
    public function campingGround()
    {
        return $this->belongsTo(CampingGround::class);
    }
}