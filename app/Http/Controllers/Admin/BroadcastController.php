<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // Wajib di-import karena beda namespace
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
        $targetCount = $this->broadcastService->getTargetCount();
        
        return view('admin.broadcast.broadcast', compact('targetCount'));
    }

    /**
     * Memproses Pengiriman Pesan Massal
     */
    public function send(SendBroadcastRequest $request)
    {
        try {
            // Mendelegasikan data yang LULUS validasi ke Service Layer
            $totalSent = $this->broadcastService->sendMassMessage($request->message);

            return back()->with('success', "🎉 Broadcast berhasil! Pesan sedang dikirim ke {$totalSent} pelanggan.");

        } catch (Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}