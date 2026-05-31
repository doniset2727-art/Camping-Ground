<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class AdminDashboardService
{
    // FIX: Hanya menggunakan status internal database kita
    protected array $paidStatuses = ['success', 'confirmed', 'checked_in'];

    public function getKpiStats(): array
    {
        return [
            'totalRevenue'   => Booking::whereIn('status', $this->paidStatuses)->sum('total_price'),
            'totalBookings'  => Booking::count(),
            'pendingCount'   => Booking::where('status', 'pending')->count(),
            'checkedInCount' => Booking::where('status', 'checked_in')->count(),
            'successCount'   => Booking::whereIn('status', $this->paidStatuses)->count(),
        ];
    }

    public function getPaginatedBookings(?string $search)
    {
        return Booking::with(['user', 'campsite'])
            ->when($search, function($query, $search) {
                $query->where('invoice_number', 'LIKE', "%{$search}%")
                      ->orWhereHas('user', fn($q) => $q->where('name', 'LIKE', "%{$search}%"))
                      ->orWhereHas('campsite', fn($q) => $q->where('name', 'LIKE', "%{$search}%"));
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();
    }

    public function getTopCampsites()
    {
        return Booking::select('camping_grounds.name', DB::raw('COUNT(bookings.id) as total_sales'))
            ->join('camping_grounds', 'bookings.camping_ground_id', '=', 'camping_grounds.id')
            ->whereIn('bookings.status', $this->paidStatuses)
            ->groupBy('camping_grounds.id', 'camping_grounds.name')
            ->orderByDesc('total_sales')
            ->take(4)
            ->get();
    }

    public function getUpcomingArrivals()
    {
        return Booking::with(['user', 'campsite'])
            ->whereIn('status', $this->paidStatuses)
            ->where('check_in', '>=', now()->format('Y-m-d'))
            ->orderBy('check_in', 'asc')
            ->take(4)
            ->get();
    }

    public function getChartData(string $filter): array
    {
        $rawData = match ($filter) {
            'day' => Booking::select(
                    DB::raw('DATE_FORMAT(created_at, "%d %b") as label'),
                    DB::raw('SUM(total_price) as revenue'),
                    DB::raw('COUNT(id) as visitors')
                )
                ->where('created_at', '>=', now()->subDays(6))
                ->groupBy(DB::raw('DATE(created_at)'), DB::raw('DATE_FORMAT(created_at, "%d %b")'))
                ->orderBy(DB::raw('DATE(created_at)'), 'asc')->get(),
                
            'week' => Booking::select(
                    DB::raw('CONCAT("Minggu ", WEEK(created_at) - WEEK(DATE_SUB(created_at, INTERVAL DAYOFMONTH(created_at)-1 DAY)) + 1, " (", DATE_FORMAT(created_at, "%b"), ")") as label'),
                    DB::raw('SUM(total_price) as revenue'),
                    DB::raw('COUNT(id) as visitors')
                )
                ->where('created_at', '>=', now()->subWeeks(4))
                ->groupBy(DB::raw('YEAR(created_at)'), DB::raw('WEEK(created_at)'), DB::raw('CONCAT("Minggu ", WEEK(created_at) - WEEK(DATE_SUB(created_at, INTERVAL DAYOFMONTH(created_at)-1 DAY)) + 1, " (", DATE_FORMAT(created_at, "%b"), ")")'))
                ->orderBy(DB::raw('YEAR(created_at)'), 'asc')->orderBy(DB::raw('WEEK(created_at)'), 'asc')->get(),
                
            'year' => Booking::select(
                    DB::raw('YEAR(created_at) as label'),
                    DB::raw('SUM(total_price) as revenue'),
                    DB::raw('COUNT(id) as visitors')
                )
                ->groupBy(DB::raw('YEAR(created_at)'))
                ->orderBy(DB::raw('YEAR(created_at)'), 'asc')->get(),
                
            default => Booking::select( // month
                    DB::raw('DATE_FORMAT(created_at, "%b %Y") as label'),
                    DB::raw('SUM(total_price) as revenue'),
                    DB::raw('COUNT(id) as visitors')
                )
                ->where('created_at', '>=', now()->subMonths(5))
                ->groupBy(DB::raw('YEAR(created_at)'), DB::raw('MONTH(created_at)'), DB::raw('DATE_FORMAT(created_at, "%b %Y")'))
                ->orderBy(DB::raw('YEAR(created_at)'), 'asc')->orderBy(DB::raw('MONTH(created_at)'), 'asc')->get(),
        };

        $chartLabels = [];
        $chartRevenue = [];
        $chartVisitors = [];

        foreach ($rawData as $data) {
            $chartLabels[]   = $data->label;
            $chartRevenue[]  = (int) ($data->revenue ?? 0);
            $chartVisitors[] = (int) ($data->visitors ?? 0);
        }

        return compact('chartLabels', 'chartRevenue', 'chartVisitors');
    }
}