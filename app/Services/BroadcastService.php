<?php

namespace App\Services;

use App\Models\User;
use App\Jobs\SendWaBroadcastJob;
use Exception;

class BroadcastService
{
    /**
     * Menghitung total target pelanggan yang memiliki nomor WA valid
     */
    public function getTargetCount(): int
    {
        return User::whereNotNull('phone')
            ->where('phone', '!=', '')
            ->where('phone', '!=', '-')
            ->count();
    }

    /**
     * Memproses pengiriman pesan massal menggunakan Queue (Latar Belakang)
     * @throws Exception
     */
    public function sendMassMessage(string $message): int
    {
        // Langsung ambil sebagai array agar mudah diproses oleh Job
        $users = User::whereNotNull('phone')
            ->where('phone', '!=', '')
            ->where('phone', '!=', '-')
            ->pluck('phone')
            ->toArray();

        if (empty($users)) {
            throw new Exception('Gagal mengirim: Tidak ada data nomor WhatsApp pelanggan yang valid di database.');
        }

        $waToken = config('services.fonnte.token');

        // FIX: Menghapus pengecekan nilai spesifik token agar tidak memblokir token asli
        if (empty($waToken)) {
            throw new Exception('Gagal: Token Fonnte belum dikonfigurasi di pengaturan aplikasi.');
        }

        // ==========================================
        // PENDELEGASIAN TUGAS KE QUEUE (ASYNCHRONOUS)
        // ==========================================
        // Kasir (Service) hanya melempar data ke Kurir (Job), lalu langsung mengembalikan respon sukses ke Admin
        
        // Parameter: Array nomor telepon, isi pesan, dan delay (misal: 2 detik per pesan agar tidak di-banned WhatsApp)
        SendWaBroadcastJob::dispatch($users, $message, 2);

        return count($users);
    }
}