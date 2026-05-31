<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendOtpEmail extends Mailable
{
    use Queueable, SerializesModels;

    // Menambahkan strict type 'string' untuk keamanan memori
    public string $otpCode;

    /**
     * Menerima lemparan kode OTP dari Job
     */
    public function __construct(string $otpCode)
    {
        $this->otpCode = $otpCode;
    }

    /**
     * Mengatur Judul/Subjek Surat di Kotak Masuk
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode OTP Rahasia Registrasi Akun - Skyline Grounds',
        );
    }

    /**
     * Mengatur Tampilan Isi Surat (Menggunakan View Sederhana)
     */
    public function content(): Content
    {
        return new Content(
            // Pastikan Anda memiliki file resources/views/auth/register-otp/email-template.blade.php
            view: 'auth.register-otp.email-template',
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