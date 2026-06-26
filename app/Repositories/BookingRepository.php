<?php

namespace App\Repositories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class BookingRepository 
{
    /**
     * SUNTIKAN MODEL (Dependency Injection) menggunakan PHP 8+ Property Promotion
     */
    public function __construct(
        protected Booking $model
    ) {}

    /**
     * Mengembalikan instance model utama
     */
    public function getModel(): Booking
    {
        return $this->model;
    }

    /**
     * Menyimpan Data Transaksi Booking Baru ke Database
     */
    public function create(array $data): Booking
    {
        return $this->model->create($data);
    }

    /**
     * Mencari Data Pesanan Berdasarkan ID dan Kepemilikan User
     */
    public function findByIdAndUser(int $id, int $userId): ?Booking 
    {
        // Eager load equipments agar saat memanggil di detail/invoice tidak perlu query lagi
        return $this->model->with(['campingGround', 'equipments'])
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * FIX: Mencari Data Pesanan Berdasarkan Nomor Invoice
     * PERBAIKAN: Eager Load 'equipments' ditambahkan agar Webhook & Check-in langsung punya data alat
     */
    public function findByInvoice(string $invoiceNumber): ?Booking
    {
        return $this->model->with(['user', 'campingGround', 'equipments'])
            ->where('invoice_number', $invoiceNumber)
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
     * PERBAIKAN: Tambah 'equipments' agar riwayat user bisa menampilkan daftar alat tanpa N+1 Query
     */
    public function getByUserId(int $userId): Collection
    {
        return $this->model->with(['campingGround', 'equipments']) 
            ->where('user_id', $userId)
            ->latest() 
            ->get();
    }

    /**
     * Mengambil Semua Data Transaksi untuk Dashboard Manajemen Admin Panel
     * PERBAIKAN: Tambah 'equipments' agar Admin bisa menyiapkan alat yang disewa
     */
    public function getAllForAdmin(): Collection
    {
        return $this->model->with(['user', 'campingGround', 'equipments'])
            ->latest()
            ->get();
    }

    /**
     * Mengambil semua booking pending yang sudah lewat batas waktu (Untuk Otomatisasi Pembatalan)
     * CRITICAL FIX: Wajib Eager Load 'equipments' agar Task Scheduler bisa melakukan Restock (kembalikan stok alat)
     */
    public function getExpiredPendingBookings(int $hours = 24): Collection
    {
        return $this->model->with('equipments')
            ->where('status', Booking::STATUS_PENDING)
            ->where('created_at', '<', Carbon::now()->subHours($hours))
            ->get();
    }
}