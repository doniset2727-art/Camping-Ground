<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use App\Repositories\BookingRepository;
use App\Repositories\CampingRepository;
use App\Models\Booking;
use App\Models\Equipment;
use App\Traits\ApiResponse;
use App\Jobs\SendWaBroadcastJob;
use App\Jobs\SendWaReviewReminderJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;
use Carbon\Carbon;

class BookingController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected BookingService $bookingService,
        protected BookingRepository $bookingRepo,
        protected CampingRepository $campingRepo
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Admin Area
    |--------------------------------------------------------------------------
    */
    public function adminIndex(Request $request)
    {
        $stats = [
            'total_revenue' => Booking::whereIn('status', [
                Booking::STATUS_SUCCESS, 
                Booking::STATUS_SETTLEMENT, 
                'checked_in'
            ])->sum('total_price'),
            'total_orders'  => Booking::count(),
            'today_orders'  => Booking::whereDate('created_at', today())->count(),
        ];

        $query = $this->bookingRepo->getModel()->with(['user', 'campingGround']); 

        if ($request->filled('search')) {
            $query->where('invoice_number', 'LIKE', '%' . $request->search . '%')
                  ->orWhereHas('user', function($q) use ($request) {
                      $q->where('first_name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $request->search . '%');
                  });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();

        return view('admin.bookings.order-records', compact('bookings', 'stats'));
    }

    public function printReceipt($id)
    {
        $booking = $this->bookingRepo->getModel()
                        ->with(['user', 'campingGround'])
                        ->findOrFail($id);
        
        $allowedStatus = [Booking::STATUS_SUCCESS, Booking::STATUS_SETTLEMENT, 'checked_in'];
        if (!in_array(strtolower($booking->status), $allowedStatus)) {
            return back()->with('error', 'Struk gagal dicetak. Status pesanan belum lunas atau dibatalkan.');
        }

        return view('admin.bookings.receipt', compact('booking'));
    }

    /*
    |--------------------------------------------------------------------------
    | Pemrosesan Booking & Midtrans
    |--------------------------------------------------------------------------
    */
    public function store(StoreBookingRequest $request)
    {
        try {
            $user = auth()->user();
            
            if ($request->filled('full_phone')) {
                $user->update(['phone' => $request->full_phone]);
            }

            $data = $request->validated();

            // Bersihkan dan amankan invoice number di sisi backend
            unset($data['invoice_number']);
            $data['invoice_number'] = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            $data['user_id'] = $user->id;

            // Proses lewat Service (Sudah menangani logika Open Space dan Stok secara aman)
            $booking = $this->bookingService->processBooking($data, $user->id);

            if (method_exists($this->bookingService, 'sendInitialNotification')) {
                $this->bookingService->sendInitialNotification($user, $booking);
            }

            return redirect()->route('bookings.success', $booking->id)
                             ->with('success', 'Petualanganmu siap! Pesanan area dan sewa alat berhasil dibuat.');

        } catch (\Exception $e) {
            Log::error("Booking Error: " . $e->getMessage());
            return back()->with('error', $e->getMessage() ?: 'Terjadi kesalahan sistem, silakan coba lagi.')
                         ->withInput(); 
        }
    }

    public function callback(Request $request)
    {
        Log::info('Midtrans Callback Data:', $request->all());

        $serverKey = env('MIDTRANS_SERVER_KEY');
        $signature = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($signature !== $request->signature_key) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $invoiceParts = explode('-', $request->order_id);
        array_pop($invoiceParts); 
        $realInvoice = implode('-', $invoiceParts); 

        try {
            $booking = $this->bookingRepo->findByInvoice($realInvoice);

            if (!$booking) {
                Log::error("Webhook Error: Booking dengan invoice $realInvoice tidak ditemukan.");
                return response()->json(['message' => 'Booking not found'], 404);
            }

            $paymentMethod = $request->payment_type ?? 'MANUAL';
            if ($request->payment_type === 'bank_transfer' && !empty($request->va_numbers)) {
                $paymentMethod = $request->va_numbers[0]['bank'] ?? 'TRANSFER';
            } elseif ($request->payment_type === 'cstore') {
                $paymentMethod = $request->store ?? 'CSTORE';
            } elseif ($request->payment_type === 'echannel') {
                $paymentMethod = 'MANDIRI';
            }

            $booking->update([
                'payment_type'   => $request->payment_type ?? 'manual',
                'payment_method' => strtoupper($paymentMethod),
            ]);
            
            $transactionStatus = strtolower($request->transaction_status);
            
            if (method_exists($this->bookingService, 'handleMidtransCallback')) {
                $this->bookingService->handleMidtransCallback($booking, $transactionStatus);
            } else {
                Log::info("Status booking {$booking->invoice_number} diubah menjadi {$transactionStatus} oleh Webhook.");
                $this->bookingRepo->updateStatus($booking, $transactionStatus);
            }

            // ==========================================================
            // LOGIKA RESTOCK OTOMATIS: Pengembalian Alat Saat Batal
            // ==========================================================
            if (in_array($transactionStatus, ['cancel', 'deny', 'failure'])) {
                // Ini benar-benar dibatalkan user/gagal sistem
                $this->processRestockAndStatus($booking, Booking::STATUS_CANCELLED);
            } elseif ($transactionStatus === 'expire') {
                // Ini benar-benar kedaluwarsa 1 jam
                $this->processRestockAndStatus($booking, Booking::STATUS_EXPIRED);
            }

            // ==========================================================
            // NOTIFIKASI WA OTOMATIS (FONNTE)
            // ==========================================================
            if (in_array($transactionStatus, ['settlement', 'capture', 'success'])) {
    // 1. Pastikan relasi peralatan dimuat
    $booking->load('equipments');
    
    $userPhone = $booking->user->phone;
    
    if (!empty($userPhone)) {
        $cleanPhone = preg_replace('/[^0-9]/', '', $userPhone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        // 2. Membangun string rincian peralatan (hanya muncul jika ada alat disewa)
        $equipmentDetails = "";
        if ($booking->equipments->isNotEmpty()) {
            $equipmentDetails = "\n\n*Perlengkapan Sewa:*\n";
            foreach ($booking->equipments as $item) {
                // pivot->subtotal adalah total harga alat (sudah dikali durasi malam)
                $equipmentDetails .= "- {$item->name} x {$item->pivot->quantity} (Rp " . number_format($item->pivot->subtotal, 0, ',', '.') . ")\n";
            }
        }

        $waMessage = "🏕️ *PEMBAYARAN BERHASIL!*\n\n"
                    . "Halo *{$booking->user->first_name}*,\n"
                    . "Pembayaran sebesar *Rp " . number_format($booking->total_price, 0, ',', '.') . "* untuk pesanan Skyline Grounds (*{$booking->invoice_number}*) telah kami terima."
                    . $equipmentDetails // Rincian alat akan muncul di sini
                    . "\n\nAkses E-Ticket kamu melalui link berikut:\n"
                    . route('bookings.ticket', $booking->id) . "\n\n"
                    . "💚 *Pesan Kecil dari Alam:*\n"
                    . "Setelah kamu selesai menikmati syahdu dan asrinya malam di Skyline Grounds nanti, jangan lupa bagikan cerita petualanganmu dalam bentuk ulasan ya! Setiap jejak ceritamu sangat berarti untuk membantu penjelajah lain menemukan kedamaian di sini. 🌲✨\n\n"
                    . "Terima kasih dan sampai jumpa di lokasi, Penjelajah!";

                SendWaBroadcastJob::dispatch($cleanPhone, $waMessage, 1);
                Log::info("WA Notifikasi dijadwalkan untuk {$cleanPhone}.");

                SendWaReviewReminderJob::dispatch($booking)->delay(now()->addHours(6));
                Log::info("Review Reminder otomatis (delay 6 jam) dijadwalkan untuk invoice {$booking->invoice_number}.");
            }
        }

            return response()->json(['message' => 'Callback Processed Successfully']);

        } catch (\Exception $e) {
            Log::error("Webhook Error: " . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Public Methods (Tampilan Member/User)
    |--------------------------------------------------------------------------
    */
    public function show($slug) 
    { 
        $site = $this->campingRepo->findBySlug($slug);
        
        if (!$site) {
            abort(404, 'Lokasi tidak ditemukan.');
        }

        // Filter Eksklusif Open Space sudah terpasang
        $equipments = ($site->category === 'Open Space') 
            ? Equipment::where('is_active', true)->where('stock', '>', 0)->get() 
            : collect(); 

        return view('booking.detail', compact('site', 'equipments'));
    }

    public function index(Request $request) 
    { 
        $search = $request->input('search');

        $bookings = Booking::with(['campingGround'])
            ->where('user_id', auth()->id()) 
            ->when($search, function($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('invoice_number', 'LIKE', "%{$search}%")
                      ->orWhereHas('campingGround', function($sub) use ($search) {
                          $sub->where('name', 'LIKE', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $bookings->getCollection()->transform(function ($booking) {
            $booking->has_reviewed = \App\Models\Review::where('booking_id', $booking->id)->exists();
            return $booking;
        });

        return view('booking.history', compact('bookings', 'search', 'request')); 
    }

    /**
     * Menggabungkan fungsi history() ke index() agar lebih aman dari overload data
     * dan mencegah penumpukan fungsi yang sama.
     */
    public function history(Request $request)
    {
        return $this->index($request);
    }

   public function cancel(Request $request, $id)
    {
        $canceledBooking = $this->bookingService->cancelMyBooking($id, auth()->id());

        // 2. Cek apakah Service berhasil (mengembalikan data Booking)
        if ($canceledBooking) {
            return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan dan stok alat telah dikembalikan.');
        }

        return redirect()->back()->withErrors([
            'review_error' => 'Pesanan gagal dibatalkan. Status pesanan mungkin sudah berubah atau sistem sedang sibuk.'
        ]);
    }
    public function success($id) 
    { 
        return view('booking.success', [
            'booking' => $this->bookingRepo->findByIdAndUser($id, auth()->id())
        ]); 
    }

    public function ticket($id) 
    { 
        $booking = $this->bookingRepo->findByIdAndUser($id, auth()->id());

        if (!$booking) {
            return redirect()->back()->with('error', 'Tiket tidak ditemukan.');
        }

        return view('booking.ticket', compact('booking')); 
    }

    public function invoice($id)
    {
        $booking = $this->bookingRepo->findByIdAndUser($id, auth()->id());
        
        if (!$booking) {
            return redirect()->back()->with('error', 'Invoice tidak ditemukan.');
        }

        return view('booking.invoice', compact('booking'));
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'camping_ground_id' => 'required|exists:camping_grounds,id',
            'check_in'          => 'required|date',
            'check_out'         => 'required|date|after:check_in',
        ]);

        $campsite = \App\Models\CampingGround::find($request->camping_ground_id);

        if ($campsite->category === 'Open Space') {
            $bookedSlots = Booking::where('camping_ground_id', $campsite->id)
                ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_SUCCESS, Booking::STATUS_SETTLEMENT, 'checked_in'])
                ->where(function ($query) use ($request) {
                    $query->where('check_in', '<', $request->check_out)
                          ->where('check_out', '>', $request->check_in);
                })
                ->sum('slot_count');
            
            $sisaLahan = max(0, $campsite->capacity - $bookedSlots);

            return response()->json([
                'available'  => $sisaLahan > 0,
                'sisa_kuota' => $sisaLahan,
                'message'    => $sisaLahan > 0 ? "Tersisa $sisaLahan Lahan/Kavling" : "Lahan Penuh Dipesan"
            ]);
        } else {
            $isBooked = Booking::where('camping_ground_id', $campsite->id)
                ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_SUCCESS, Booking::STATUS_SETTLEMENT, 'checked_in'])
                ->where(function ($query) use ($request) {
                    $query->where('check_in', '<', $request->check_out)
                          ->where('check_out', '>', $request->check_in);
                })
                ->exists();

            return response()->json([
                'available'  => !$isBooked,
                'sisa_kuota' => !$isBooked ? 1 : 0,
                'message'    => !$isBooked ? "Kavling Tersedia" : "Kavling Sudah Dipesan"
            ]);
        }
    }

    // FITUR POS SCANNER (ADMIN CHECK-IN)
    /**
     * Menampilkan antarmuka kamera scanner
     */
    public function posScanPage()
    {
        return view('admin.pos-scan.scan');
    }

    /**
     * Menerima tembakan AJAX dari kamera scanner dan memvalidasi karcis
     */
    public function verifyQrScan(Request $request)
    {
        $request->validate(['invoice_number' => 'required|string']);
        $invoice = $request->invoice_number;

        $booking = Booking::with(['user', 'campingGround', 'equipments'])
                        ->where('invoice_number', $invoice)
                        ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Karcis Tidak Ditemukan!'], 404);
        }

        // Gunakan Konstanta Model
        if ($booking->status === Booking::STATUS_PENDING) {
            return response()->json(['success' => false, 'message' => 'Karcis belum dibayar lunas!'], 400);
        }

        if ($booking->status === Booking::STATUS_CHECKED_IN) {
            return response()->json(['success' => false, 'message' => 'Karcis sudah di-scan sebelumnya!'], 400);
        }

        if (in_array($booking->status, [Booking::STATUS_CANCELLED, Booking::STATUS_EXPIRED])) {
            return response()->json(['success' => false, 'message' => 'Karcis sudah tidak aktif.'], 400);
        }

        // Validasi Tanggal Check-in (Mencegah scan di hari yang salah)
        if (!$booking->check_in->isToday()) {
            return response()->json([
                'success' => false, 
                'message' => "Gagal! Jadwal check-in tamu ini adalah " . $booking->check_in->format('d M Y')
            ], 400);
        }

        // Update Status Menggunakan Konstanta
        $booking->update([
            'status' => Booking::STATUS_CHECKED_IN,
            'check_in_at' => now()
        ]);

        // Format data untuk respons
        $rentedEquipments = $booking->equipments->map(fn($item) => "{$item->name} ({$item->pivot->quantity} Pcs)")->toArray();

        return response()->json([
            'success' => true,
            'message' => 'BERHASIL CHECK-IN',
            'data' => [
                'guest_name'    => $booking->user->first_name ?? $booking->user->name,
                'camp_area'     => $booking->campingGround->name ?? 'Open Space',
                'camp_category' => $booking->campingGround->category ?? 'Regular camp', 
                'guests'        => $booking->guest_count,
                'equipments'    => $rentedEquipments 
            ]
        ]);
    }

    public function getTodayHistory()
    {
        // Menggunakan check_in_at (data yang tepat untuk analisis)
        $history = Booking::with(['user', 'campingGround', 'equipments'])
                        ->where('status', Booking::STATUS_CHECKED_IN)
                        ->whereDate('check_in_at', now()) 
                        ->orderBy('check_in_at', 'desc')
                        ->get();

        return response()->json($history);
    }

    private function processRestockAndStatus($booking, $status) {
        DB::transaction(function () use ($booking, $status) {
            if ($booking->equipments->isNotEmpty()) {
                foreach ($booking->equipments as $equipment) {
                    $lockedEquipment = Equipment::lockForUpdate()->find($equipment->id);
                    if ($lockedEquipment) {
                        $lockedEquipment->increment('stock', $equipment->pivot->quantity);
                    }
                }
            }
            $booking->update(['status' => $status]);
        });
    }


}