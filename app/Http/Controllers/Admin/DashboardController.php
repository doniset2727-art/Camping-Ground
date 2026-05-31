<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminDashboardService;
use App\Services\BookingService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected AdminDashboardService $dashboardService,
        protected BookingService $bookingService
    ) {}

    /**
     * Menampilkan dashboard analitik interaktif
     */
    public function index(Request $request)
    {
        $filter = $request->input('period', 'month');

        // Mendelegasikan komputasi data ke Service Layer
        $viewData = array_merge(
            $this->dashboardService->getKpiStats(),
            $this->dashboardService->getChartData($filter),
            [
                'allBookings'      => $this->dashboardService->getPaginatedBookings($request->input('search')),
                'topCampsites'     => $this->dashboardService->getTopCampsites(),
                'upcomingArrivals' => $this->dashboardService->getUpcomingArrivals(),
                'filter'           => $filter,
            ]
        );

        return view('admin.dashboard', $viewData);
    }

    /**
     * Fungsi Verifikasi Gate Check-in via Scan QR Tiket Aplikasi
     */
    public function verify($invoice)
    {
        try {
            // Mendelegasikan logika verifikasi ke Service Layer
            $booking = $this->bookingService->verifyCheckInTicket($invoice);

            return view('admin.verify-success', compact('booking'))
                ->with('success', 'Check-in Berhasil! Selamat datang di Skyline Grounds.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Data tidak ditemukan! QR Code tidak valid.');
        } catch (\Exception $e) {
            // Menangani status sudah pernah di-scan
            if (str_starts_with($e->getMessage(), 'ALREADY_SCANNED|')) {
                $msg = explode('|', $e->getMessage())[1];
                return redirect()->route('admin.dashboard')->with('info', $msg);
            }
            
            // Menangani gagal validasi lunas/kedaluwarsa
            return redirect()->route('admin.dashboard')->with('error', $e->getMessage());
        }
    }
}