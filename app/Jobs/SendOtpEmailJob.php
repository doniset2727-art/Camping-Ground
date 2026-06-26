<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\SendOtpEmail; 
use Throwable;

class SendOtpEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $email;
    public int $otpCode;

    /**
     * Tentukan batas maksimal percobaan jika pengiriman email gagal.
     * (Mencegah infinite loop jika server SMTP sedang down).
     */
    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(string $email, int $otpCode)
    {
        $this->email = $email;
        $this->otpCode = $otpCode;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Eksekusi pengiriman email menggunakan Mailable
        Mail::to($this->email)->send(new SendOtpEmail($this->otpCode));
    }

    /**
     * Tangkap dan catat error jika job gagal setelah batas maksimal (3x percobaan).
     */
    public function failed(Throwable $exception): void
    {
        Log::error("Gagal mengirim OTP ke {$this->email} untuk Skyline Grounds. Error: {$exception->getMessage()}");
    }
}