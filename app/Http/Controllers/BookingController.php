<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use App\Models\Booking;
use App\Models\CampingGround;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected BookingService $bookingService
    ) {}

    /**
     * Admin: Riwayat Pesanan dengan Statistik & Filter
     * CATATAN: Di masa depan, pindahkan ini ke Admin\BookingController
     */
    public function adminIndex(Request $request)
    {
        $stats = [
            // FIX: Menggunakan status Enum database yang valid (bukan settlement)
            'total_revenue' => Booking::whereIn('status', ['success', 'confirmed', 'checked_in'])->sum('total_price'),
            'total_orders'  => Booking::count(),
            'today_orders'  => Booking::whereDate('created_at', today())->count(),
        ];

        // Eager loading tetap 'campsite' karena itu nama relasi di model Booking.php
        $query = Booking::with(['user', 'campsite']); 

        if ($request->filled('search')) {
            $query->where('invoice_number', 'LIKE', '%' . $request->search . '%')
                  ->orWhereHas('user', fn($q) => $q->where('name', 'LIKE', '%' . $request->search . '%'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();

        return view('admin.bookings.order-records', compact('bookings', 'stats'));
    }

    /**
     * Proses Simpan Booking Baru
     */
    public function store(StoreBookingRequest $request)
    {
        try {
            $user = auth()->user();
            $user->update(['phone' => $request->full_phone]);

            $data = $request->validated();
            
            // FIX: Men-generate invoice_number di sini untuk diserahkan ke Service Layer
            $data['invoice_number'] = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            // FIX: DB::transaction ganda dihapus (Service Layer sudah mengurusnya)
            $booking = $this->bookingService->processBooking(
                $data, 
                $user->id
            );

            // Trigger notifikasi jika metode ada di Service
            if (method_exists($this->bookingService, 'sendInitialNotification')) {
                $this->bookingService->sendInitialNotification($user, $booking);
            }

            return redirect()->route('booking.success', $booking->id)
                             ->with('success', 'Booking berhasil dibuat!');

        } catch (\Exception $e) {
            Log::error("Booking Error: " . $e->getMessage());
            // Mengembalikan pesan error spesifik dari service jika ada (seperti "Slot Penuh")
            return back()->with('error', $e->getMessage() ?: 'Terjadi kesalahan sistem, silakan coba lagi.');
        }
    }

    /**
     * Webhook Midtrans
     */
    public function callback(Request $request)
    {
        // Validasi signature menggunakan config
        $signature = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . config('services.midtrans.server_key'));

        if ($signature !== $request->signature_key) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // FIX KRITIS: Memecah string order_id Midtrans untuk mendapatkan invoice_number asli (membuang timestamp)
        $invoiceParts = explode('-', $request->order_id);
        array_pop($invoiceParts); // Membuang elemen terakhir (timestamp)
        $realInvoice = implode('-', $invoiceParts); // Hasil: INV-20260530-ABCD

        $booking = Booking::where('invoice_number', $realInvoice)->firstOrFail();
        
        if (method_exists($this->bookingService, 'handleMidtransCallback')) {
            $this->bookingService->handleMidtransCallback($booking, $request->transaction_status);
        }

        return response()->json(['message' => 'Success']);
    }

    /**
     * Public Methods
     */
    public function index() 
    { 
        // FIX: Hanya menampilkan camping ground yang statusnya sedang aktif
        return view('booking.index', ['campsites' => CampingGround::where('is_active', true)->get()]); 
    }

    public function show($slug) 
    { 
        return view('booking.detail', ['site' => CampingGround::where('slug', $slug)->firstOrFail()]); 
    }

    public function cancel($id) 
    { 
        $this->bookingService->cancelMyBooking($id, auth()->id()); 
        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.'); 
    }

    public function history() 
    { 
        // FIX: Gunakan eager loading (with('campsite')) untuk hindari N+1 problem
        return view('booking.history', [
            'bookings' => Booking::with('campsite')->where('user_id', auth()->id())->latest()->get()
        ]); 
    }

    public function success($id) 
    { 
        return view('booking.success', ['booking' => Booking::with('campsite')->findOrFail($id)]); 
    }

    public function ticket($id) 
    { 
        return view('booking.ticket', ['booking' => Booking::with('campsite')->findOrFail($id)]); 
    }
}