<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; 
use App\Http\Requests\Admin\SendBroadcastRequest;
use App\Services\BroadcastService;
use Exception;

class BroadcastController extends Controller
{
    public function __construct(
        protected BroadcastService $broadcastService
    ) {}

    /**
     * Menampilkan Halaman Form Broadcast WA (Admin)
     */
    public function index()
    {
        // Mengambil jumlah pelanggan (User) yang memiliki nomor HP valid
        $targetCount = $this->broadcastService->getTargetCount();
        
        return view('admin.broadcast.broadcast', compact('targetCount'));
    }

    /**
     * Memproses Pengiriman Pesan Massal via Fonnte
     */
    public function send(SendBroadcastRequest $request)
    {
        try {
            // Mendelegasikan pesan yang LULUS validasi ke Mesin Fonnte di Service Layer
            $totalSent = $this->broadcastService->sendMassMessage($request->message);

            return back()->with('success', "🎉 Broadcast berhasil meluncur! Pesan sedang diproses untuk dikirim ke {$totalSent} penjelajah.");

        } catch (Exception $e) {
            // Menangkap error jika API Fonnte sedang bermasalah atau token salah
            return back()->with('error', 'Gagal mengirim broadcast: ' . $e->getMessage())->withInput();
        }
    }
}