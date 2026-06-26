<?php

namespace App\Services;

use App\Models\Booking; // FIX: Sekarang kita import model Booking, bukan User
use App\Jobs\SendWaBroadcastJob;
use Exception;

class BroadcastService
{
    /**
     * Menghitung total target pelanggan unik berdasarkan riwayat pesanan
     */
    public function getTargetCount(): int
    {
        // FIX: Mengambil data dari tabel bookings dan memfilter nomor unik (distinct)
        return Booking::whereNotNull('contact_whatsapp')
            ->where('contact_whatsapp', '!=', '')
            ->where('contact_whatsapp', '!=', '-')
            ->distinct('contact_whatsapp')
            ->count('contact_whatsapp');
    }

    /**
     * Memproses pengiriman pesan massal menggunakan Queue / Instan Sync
     * @throws Exception
     */
    public function sendMassMessage(string $message): int
    {
        // 1. Ambil semua nomor telepon PIC dari tabel bookings secara unik (Anti-Spam)
        $rawPhones = Booking::whereNotNull('contact_whatsapp')
            ->where('contact_whatsapp', '!=', '')
            ->where('contact_whatsapp', '!=', '-')
            ->distinct() // Hanya ambil 1 nomor meskipun dia pernah booking 10 kali
            ->pluck('contact_whatsapp')
            ->toArray();

        if (empty($rawPhones)) {
            throw new Exception('Tidak ada data nomor WhatsApp riwayat pesanan yang valid di database.');
        }

        // 2. Sanitasi Nomor Telepon agar sesuai standar Fonnte
        $cleanPhones = array_map(function($phone) {
            $cleaned = preg_replace('/[^0-9]/', '', $phone);
            if (str_starts_with($cleaned, '0')) {
                $cleaned = '62' . substr($cleaned, 1);
            }
            return $cleaned;
        }, $rawPhones);

        // Filter kembali untuk memastikan tidak ada nomor kosong setelah sanitasi
        // Gunakan array_unique untuk perlindungan ganda dari duplikasi
        $finalPhones = array_unique(array_filter($cleanPhones));

        if (empty($finalPhones)) {
            throw new Exception('Format nomor WhatsApp pelanggan di database tidak ada yang valid.');
        }

        // 3. Ambil Token Fonnte
        $waToken = config('services.fonnte.token');

        if (empty($waToken)) {
            throw new Exception('Token Fonnte belum dikonfigurasi di file konfigurasi.');
        }

        // 4. Delegasikan ke Job Antrean
        SendWaBroadcastJob::dispatch(array_values($finalPhones), $message, 2);

        return count($finalPhones);
    }
}