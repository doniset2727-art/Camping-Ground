<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'camping_ground_id',
        'invoice_number',
        'check_in',
        'check_out',
        'guest_count',
        'total_price',
        'note',
        'status',
        'snap_token' 
    ];

    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }

    public function campsite()
    {
        // Pastikan foreign key-nya sesuai dengan nama kolom di database kamu
        return $this->belongsTo(Campsite::class, 'camping_ground_id');
    }
}
