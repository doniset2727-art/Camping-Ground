<?php
namespace App\Repositories;
use App\Models\Booking;

class BookingRepository 
{

    public function create($data)
    {
        return \App\Models\Booking::create([
            'user_id'           => $data['user_id'],
            'camping_ground_id' => $data['camping_ground_id'],
            'invoice_number'    => $data['invoice_number'], 
            'check_in'          => $data['check_in'],
            'check_out'         => $data['check_out'],
            'guest_count'       => $data['guest_count'],
            'note'              => $data['note'] ?? null,
            'total_price'       => $data['total_price'],
            'status'            => $data['status'] ?? 'pending',
            'snap_token'        => $data['snap_token'] ?? null,
        ]);

    }

    public function findByIdAndUser($id, $userId) {
        return \App\Models\Booking::where('id', $id)->where('user_id', $userId)->first();
    }

    public function updateStatus($booking, $status) {
            $booking->status = $status;
            $booking->save();
        return $booking;
    }

    public function getByUserId($userId)
    {
        return \App\Models\Booking::with('campingGround') // Load data camping ground-nya juga
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}