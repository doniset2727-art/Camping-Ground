<p align="center">
  <a href="#" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="350" alt="Laravel Logo">
  </a>
</p>

# 🏕️ Skyline Grounds - Sistem Reservasi Wisata Camping Ground

Selamat datang di repositori backend **Skyline Grounds**, sebuah aplikasi ekosistem marketplace komersial berbasis web enterprise menggunakan **Laravel 11.x** untuk mengelola pemesanan slot area camping secara *real-time* yang terintegrasi penuh dengan Payment Gateway **Midtrans Sandbox** serta Protokol Keamanan Pendaftaran **Pre-Register OTP Verification**.

---

## 🏗️ Arsitektur Backend & Desain Sistem

Proyek ini dibangun menggunakan arsitektur modern untuk menjaga kode tetap bersih (*Clean Code*), terisolasi, berperforma tinggi, dan mudah dirawat (*maintainable*):
* **Separation of Concerns (SoC):** Memisahkan logika HTTP penanganan request di `BookingController` dengan Logika Bisnis (*Business Logic*) utama yang diletakkan di dalam `BookingService` (Service Layer).
* **Repository Pattern:** Mengisolasi query langsung ke database menggunakan `BookingRepository` untuk meningkatkan fleksibilitas skalabilitas data di masa depan.
* **Overlap Date Logic:** Sistem dilengkapi algoritma proteksi tanggal masuk dan keluar (*Check-in & Check-out Overlap*) untuk mencegah terjadinya *double-booking* pada spot camping yang sama di rentang waktu yang sama.
* **Pre-Register OTP System Architecture:** Gerbang keamanan pendaftaran berlapis 3 langkah (*Multi-step Auth*). Mengamankan database utama dari manipulasi bot dan email fiktif dengan cara mengunci verifikasi email di depan sebelum akun resmi tercipta.

---

## 📜 Log Perjalanan & Riwayat Perbaikan Sistem (Development Logs)

Catatan *step-by-step* perbaikan besar (*Bug Fixing*), pengamanan enkripsi, dan rilis fitur mutakhir yang berhasil diselesaikan secara bertahap:

### 1. Konsolidasi Arsitektur & Pembersihan File Duplikat
* **Masalah:** Terjadi konflik internal server (Error 500) akibat adanya dua file pengendali pembayaran yang bentrok, yaitu `BookingController.php` dan `PaymentCallbackController.php`. Rute API memanggil file yang salah sehingga data tidak terproses.
* **Solusi:** Menghapus file `PaymentCallbackController.php` dan menyatukan seluruh logika penanganan pembayaran di dalam satu pintu, yaitu method `callback` pada `BookingController.php` demi konsistensi pengelolaan relasi data Booking.

### 2. Sinkronisasi Variabel Validasi Signature Midtrans
* **Masalah:** Terjadi *Internal Server Error (500)* pada log Ngrok pasca-pembayaran karena adanya ketidakcocokan gaya penulisan variabel (*typo underscore* seperti `$order_id`, `$status_code`, `$gross_amount`) yang menyebabkan PHP mengalami kegagalan runtime (*undefined variable*).
* **Solusi:** Memastikan variabel yang digunakan untuk membuat *signature key hash* (`$request->order_id`, `$request->status_code`, `$request->gross_amount`) sama persis dengan properti yang dikirim oleh Midtrans, lalu menggabungkannya dengan `server_key` untuk proses enkripsi `hash("sha512", ...)` yang valid.

### 3. Resolusi Validasi Kontrak ENUM Database MySQL
* **Masalah:** Log Ngrok mendeteksi kesalahan `400 Bad Request` dengan pesan error: `SQLSTATE[01000]: Warning: 1265 Data truncated for column 'status' at row 1`. MySQL menolak memasukkan string status `'settlement'` karena tipe data kolom `status` di database berupa `ENUM` dan hanya menerima opsi terbatas (`success`, `pending`, `cancelled`).
* **Solusi:** Mengubah logika pemetaan status di dalam Controller. Ketika Midtrans mengirimkan status `'settlement'` atau `'capture'`, Laravel secara otomatis akan mengonversi nilainya dan memperbarui database menggunakan string **`'success'`** sehingga sesuai dengan kontrak database.

### 4. Pembatasan Masa Aktif Token Menjadi 1 Jam & Pengamanan UI Blade
* **Fitur Baru:** Mengubah masa tenggang pembayaran token Snap Midtrans dari *default* 24 jam menjadi **1 jam (60 menit)** untuk menghindari slot camping digantung terlalu lama oleh calon pengunjung yang tidak serius.
* **Implementasi Backend:** Menambahkan parameter konfigurasi array `'expiry'` (`unit => 'minute'`, `duration => 60`) ke dalam payload params di `BookingService.php` saat meminta token ke Midtrans.
* **Implementasi Frontend:** Menambahkan logika pengondisian berbasis waktu menggunakan library `Carbon` pada `history.blade.php`. Jika status pesanan masih `pending` namun umur `created_at` sudah melewati 1 jam (`addHour()->isPast()`), tombol **Lanjut Bayar** otomatis disembunyikan dan diganti dengan lencana (badge) **Expired**.

