<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminDashboardService;
use App\Services\BookingService;
use App\Models\Equipment; // <-- 1. IMPORT MODEL EQUIPMENT
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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
        $dateFilter = $request->input('date'); 

        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $currentDate = \Carbon\Carbon::createFromDate($year, $month, 1);
        
        // Gabungkan semua data dari Service
        $viewData = array_merge(
            $this->dashboardService->getKpiStats($dateFilter), 
            $this->dashboardService->getChartData($filter, $dateFilter),
            [
                'allBookings'       => $this->dashboardService->getPaginatedBookings($request->input('search'), $dateFilter),
                'topCampsites'      => $this->dashboardService->getTopCampsites($dateFilter),
                'upcomingArrivals'  => $this->dashboardService->getUpcomingArrivals($dateFilter),
                'recentActivities'  => $this->dashboardService->getRecentActivities(),
                'calendarOccupancy' => $this->dashboardService->getCalendarOccupancy($month, $year),
                'equipmentStats'    => $this->dashboardService->getEquipmentStats(), // <--- Service yang mengerjakan
                'filter'            => $filter,
                'month'             => $month,
                'year'              => $year,
                'prevMonth'         => $currentDate->copy()->subMonth(),
                'nextMonth'         => $currentDate->copy()->addMonth(),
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
            // Mendelegasikan logika verifikasi ke Service Layer yang sudah kita rapikan sebelumnya
            $booking = $this->bookingService->verifyCheckInTicket($invoice);

            return view('admin.verify-success', compact('booking'))
                ->with('success', 'Check-in Berhasil! Selamat datang di Skyline Grounds.');

        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Data tidak ditemukan! QR Code tiket tidak valid atau palsu.');
        } catch (\Exception $e) {
            // Menangani status tiket yang sudah pernah di-scan sebelumnya
            if (str_starts_with($e->getMessage(), 'ALREADY_SCANNED|')) {
                $msg = explode('|', $e->getMessage())[1];
                return redirect()->route('admin.dashboard')->with('info', $msg);
            }
            
            // Menangani gagal validasi lunas/kedaluwarsa
            return redirect()->route('admin.dashboard')->with('error', $e->getMessage());
        }
    }
}