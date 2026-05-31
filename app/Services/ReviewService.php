<?php

namespace App\Services;

use App\Models\Review;
use App\Models\Booking;
use App\Models\User;
use Exception;

class ReviewService
{
    /**
     * Memproses logika bisnis penyimpanan ulasan
     * @throws Exception
     */
    public function submitReview(User $user, array $data): Review
    {
        $siteId = $data['camping_ground_id'];

        // 1. CEK VALIDASI BISNIS 1: Apakah benar-benar pernah nge-camp dan sukses bayar?
        // FIX: Menggunakan status database internal (bukan status mentah Midtrans)
        $hasValidBooking = Booking::where('user_id', $user->id)
            ->where('camping_ground_id', $siteId)
            ->whereIn('status', ['success', 'confirmed', 'checked_in']) 
            ->exists();

        if (!$hasValidBooking) {
            throw new Exception("Akses Ditolak! Anda tidak bisa memberikan ulasan karena belum memiliki riwayat transaksi yang LUNAS di area ini.", 403);
        }

        // 2. CEK VALIDASI BISNIS 2 (ANTI-SPAM): Cek apakah user sudah pernah mengulas tenda ini?
        $alreadyReviewed = Review::where('user_id', $user->id)
            ->where('camping_ground_id', $siteId)
            ->exists();

        if ($alreadyReviewed) {
            throw new Exception("Gagal! Anda sudah pernah mengirimkan ulasan untuk tempat camping ini sebelumnya.", 400);
        }

        // 3. Eksekusi Simpan Data Review Baru
        return Review::create([
            'user_id'           => $user->id,
            'camping_ground_id' => $siteId,
            'rating'            => $data['rating'],
            'comment'           => trim($data['comment']),
        ]);
    }
}