<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentCallbackController extends Controller
{
    /**
     * Handle Notification dari Midtrans
     */
    public function handle(Request $request)
    {
        // 1. Ambil data mentah dari Midtrans (Gunakan JSON decode agar lebih stabil)
        $payload = $request->getContent();
        $notification = json_decode($payload);

        $serverKey = env('MIDTRANS_SERVER_KEY');
        $orderId = $notification->order_id; 
        $statusCode = $notification->status_code;
        $grossAmount = $notification->gross_amount;
        $transactionStatus = $notification->transaction_status;
        $type = $notification->payment_type;
        $fraud = $notification->fraud_status;

        // 2. Keamanan: Validasi Signature Key
        $signature = hash("sha512", $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signature !== $notification->signature_key) {
            Log::error("Peringatan: Signature Invalid! Ada percobaan akses ilegal. Order ID: " . $orderId);
            return response()->json(['message' => 'Invalid Signature'], 403);
        }

        // 3. LOGIKA FIX: Ambil Invoice Number asli (Potong angka random di belakang)
        // Dari "INV-20260514-001-88" menjadi "INV-20260514-001"
        $parts = explode('-', $orderId);
        if (count($parts) > 3) {
            array_pop($parts); // Buang angka random terakhir
            $invoiceNumber = implode('-', $parts);
        } else {
            $invoiceNumber = $orderId;
        }

        // 4. Cari data booking berdasarkan invoice_number hasil potongan
        $booking = Booking::where('invoice_number', $invoiceNumber)->first();

        if (!$booking) {
            Log::error("Booking tidak ditemukan untuk Invoice: " . $invoiceNumber);
            return response()->json(['message' => 'Booking tidak ditemukan'], 404);
        }

        // 5. Logika Perubahan Status
        if ($transactionStatus == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $booking->update(['status' => 'pending']);
                } else {
                    $booking->update(['status' => 'success']);
                }
            }
        } elseif ($transactionStatus == 'settlement') {
            // PEMBAYARAN BERHASIL (Ini yang paling sering dipakai)
            $booking->update(['status' => 'success']);
            
        } elseif ($transactionStatus == 'pending') {
            $booking->update(['status' => 'pending']);
            
        } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
            $booking->update(['status' => 'cancelled']);
        }

        return response()->json(['message' => 'Callback Skyline Grounds berhasil diproses']);
    }
}