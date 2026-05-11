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
        // 1. Ambil data mentah dari Midtrans
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $orderId = $request->order_id; // Ini adalah invoice_number kita
        $statusCode = $request->status_code;
        $grossAmount = $request->gross_amount;
        $transactionStatus = $request->transaction_status;
        $type = $request->payment_type;
        $fraud = $request->fraud_status;

        // 2. Keamanan: Validasi Signature Key agar tidak bisa dimanipulasi orang luar
        $signature = hash("sha512", $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signature !== $request->signature_key) {
            Log::error("Peringatan: Ada percobaan akses ilegal ke Payment Callback! Invoice: " . $orderId);
            return response()->json(['message' => 'Invalid Signature'], 403);
        }

        // 3. Cari data booking berdasarkan invoice_number (bukan ID)
        $booking = Booking::where('invoice_number', $orderId)->first();

        if (!$booking) {
            return response()->json(['message' => 'Booking tidak ditemukan'], 404);
        }

        // 4. Logika Perubahan Status Berdasarkan Respon Midtrans
        if ($transactionStatus == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $booking->update(['status' => 'pending']);
                } else {
                    $booking->update(['status' => 'success']);
                }
            }
        } elseif ($transactionStatus == 'settlement') {
            // PEMBAYARAN BERHASIL (Gopay, ShopeePay, VA, Alfamart, dll)
            $booking->update(['status' => 'success']);
            
        } elseif ($transactionStatus == 'pending') {
            $booking->update(['status' => 'pending']);
            
        } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
            // PEMBAYARAN GAGAL ATAU KADALUARSA
            $booking->update(['status' => 'cancelled']);
        }

        return response()->json(['message' => 'Callback berhasil diproses']);
    }
}