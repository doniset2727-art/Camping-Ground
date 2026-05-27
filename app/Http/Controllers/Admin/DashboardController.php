<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Cuan (Menghitung semua status yang sudah bayar lunas)
        $paidStatuses = ['success', 'settlement', 'capture', 'checked_in'];
        
        $totalRevenue = Booking::whereIn('status', $paidStatuses)->sum('total_price');
        $totalBookings = Booking::count();
        $pendingCount = Booking::where('status', 'pending')->count();
        
        // Menghitung tamu yang sudah bayar (Confirmed) dan yang sudah di lokasi (Checked In)
        $successCount = Booking::whereIn('status', ['success', 'settlement', 'capture'])->count();
        $checkedInCount = Booking::where('status', 'checked_in')->count();

        // 2. Ambil 10 data terbaru untuk tabel dashboard
        $recentBookings = Booking::with(['user', 'campsite'])
                            ->orderBy('created_at', 'desc')
                            ->take(10)
                            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 
            'totalBookings', 
            'pendingCount', 
            'successCount', 
            'checkedInCount', 
            'recentBookings'
        ));
    }

    /**
     * Fungsi Verifikasi Scan QR Tiket
     */
    public function verify($invoice)
    {
        try {
            // 1. Cari booking dengan relasi campsite & user agar data lengkap saat tampil di view
            $booking = Booking::with(['campsite', 'user'])
                ->where('invoice_number', $invoice)
                ->firstOrFail();

            // 2. Keamanan: Cek status pembayaran (Hanya yang sudah lunas yang bisa check-in)
            $allowedStatus = ['success', 'settlement', 'capture', 'confirmed'];
            if (!in_array(strtolower($booking->status), $allowedStatus)) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Gagal! Status pembayaran #' . $invoice . ' belum lunas atau expired.');
            }

            // 3. Keamanan: Cegah Double Check-in (Satu tiket hanya bisa di-scan sekali)
            if ($booking->status === 'checked_in') {
                $formattedTime = Carbon::parse($booking->check_in_at)->format('H:i');
                return redirect()->route('admin.dashboard')
                    ->with('info', 'Tiket ini sudah pernah di-scan pada pukul ' . $formattedTime . ' WIB.');
            }

            // 4. Update status menjadi checked_in & catat waktu kedatangan real-time
            $booking->update([
                'status' => 'checked_in',
                'check_in_at' => now(), 
            ]);

            // 5. Kirim ke halaman sukses verifikasi
            return view('admin.verify-success', compact('booking'))
                ->with('success', 'Check-in Berhasil! Selamat datang di Skyline Grounds.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Data tidak ditemukan! QR Code tidak terdaftar di sistem kami.');
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}