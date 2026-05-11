<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Cuan & Tamu
        $totalRevenue = Booking::where('status', 'success')->sum('total_price');
        $totalBookings = Booking::count();
        $pendingCount = Booking::where('status', 'pending')->count();
        $successCount = Booking::where('status', 'success')->count();

        // Ambil data terbaru untuk tabel
        $recentBookings = Booking::with(['user', 'campsite'])
                            ->orderBy('created_at', 'desc')
                            ->take(10)
                            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 'totalBookings', 'pendingCount', 'successCount', 'recentBookings'
        ));
    }

    // Fungsi Verifikasi Scan QR
    public function verify($invoice)
    {
        $booking = Booking::with(['user', 'campsite'])->where('invoice_number', $invoice)->firstOrFail();
        return view('admin.verify', compact('booking'));
    }
}