<?php

namespace App\Http\Controllers;

use App\Services\BookingService;
use App\Traits\ApiResponse;
use App\Models\Booking;
use App\Models\Campsite;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    use ApiResponse;

    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Tampilan Riwayat Pesanan untuk Admin
     */
    public function adminIndex()
    {
        // Sesuaikan relasi ke 'campsite'
        $allBookings = Booking::with(['user', 'campsite'])->get();
        return $this->successResponse($allBookings, "Data semua pesanan (Admin)");
    }

    /**
     * Data untuk Dashboard Admin
     */
    public function adminDashboard()
    {
        $allBookings = Booking::with(['user', 'campsite'])
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->successResponse($allBookings, "Data Dashboard Admin berhasil dimuat.");
    }

    /**
     * Proses Simpan Booking Baru
     */
   public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'camping_ground_id' => 'required|exists:camping_grounds,id',
            'check_in'          => 'required|date|after_or_equal:today',
            'check_out'         => 'required|date|after:check_in',
            'guest_count'       => 'required|integer|min:1',
            'note'              => 'nullable|string|max:255',
        ]);

        try {
            $booking = $this->bookingService->processBooking($request->all(), auth()->id());

            // 3. Redirect ke halaman sukses dengan ID booking
            return redirect()->route('booking.success', $booking->id)->with([
                'success' => 'Booking berhasil dibuat! Silakan selesaikan pembayaran.'
            ]);

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    
    public function index()
    {
        // Kita ambil semua data spot camping untuk dipajang di halaman depan booking
        $campsites = \App\Models\Campsite::all();
        
        // Return ke halaman view (Tampilan Card yang kita buat nanti)
        return view('booking.index', compact('campsites'));
    }

   public function show($slug)
    {
        $site = Campsite::where('slug', $slug)->firstOrFail();
        return view('booking.detail', compact('site'));
    }

    /**
     * Pembatalan Booking
     */
    public function cancel(Request $request, $id)
    {
        $booking = $this->bookingService->cancelMyBooking($id, $request->user()->id);
        
        if (!$booking) {
            return $this->errorResponse("Booking tidak ditemukan atau Anda tidak memiliki akses", 404);
        }

        return $this->successResponse($booking, "Booking berhasil dibatalkan");
    }

    /**
     * JSON History untuk Mobile/API
     */
    public function history(Request $request)
    {
        $bookings = \App\Models\Booking::with('campsite') // Wajib eager load 'campsite'
                    ->where('user_id', auth()->id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        // Mengarah ke folder booking, file history.blade.php
        return view('booking.history', compact('bookings'));
    }

    public function success($id, BookingService $bookingService) 
    {
        // Laravel otomatis naruh BookingService ke dalam variabel $bookingService
        // tanpa kamu perlu panggil app() atau pakai 'new' lagi.

        $booking = Booking::with('campsite')->findOrFail($id);

        if (strtolower($booking->status) == 'pending') {
            try {
                // Di sini kamu bisa panggil fungsi refresh token jika sudah buat di servicenya
                // $bookingService->refreshSnapToken($booking);
            } catch (\Exception $e) {
                // diamkan jika error
            }
        }

        return view('booking.success', compact('booking'));
    }

    public function ticket($id)
    {
        // Ambil data booking beserta campsite-nya
        $booking = Booking::with('campsite')->findOrFail($id);

        // Proteksi: Hanya pemilik booking yang bisa lihat tiketnya
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Akses tidak sah.');
        }

        // Pastikan hanya yang sudah bayar yang bisa lihat tiket
        if (strtolower($booking->status) !== 'success' && strtolower($booking->status) !== 'settlement') {
            return redirect()->route('bookings.history')->with('error', 'Silakan selesaikan pembayaran terlebih dahulu.');
        }

        return view('booking.ticket', compact('booking'));
    }
}