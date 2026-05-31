<?php

namespace App\Repositories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class BookingRepository 
{
    /**
     * @return Booking
     */
    public function getModel(): Booking
    {
        return new Booking();
    }

    /**
     * Menyimpan Data Transaksi Booking Baru ke Database
     */
    public function create(array $data): Booking
    {
        return $this->getModel()->create($data);
    }

    /**
     * Mencari Data Pesanan Berdasarkan ID dan Kepemilikan User
     */
    public function findByIdAndUser(int $id, int $userId): ?Booking 
    {
        return $this->getModel()->where('id', $id)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Memperbarui Status Transaksi
     */
    public function updateStatus(Booking $booking, string $status): Booking 
    {
        $booking->update(['status' => $status]);
        return $booking;
    }

    /**
     * Mengambil Riwayat Pesanan Milik User
     */
    public function getByUserId(int $userId): Collection
    {
        return $this->getModel()->with('campsite') 
            ->where('user_id', $userId)
            ->latest() // Cara lebih clean dibanding ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * [TAMBAHAN UNTUK NIGHT AUDITOR]
     * Mengambil semua booking pending yang sudah lewat batas waktu (misal: > 24 jam)
     */
    public function getExpiredPendingBookings(int $hours = 24): Collection
    {
        return $this->getModel()->where('status', 'pending')
            ->where('created_at', '<', Carbon::now()->subHours($hours))
            ->get();
    }
}