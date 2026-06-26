<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kode OTP Kamu - Skyline Grounds</title>
</head>
<body style="font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f8fafc; padding: 20px; margin: 0;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px 30px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-top: 6px solid #10b981;">

        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="margin: 0; color: #0f172a; font-size: 24px; font-weight: 900; font-style: italic; letter-spacing: 1px;">SKYLINE <span style="color: #10b981;">GROUNDS.</span></h1>
            <span style="font-size: 10px; color: #10b981; font-weight: bold; letter-spacing: 3px; text-transform: uppercase;">Premium Outdoor Hospitality</span>
        </div>

        <h2 style="color: #334155; text-align: center; margin-top: 0; font-size: 20px;">Halo, Penjelajah! 🏕️</h2>
        
        <p style="color: #64748b; line-height: 1.6; text-align: center; font-size: 15px;">
            Terima kasih telah memilih <strong>Skyline Grounds</strong> sebagai mitra petualanganmu. 
            Berikut adalah 6 digit kode OTP rahasia untuk memverifikasi alamat email kamu:
        </p>

        <div style="text-align: center; margin: 35px 0;">
            <span style="font-size: 36px; font-weight: 900; letter-spacing: 12px; color: #059669; background-color: #ecfdf5; padding: 20px 35px; border-radius: 12px; border: 2px dashed #34d399; display: inline-block;">
                {{ $otpCode }}
            </span>
        </div>

        <p style="color: #ef4444; font-size: 13px; text-align: center; font-weight: bold; margin-bottom: 20px;">
            *Kode ini hanya berlaku selama 5 menit. Jangan sebarkan kode ini kepada siapa pun.
        </p>

        <hr style="border: 0; border-top: 1px dashed #e2e8f0; margin: 30px 0;">

        <p style="color: #94a3b8; font-size: 11px; text-align: center; line-height: 1.5;">
            Jika Anda tidak merasa meminta kode ini, silakan abaikan email ini atau hubungi tim support kami.<br>
            &copy; {{ date('Y') }} Skyline Grounds. All rights reserved.
        </p>
    </div>
</body>
</html>