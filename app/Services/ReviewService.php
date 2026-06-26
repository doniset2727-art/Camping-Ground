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
        // 1. Ambil Karcis Pesanan berdasarkan ID yang dikirim dari form
        $booking = Booking::with('campingGround')
                          ->where('id', $data['booking_id'])
                          ->first();

        // 2. CEK VALIDASI KEPEMILIKAN
        if (!$booking || $booking->user_id !== $user->id) {
            throw new Exception("Akses Ditolak! Karcis pesanan tidak valid atau bukan milikmu.", 403);
        }

        // 3. CEK VALIDASI BISNIS 1: Apakah sudah lunas atau check-in?
        $allowedStatus = ['success', 'settlement', 'checked_in'];
        if (!in_array(strtolower($booking->status), $allowedStatus)) {
            throw new Exception("Akses Ditolak! Ulasan hanya bisa diberikan untuk pesanan yang sudah lunas atau selesai.", 403);
        }

        // 4. CEK VALIDASI BISNIS 2 (ANTI-SPAM INVOICE): 1 Pesanan = 1 Ulasan
        // FIX: Sekarang kita mengecek berdasarkan pesanan, bukan berdasarkan tempat camp-nya
        $alreadyReviewed = Review::where('booking_id', $booking->id)
                                 ->where('user_id', $user->id) // Tambahkan baris ini
                                 ->exists();

        if ($alreadyReviewed) {
            throw new Exception("Gagal! Kamu sudah pernah mengirimkan ulasan untuk nomor invoice {$booking->invoice_number} ini.", 400);
        }

        // 5. Eksekusi Simpan Data Review Baru
        return Review::create([
            'user_id'           => $user->id,
            'camping_ground_id' => $booking->camping_ground_id, // Tetap disimpan untuk keperluan statistik rating tenda
            'booking_id'        => $booking->id,                // Tautkan secara permanen dengan karcis pesanan
            'rating'            => (int) $data['rating'],
            'comment'           => trim($data['comment']),
        ]);
    }
}