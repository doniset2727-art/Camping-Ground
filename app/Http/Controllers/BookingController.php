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
        // Gunakan relasi 'campsite' sesuai penamaan di model
        $allBookings = Booking::with(['user', 'campsite'])->latest()->get();
        return $this->successResponse($allBookings, "Data semua pesanan berhasil dimuat.");
    }

    /**
     * Data untuk Dashboard Admin
     */
    public function adminDashboard()
    {
        $allBookings = Booking::with(['user', 'campsite'])
            ->orderBy('created_at', 'desc')
            ->take(10) // Biasanya dashboard cuma ambil data terbaru saja
            ->get();

        return $this->successResponse($allBookings, "Data Dashboard Admin berhasil dimuat.");
    }

    /**
     * Proses Simpan Booking Baru
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (Pastikan input sesuai aturan)
        $request->validate([
            'camping_ground_id' => 'required|exists:camping_grounds,id', 
            'check_in'          => 'required|date|after_or_equal:today',
            'check_out'         => 'required|date|after:check_in',
            'guest_count'       => 'required|integer|min:1',
            'note'              => 'nullable|string|max:255',
        ]);

        try {
            // 2. Cek Kapasitas Area
            $campsite = Campsite::findOrFail($request->camping_ground_id);
            
            if ($request->guest_count > $campsite->capacity) {
                return back()->with('error', "Kapasitas area {$campsite->name} maksimal {$campsite->capacity} orang.");
            }

            // 3. GENERATE INVOICE NUMBER (Kunci agar tidak duplikat)
            // Format: INV + TahunBulanTgl + JamMenitDetik + ID User
            // Contoh: INV-20260514031051-1
            $invoiceNumber = 'INV-' . now()->format('YmdHis') . auth()->id();

            // 4. Gabungkan Invoice ke dalam data request
            $data = $request->all();
            $data['invoice_number'] = $invoiceNumber;

            // 5. Panggil Service untuk simpan ke DB & panggil API Midtrans
            $booking = $this->bookingService->processBooking($data, auth()->id());

            // Redirect ke halaman sukses
            return redirect()->route('booking.success', $booking->id)->with([
                'success' => 'Booking berhasil dibuat! Silakan selesaikan pembayaran.'
            ]);

        } catch (\Exception $e) {
            // Jika ada error (termasuk error dari Midtrans), tangkap di sini
            return back()->with('error', 'Gagal membuat booking: ' . $e->getMessage());
        }
    }

    /**
     * Katalog Area Camping
     */
    public function index()
    {
        // Ambil semua spot camping untuk dipajang
        $campsites = Campsite::all();
        return view('booking.index', compact('campsites'));
    }

    /**
     * Detail Booking Per Area
     */
    public function show($slug)
    {
        $site = Campsite::where('slug', $slug)->firstOrFail();
        
        // Kirim info tambahan jika Explore Slots untuk ditampilkan di Blade
        $isExploreSlot = ($site->category == 'Explore Slots');
        
        return view('booking.detail', compact('site', 'isExploreSlot'));
    }

    /**
     * Pembatalan Booking
     */
    public function cancel(Request $request, $id)
    {
        $booking = $this->bookingService->cancelMyBooking($id, auth()->id());
        
        if (!$booking) {
            return $this->errorResponse("Booking tidak ditemukan atau Anda tidak memiliki akses", 404);
        }

        return redirect()->back()->with('success', 'Pesanan Anda telah dibatalkan.');
    }

    /**
     * Riwayat Booking Member
     */
    public function history()
    {
        $bookings = Booking::with('campsite')
                    ->where('user_id', auth()->id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('booking.history', compact('bookings'));
    }

    /**
     * Halaman Setelah Sukses Booking (Instruksi Pembayaran)
     */
    public function success($id, BookingService $bookingService) 
    {
        $booking = Booking::with('campsite')->findOrFail($id);

        // Jika status masih pending, bisa dipicu pengecekan status ke Midtrans di sini
        if (strtolower($booking->status) == 'pending') {
            // Optional: refresh token atau cek status ke provider payment
        }

        return view('booking.success', compact('booking'));
    }

    /**
     * E-Ticket Area
     */
    public function ticket($id)
    {
        $booking = Booking::with('campsite')->findOrFail($id);

        // Proteksi: Hanya pemilik booking yang bisa lihat tiket
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Akses tidak sah.');
        }

        // Pastikan hanya yang sudah bayar (success/settlement)
        $allowedStatus = ['success', 'settlement'];
        if (!in_array(strtolower($booking->status), $allowedStatus)) {
            return redirect()->route('bookings.history')->with('error', 'Tiket hanya tersedia untuk pesanan yang sudah lunas.');
        }

        return view('booking.ticket', compact('booking'));
    }

    public function callback(Request $request)
    {
        try {
            // 1. Ambil data mentah (Gunakan null coalescing ?? agar tidak error jika data kosong)
            $serverKey   = env('MIDTRANS_SERVER_KEY');
            $orderId     = $request->order_id ?? '';
            $statusCode  = $request->status_code ?? '';
            $grossAmount = $request->gross_amount ?? '';
            $status      = $request->transaction_status ?? '';

            // 2. Validasi Signature (Sesuai diskusi kita: variabel harus sinkron!)
            $signature = hash("sha512", $orderId . $statusCode . $grossAmount . $serverKey);

            if ($signature !== $request->signature_key) {
                return response()->json(['message' => 'Invalid signature'], 403);
            }

            // 3. Pecah Order ID dengan aman
            // Tadi kita pake format INV-xxx-rand, kita ambil 2 bagian awal
            $parts = explode('-', $orderId);
            if (count($parts) < 2) {
                return response()->json(['message' => 'Invalid Order ID format'], 400);
            }
            $invoiceNumber = $parts[0] . '-' . $parts[1];

            // 4. Cari data di database
            $booking = \App\Models\Booking::where('invoice_number', $invoiceNumber)->first();

            if (!$booking) {
                return response()->json(['message' => 'Booking not found'], 404);
            }

            // 5. Update Status
            if ($status == 'settlement' || $status == 'capture') {
                $booking->update(['status' => 'settlement']);
            } elseif ($status == 'pending') {
                $booking->update(['status' => 'pending']);
            } elseif (in_array($status, ['deny', 'expire', 'cancel'])) {
                $booking->update(['status' => 'cancelled']);
            }

            return response()->json(['message' => 'Success']);

        } catch (\Exception $e) {
            // Ini biar kamu bisa liat error aslinya di terminal ngrok/log
            return response()->json([
                'status' => 'Error',
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ], 500);
        }
    }
}