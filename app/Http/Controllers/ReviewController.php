<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    use ApiResponse;

    public function store(Request $request)
{
    $request->validate([
        'camping_ground_id' => 'required|exists:camping_grounds,id',
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'required|string|min:5',
    ]);

    // CEK VALIDASI BISNIS: Apakah user punya booking yang VALID (bukan cancelled)?
    $hasBooking = \App\Models\Booking::where('user_id', $request->user()->id)
        ->where('camping_ground_id', $request->camping_ground_id)
        ->where('status', '!=', 'cancelled') // Mencegah review jika dicancel
        ->exists();

    if (!$hasBooking) {
        return $this->errorResponse("Anda tidak bisa memberikan review karena tidak memiliki riwayat kunjungan yang valid.", 403);
    }

    $review = \App\Models\Review::create([
        'user_id' => $request->user()->id,
        'camping_ground_id' => $request->camping_ground_id,
        'rating' => $request->rating,
        'comment' => $request->comment,
    ]);

    return $this->successResponse($review, "Review berhasil dikirim!", 201);
}
}