### 5. Implementasi Sistem Pre-Register OTP Berlapis & Proteksi Session-Binding
* **Masalah Keamanan:** Kerentanan pada sistem pendaftaran tradisional yang membolehkan email palsu/asal-asalan masuk ke database utama (menyebabkan penumpukan data sampah) serta resiko serangan pembajakan form (*Replay Attack*).
* **Solusi Total:** Membangun sistem pendaftaran mandiri 3 Langkah Terisolasi menggunakan enkripsi Session Server:
  * **Langkah 1 (Validasi RFC/DNS):** Menambahkan validasi ketat `email:rfc,dns` untuk menolak domain email fiktif di internet, memicu *Mailable Class* `SendOtpEmail` untuk menembak kode 6 digit acak aman ke email target, lalu mengunci email di dalam session internal.
  * **Langkah 2 (Anti-Replay Attack):** Memeriksa kecocokan kode OTP dan memastikan waktu pakai belum kadaluwarsa (maksimal 5 menit). Begitu sukses, token OTP langsung dimusnahkan otomatis dari tabel temporary `otp_verifications` agar tidak bisa dieksploitasi ulang.
  * **Langkah 3 (Session-Binding Registration):** Menampilkan form biodata diri dan password kuat (*Strong Password Validation*). Email dikunci mati secara `readonly` bersumber langsung dari Session Server. Menggagalkan upaya hacker yang mencoba memanipulasi parameter form HTML lewat aplikasi pihak ketiga (seperti Postman).

---

## 🔐 Konfigurasi Lingkungan Pengujian Surati (Mail Server Env)

Untuk menunjang simulasi pengiriman email OTP pada lingkungan lokal (*localhost/testing*) tanpa mengotori Gmail asli, sistem diintegrasikan dengan **Mailtrap Sandbox**. Pastikan konfigurasi pada file `.env` di komputer Anda telah disesuaikan sebagai berikut:

```env
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=a1f68d38bec1fb
MAIL_PASSWORD=f7e79a164d8969
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@campin.id"
MAIL_FROM_NAME="Skyline Grounds"

## Ritual Harian Memulai Coding (Daily Development Workflow)
Karena proyek ini menggunakan Static Domain Gratis dari Ngrok, konfigurasi alamat jembatan di file .env (APP_URL) dan tautan Payment Notification URL di Dashboard Midtrans Sandbox sudah terkunci permanen di alamat:
https://unsoporific-blaine-gospelly.ngrok-free.dev

Setiap kali membuka VS Code atau menyalakan laptop untuk melanjutkan pengembangan, jalankan ritual 3 langkah terminal ini:

Langkah 1: Jalankan Server Lokal Laravel
Buka terminal VS Code utama, pastikan berada di direktori project, lalu hidupkan server:

Bash
php artisan serve

Langkah 2: Jalankan Scheduler Masa Aktif Tiket
Buka tab terminal kedua khusus untuk memicu skrip Task Scheduling agar Laravel secara aktif mengecek pesanan pending yang melewati batas 1 jam setiap menitnya:

Bash
php artisan schedule:work

Langkah 3: Bersihkan Hambatan Cache (Setiap Perubahan Struktur)
Jika melakukan perubahan pada file rute (routes/web.php) atau berkas lingkungan (.env), jalankan perintah pembersihan sakti ini:

Bash
php artisan optimize:clear

## 5. Komponen Utama Pengawasan Sistem (Testing Monitoring Panels)
Selama tahap pengembangan dan pengujian alur pendaftaran OTP hingga transaksi Midtrans, pastikan memantau panel instrumen berikut secara berkala:

1. Mailtrap Sandbox Dash: Memantau masuknya 6 digit surat kode rahasia OTP yang dikirim oleh sistem.

2. Ngrok Active Terminal: Memastikan terowongan URL webhook https yang menjembatani server lokal laptop dengan server luar internet (Midtrans) tidak terputus.

3. phpMyAdmin Database: Memperhatikan pergerakan data transient pada tabel otp_verifications serta memastikan penulisan data profil final masuk sempurna ke tabel users.

4. Laravel Log System (storage/logs/laravel.log): Kotak hitam perekam jejak untuk menginspeksi rincian baris kode apabila server mengalami kegagalan runtime (crash).

5. Artisan Server Console: Memantau kode respon log HTTP (Request status logger) seperti 200 OK, 302 Found, atau 500 Internal Error.