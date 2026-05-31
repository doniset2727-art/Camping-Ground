<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kode OTP Kamu - Skyline Grounds</title>
</head>
<body style="font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f4f4; padding: 20px; margin: 0;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #2d3748; text-align: center; margin-top: 0;">Halo, Penjelajah!</h2>
        
        <p style="color: #4a5568; line-height: 1.6; text-align: center;">
            Terima kasih telah memilih <strong>Skyline Grounds</strong> sebagai mitra petualanganmu. 
            Berikut adalah 6 digit kode OTP rahasia untuk memverifikasi alamat email kamu:
        </p>

        <div style="text-align: center; margin: 30px 0;">
            <span style="font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #22c55e; background-color: #f0fdf4; padding: 15px 30px; border-radius: 8px; border: 2px dashed #22c55e; display: inline-block;">
                {{ $otpCode }}
            </span>
        </div>

        <p style="color: #e53e3e; font-size: 13px; text-align: center; font-weight: bold; margin-bottom: 20px;">
            *Kode ini hanya berlaku selama 5 menit. Jangan sebarkan kode ini kepada siapa pun.
        </p>

        <hr style="border: 0; border-top: 1px solid #edf2f7; margin: 20px 0;">

        <p style="color: #a0aec0; font-size: 11px; text-align: center;">
            Jika Anda tidak merasa meminta kode ini, silakan abaikan email ini atau hubungi tim support kami.
        </p>
    </div>
</body>
</html>