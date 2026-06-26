<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendOtpEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    // FIX: Mengubah strict type menjadi 'int' agar selaras dengan hasil random_int() di Controller dan Job
    public int $otpCode;

    /**
     * Menerima lemparan kode OTP dari Job
     */
    public function __construct(int $otpCode)
    {
        $this->otpCode = $otpCode;
    }

    /**
     * Mengatur Judul/Subjek Surat di Kotak Masuk Email
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode OTP Rahasia Registrasi Akun - Skyline Grounds',
        );
    }

    /**
     * Mengatur Tampilan Isi Surat
     */
    public function content(): Content
    {
        return new Content(
            view: 'auth.register-otp.email-template',
            // FIX: Eksplisit melempar data ke file Blade agar lebih mudah dilacak
            with: [
                'otpCode' => $this->otpCode,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}