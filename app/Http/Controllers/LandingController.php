<?php

namespace App\Http\Controllers;

use App\Models\CampingGround;
use App\Models\Review;
use App\Models\Booking; 
use App\Models\Equipment; // FIX: Import Model Equipment untuk fasilitas sewa alat
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Menampilkan Halaman Utama (Landing Page) Skyline Grounds.
     */
    public function index(Request $request)
    {
        // 1. Mengambil data master lokasi kemah yang berstatus aktif
        $featuredCampsites = CampingGround::withAvg('reviews', 'rating')
            ->where('is_active', true)
            ->latest() 
            ->get();

        // 2. LOGIKA BARU: Mengambil data fasilitas sewa alat tenda dll
        // Mengambil SEMUA data alat (nanti difilter statusnya di tampilan depan)
        $equipments = Equipment::all();

        // 3. Mengambil ulasan pengunjung terbaik (Rating 4-5) untuk Testimoni
        $latestReviews = Review::with(['user', 'campingGround'])
            ->where('rating', '>=', 4)
            ->latest()
            ->take(6)
            ->get();

        // =========================================================================
        // LOGIKA DETEKSI LINK WHATSAPP REMINDER ULASAN
        // =========================================================================
        $activeBookingForReview = null;

        // Cek apakah ada kiriman parameter 'invoice' di URL dan user sudah dalam posisi login
        if ($request->filled('invoice') && auth()->check()) {
            $invoiceNumber = $request->query('invoice');

            // Cari data booking yang sesuai dengan invoice dan pemilik akun yang login
            $booking = Booking::with('campingGround')
                ->where('invoice_number', $invoiceNumber)
                ->where('user_id', auth()->id())
                ->first();

            if ($booking) {
                // Aturan Keamanan: Hanya boleh diulas jika berstatus lunas/selesai
                $allowedStatus = ['success', 'settlement', 'checked_in'];
                
                // Aturan Anti-Spam: Pastikan nomor invoice ini belum pernah membuat ulasan
                $alreadyReviewed = Review::where('booking_id', $booking->id)->exists();

                if (in_array(strtolower($booking->status), $allowedStatus) && !$alreadyReviewed) {
                    // Jika semua syarat lolos, gembok form ulasan di landing page terbuka
                    $activeBookingForReview = $booking;
                }
            }
        }

        // 4. Mengirimkan semua data ke view landing.blade.php (Tambahkan $equipments ke compact)
        return view('frontend.landing', compact('featuredCampsites', 'equipments', 'latestReviews', 'activeBookingForReview'));
    }
}