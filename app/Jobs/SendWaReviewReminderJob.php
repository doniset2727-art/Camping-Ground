<?php

namespace App\Jobs;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Throwable;

class SendWaReviewReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Batas maksimal percobaan jika server Fonnte gagal merespon
     */
    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected Booking $booking
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // 1. Double Check: Jika pesanan ternyata dibatalkan/expired di tengah jalan, batalkan reminder
        if (in_array($this->booking->status, ['cancelled', 'expired'])) {
            Log::info("Review Reminder Canceled: Pesanan #{$this->booking->invoice_number} berstatus {$this->booking->status}.");
            return;
        }

        $userPhone = $this->booking->contact_whatsapp;

        if (empty($userPhone)) {
            Log::error("Review Reminder Aborted: Tidak ada nomor WA untuk invoice #{$this->booking->invoice_number}");
            return;
        }

        // 2. Sanitasi nomor telepon ke standar Fonnte
        $cleanPhone = preg_replace('/[^0-9]/', '', $userPhone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        // 3. Ambil Token Fonnte
        $token = config('services.fonnte.token');

        if (empty($token)) {
            Log::error("Review Reminder Failed: Token Fonnte belum dikonfigurasi.");
            return;
        }

        // 4. Susun Pesan Ajakan Review + Link Langsung ke Halaman Review
        // (Asumsi rute halaman review kamu adalah 'reviews.create' atau sejenisnya)
        $reviewLink = url('/?invoice=' . $this->booking->invoice_number . '#reviews'); 

        $waMessage = "⛺ *BAGAIMANA PENGALAMANMU DI SKYLINE GROUNDS?*\n\n"
                   . "Halo *{$this->booking->user->first_name}*,\n"
                   . "Terima kasih telah berkunjung dan menjelajahi keasrian Skyline Grounds dengan nomor invoice *#{$this->booking->invoice_number}*.\n\n"
                   . "Kenyamananmu adalah prioritas kami. Boleh minta waktu 1 menit untuk memberikan ulasan/rating terbaikmu? Ulasanmu sangat berarti untuk perkembangan kawasan camp kami.\n\n"
                   . "Klik link di bawah ini untuk menulis ulasan ya:\n"
                   . $reviewLink . "\n\n"
                   . "Salam hangat,\n"
                   . "*Management Skyline Grounds* 🌲";

        // 5. Tembak API Fonnte
        $response = Http::withHeaders([
            'Authorization' => $token
        ])->post('https://api.fonnte.com/send', [
            'target'  => $cleanPhone,
            'message' => $waMessage,
            'delay'   => '1',
        ]);

        if ($response->successful()) {
            Log::info("Review Reminder Sent Successfully to {$cleanPhone} for invoice #{$this->booking->invoice_number}");
        } else {
            Log::error("Review Reminder Failed via Fonnte: " . $response->body());
            $response->throw();
        }
    }

    /**
     * Tangkap jika gagal total
     */
    public function failed(Throwable $exception): void
    {
        Log::error("Critical Error: Job Review Reminder gagal total untuk invoice #{$this->booking->invoice_number}. Error: {$exception->getMessage()}");
    }
}