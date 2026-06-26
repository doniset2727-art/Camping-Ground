<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Throwable;

class SendWaBroadcastJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $phoneNumbers; // Bisa menerima array maupun string tunggal
    public string $message;
    public int $delaySeconds;

    /**
     * Tentukan batas maksimal percobaan jika server API Fonnte sedang gangguan.
     * (Mencegah job nyangkut selamanya).
     */
    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct($phoneNumbers, string $message, int $delaySeconds = 2)
    {
        $this->phoneNumbers = $phoneNumbers;
        $this->message = $message;
        $this->delaySeconds = $delaySeconds;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // 1. Format target nomor WA (Fonnte meminta format pisahan koma untuk broadcast massal)
        $target = is_array($this->phoneNumbers) ? implode(',', $this->phoneNumbers) : $this->phoneNumbers;

        // 2. Ambil token murni dari config agar aman saat dicache di production
        $token = config('services.fonnte.token');

        if (empty($token)) {
            Log::error("Fonnte Broadcast Aborted: Token belum disetting di konfigurasi!");
            return;
        }

        // 3. Eksekusi API menggunakan Laravel HTTP Client
        $response = Http::withHeaders([
            'Authorization' => $token
        ])->post('https://api.fonnte.com/send', [
            'target'  => $target,
            'message' => $this->message,
            'delay'   => (string) $this->delaySeconds, // Fonnte lebih stabil jika delay dikirim sebagai string
        ]);

        // 4. Cek hasil dan catat ke Log Server
        if ($response->successful()) {
            $totalDiproses = count(explode(',', $target));
            Log::info("Fonnte Broadcast Success: {$totalDiproses} nomor diproses. Respon: " . $response->body());
        } else {
            Log::error("Fonnte Broadcast Failed: " . $response->body());
            
            // Lemparkan exception agar Laravel mencoba mengulang Job ini (retry)
            $response->throw(); 
        }
    }

    /**
     * Tangkap dan catat error jika job gagal total setelah 3x percobaan.
     */
    public function failed(Throwable $exception): void
    {
        Log::error("Fonnte Job Error Kritis: Gagal mengirim pesan WA Broadcast setelah {$this->tries}x percobaan. Pesan error: {$exception->getMessage()}");
    }
}