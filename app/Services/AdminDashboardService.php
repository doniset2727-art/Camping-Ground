<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Review;
use App\Models\Equipment;
use Illuminate\Support\Facades\DB;

class AdminDashboardService
{
    // Konstanta Status Lunas yang tersinkronisasi
    protected array $paidStatuses = [
        Booking::STATUS_SUCCESS, 
        Booking::STATUS_SETTLEMENT, 
        'checked_in'
    ];

    public function getKpiStats(?string $dateFilter): array
    {
        // Gunakan Base Query agar lebih rapi dan DRY (Don't Repeat Yourself)
        $query = Booking::query();

        // Jika ada filter tanggal, maka data dihitung berdasarkan check_in hari itu
        if ($dateFilter) {
            $query->whereDate('check_in', $dateFilter);
        }

        return [
            'totalRevenue'   => (clone $query)->whereIn('status', $this->paidStatuses)->sum('total_price'),
            'totalBookings'  => (clone $query)->count(),
            'pendingCount'   => (clone $query)->pending()->count(),
            'checkedInCount' => (clone $query)->checkedIn()->count(),
            'successCount'   => (clone $query)->whereIn('status', $this->paidStatuses)->count(),
            'totalReviews'   => Review::count(), 
        ];
    }

    public function getPaginatedBookings(?string $search, ?string $dateFilter)
    {
        return Booking::with(['user', 'campingGround', 'equipments']) // Eager load untuk mengurangi query N+1
            // 1. Filter Pencarian: Mengelompokkan pencarian agar tidak bentrok dengan filter lain
            ->when($search, function($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('invoice_number', 'LIKE', "%{$search}%")
                      ->orWhereHas('user', function($sub) use ($search) {
                          $sub->where('first_name', 'LIKE', "%{$search}%")
                              ->orWhere('last_name', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('campingGround', fn($sub) => $sub->where('name', 'LIKE', "%{$search}%"));
                });
            })
            // 2. Filter Kalender: Memastikan hanya menampilkan data pada tanggal yang diklik
            ->when($dateFilter, function($query, $dateFilter) {
                $query->whereDate('check_in', $dateFilter);
            })
            ->latest()
            ->paginate(6)
            ->withQueryString(); 
    }

    public function getTopCampsites(?string $dateFilter)
    {
        return Booking::select(
                DB::raw('COALESCE(camping_grounds.name, "General Area") as name'), 
                DB::raw('COUNT(bookings.id) as total_sales')
            )
            ->leftJoin('camping_grounds', 'bookings.camping_ground_id', '=', 'camping_grounds.id')
            ->whereIn('bookings.status', $this->paidStatuses)
            ->when($dateFilter, function($query, $dateFilter) {
                $query->whereDate('check_in', $dateFilter);
            })
            ->groupBy('camping_grounds.id', 'camping_grounds.name')
            ->orderByDesc('total_sales')
            ->take(4)
            ->get();
    }

    public function getUpcomingArrivals(?string $dateFilter)
    {
        return Booking::with(['user', 'campingGround', 'equipments']) 
            ->whereIn('status', $this->paidStatuses)
            ->when($dateFilter, function ($query, $dateFilter) {
                $query->whereDate('check_in', $dateFilter);
            }, function ($query) {
                $query->where('check_in', '>=', now()->format('Y-m-d'));
            })
            ->orderBy('check_in', 'asc')
            ->take(4)
            ->get();
    }

    public function getChartData(string $filter, ?string $dateFilter): array
    {
        // 1. Tentukan Titik Referensi (Jika ada filter tanggal, gunakan tanggal itu. Jika tidak, gunakan hari ini)
        $referenceDate = $dateFilter ? \Carbon\Carbon::parse($dateFilter) : now();

        // Base Query: Fokus pada pesanan LUNAS
        $query = Booking::whereIn('status', $this->paidStatuses);

        // 2. Logic Trend Chart dengan Range yang dinamis
        $rawData = match ($filter) {
            'day' => (clone $query)->select(
                    DB::raw('DATE_FORMAT(created_at, "%d %b") as label'),
                    DB::raw('SUM(total_price) as revenue'),
                    DB::raw('COUNT(id) as visitors'),
                    DB::raw('DATE(created_at) as sort_date')
                )
                // Tren 6 hari ke belakang dari tanggal referensi
                ->where('created_at', '>=', $referenceDate->copy()->subDays(6)->startOfDay())
                ->where('created_at', '<=', $referenceDate->copy()->endOfDay())
                ->groupBy('label', 'sort_date')
                ->orderBy('sort_date', 'asc')->get(),

            'week' => (clone $query)->select(
                    DB::raw('CONCAT("Mg ", WEEK(created_at) - WEEK(DATE_SUB(created_at, INTERVAL DAYOFMONTH(created_at)-1 DAY)) + 1, " ", DATE_FORMAT(created_at, "%b")) as label'),
                    DB::raw('SUM(total_price) as revenue'),
                    DB::raw('COUNT(id) as visitors'),
                    DB::raw('YEARWEEK(created_at, 1) as sort_date')
                )
                // Tren 4 minggu ke belakang dari tanggal referensi
                ->where('created_at', '>=', $referenceDate->copy()->subWeeks(4)->startOfWeek())
                ->groupBy('label', 'sort_date')
                ->orderBy('sort_date', 'asc')->get(),

            'year' => (clone $query)->select(
                    DB::raw('YEAR(created_at) as label'),
                    DB::raw('SUM(total_price) as revenue'),
                    DB::raw('COUNT(id) as visitors'),
                    DB::raw('YEAR(created_at) as sort_date')
                )
                ->groupBy('label', 'sort_date')
                ->orderBy('sort_date', 'asc')->get(),

            default => (clone $query)->select( // Month Default
                    DB::raw('DATE_FORMAT(created_at, "%b %Y") as label'),
                    DB::raw('SUM(total_price) as revenue'),
                    DB::raw('COUNT(id) as visitors'),
                    DB::raw('DATE_FORMAT(created_at, "%Y-%m") as sort_date')
                )
                // Tren 5 bulan ke belakang dari tanggal referensi
                ->where('created_at', '>=', $referenceDate->copy()->subMonths(5)->startOfMonth())
                ->groupBy('label', 'sort_date')
                ->orderBy('sort_date', 'asc')->get(),
        };

        // ... (sisa kodingan mapping chartLabels, revenue, visitors tetap sama)
        $chartLabels = []; $chartRevenue = []; $chartVisitors = [];
        foreach ($rawData as $data) {
            $chartLabels[]   = $data->label;
            $chartRevenue[]  = (int) ($data->revenue ?? 0);
            $chartVisitors[] = (int) ($data->visitors ?? 0);
        }

        return compact('chartLabels', 'chartRevenue', 'chartVisitors');
    }

    public function getCalendarOccupancy(?string $month, ?string $year): array
    {
        return Booking::whereIn('status', $this->paidStatuses)
            ->whereMonth('check_in', $month)
            ->whereYear('check_in', $year)
            ->pluck('check_in')
            ->map(fn($date) => date('d', strtotime($date)))
            ->unique()   
            ->values()   
            ->toArray();
    }

    public function getRecentActivities()
    {
        $recentBookings = Booking::with('user', 'campingGround', 'equipments')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($booking) {
                $status = strtolower($booking->status);
                
                // --- UPDATE: Logika Expired 1 Jam ---
                if ($status === 'pending' && now()->greaterThan($booking->created_at->addHours(1))) {
                    $status = 'expired';
                }
                
                $meta = [
                    'icon' => 'fa-check-circle',
                    'color' => 'emerald',
                    'title' => 'Pembayaran Berhasil',
                    'description' => "Pesanan #{$booking->invoice_number} lunas oleh " . ($booking->user->first_name ?? 'Tamu'),
                    'time_display' => $booking->updated_at->diffForHumans()
                ];

                if ($status === 'pending') {
                    $meta['title'] = 'Pesanan Baru Masuk';
                    $meta['description'] = ($booking->user->first_name ?? 'Tamu') . " mem-booking " . ($booking->campingGround->name ?? 'Area');
                    $meta['color'] = 'amber';
                    $meta['icon'] = 'fa-clock';
                } elseif (in_array($status, ['expired', 'expire', 'cancelled', 'cancel', 'deny'])) {
                    $meta['title'] = ($status === 'cancelled') ? 'Pesanan Dibatalkan' : 'Reservasi Kedaluwarsa';
                    $meta['description'] = ($status === 'cancelled') 
                        ? "Pesanan #{$booking->invoice_number} dibatalkan oleh user." 
                        : "Batas waktu pembayaran #{$booking->invoice_number} telah habis.";
                    $meta['color'] = 'rose';
                    $meta['icon'] = 'fa-times-circle';
                    
                    // --- UPDATE: Waktu kadaluwarsa 1 jam ---
                    if ($status === 'expired') {
                        $meta['time_display'] = $booking->created_at->addHours(1)->diffForHumans();
                    }
                } elseif ($status === 'checked_in') {
                    $meta['title'] = 'Tamu Check-In';
                    $meta['description'] = ($booking->user->first_name ?? 'Tamu') . " tiba di " . ($booking->campingGround->name ?? 'Lokasi') . ".";
                    $meta['color'] = 'indigo'; 
                    $meta['icon'] = 'fa-campground';
                }

                return [
                    'type' => 'booking',
                    'title' => $meta['title'],
                    'description' => $meta['description'],
                    'time' => $meta['time_display'],
                    'icon' => $meta['icon'],
                    'color' => $meta['color'],
                    'created_at' => $booking->updated_at 
                ];
            });

        // ... (sisanya fungsi getRecentActivities tetap sama) ...
        $recentReviews = Review::with('user')->latest()->take(2)->get()->map(function ($review) {
             return [
                    'type' => 'review',
                    'title' => 'Ulasan Baru (' . $review->rating . ' Bintang)',
                    'description' => ($review->user->first_name ?? 'Tamu') . ' memberikan ulasan.',
                    'time' => $review->created_at->diffForHumans(),
                    'icon' => 'fa-star',
                    'color' => 'cyan',
                    'created_at' => $review->created_at
                ];
        });

        return $recentBookings->concat($recentReviews)
            ->sortByDesc('created_at')
            ->take(5)
            ->values();
    }

    // Tambahkan di dalam AdminDashboardService.php
    public function getEquipmentStats()
    {
        return [
            'totalEquipments'    => \App\Models\Equipment::count(),
            'activeEquipments'   => \App\Models\Equipment::where('is_active', true)->count(),
            'lowStockEquipments' => \App\Models\Equipment::where('is_active', true)
                                    ->where('stock', '<=', 5)
                                    ->get()
        ];
    }

}