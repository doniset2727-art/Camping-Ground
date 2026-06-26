@extends('layouts.admin.app')

@section('title', 'Skyline Grounds | Executive Analytics Dashboard')

@section('content')
<div class="min-h-full py-6 px-4 lg:px-8 lg:py-10">
    <div class="max-w-7xl mx-auto">
        
        {{-- =========================================================================
            STRUKTUR GRID UTAMA SPLIT PANEL (Kiri 75% | Kanan 25%)
            ========================================================================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            {{-- -----------------------------------------------------------------
                PANEL KIRI: ANALITIK UTAMA, GRAFIK & DATA TRANSAKSI (75%)
                ----------------------------------------------------------------- --}}
            <div class="lg:col-span-9 space-y-8">
                
                {{-- Header Konten & Live Search --}}
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h1 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter">Dashboard Overview</h1>
                        <p class="text-sm text-slate-500 font-medium">Pantau performa bisnis finansial dan aktivitas <span class="text-emerald-600 font-bold">Skyline Grounds</span>.</p>
                    </div>
                    
                    {{-- Form Filter Pencarian Data Instant --}}
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="relative w-full sm:w-72">
                        @if(request('period'))
                            <input type="hidden" name="period" value="{{ request('period') }}">
                        @endif
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice atau nama tamu..." 
                            class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-2xl text-xs font-bold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all shadow-sm text-slate-700">
                    </form>
                </div>

                {{-- SISTEM ALERT GLOBAL (FLASH NOTIFIKASI) --}}
                @if(session('success') || session('error') || session('info'))
                    <div class="animate-in fade-in slide-in-from-top-4 duration-300">
                        @if(session('success'))
                            <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-900 rounded-r-2xl text-xs font-bold flex items-center gap-2 shadow-sm">
                                <i class="fas fa-check-circle text-emerald-500 text-sm"></i> <span>{{ session('success') }}</span>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-900 rounded-r-2xl text-xs font-bold flex items-center gap-2 shadow-sm">
                                <i class="fas fa-times-circle text-rose-500 text-sm"></i> <span>{{ session('error') }}</span>
                            </div>
                        @endif
                        @if(session('info'))
                            <div class="p-4 bg-amber-50 border-l-4 border-amber-500 text-amber-900 rounded-r-2xl text-xs font-bold flex items-center gap-2 shadow-sm">
                                <i class="fas fa-info-circle text-amber-500 text-sm"></i> <span>{{ session('info') }}</span>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- STATISTIK METRIK CARDS --}}
                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-5">
                    <a href="{{ route('admin.bookings.index') }}" class="block bg-white p-5 rounded-[2rem] border border-slate-100 shadow-sm relative overflow-hidden group hover:-translate-y-1 hover:shadow-md hover:border-emerald-200 transition-all cursor-pointer">
                        <div class="absolute -right-4 -top-4 w-16 h-16 bg-emerald-50 rounded-full group-hover:scale-110 transition-transform duration-300 flex items-center justify-center text-emerald-500 text-xs pl-2 pt-2"><i class="fas fa-wallet text-sm"></i></div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Pendapatan</p>
                        <h3 class="text-lg font-black text-slate-900 italic">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                        <p class="text-[9px] text-emerald-600 font-black mt-2"><i class="fas fa-arrow-trend-up mr-1"></i> +4.2%</p>
                    </a>
                    
                    <a href="{{ route('admin.bookings.index') }}" class="block bg-white p-5 rounded-[2rem] border border-slate-100 shadow-sm relative overflow-hidden group hover:-translate-y-1 hover:shadow-md hover:border-indigo-200 transition-all cursor-pointer">
                        <div class="absolute -right-4 -top-4 w-16 h-16 bg-indigo-50 rounded-full group-hover:scale-110 transition-transform duration-300 flex items-center justify-center text-indigo-500 text-xs pl-2 pt-2"><i class="fas fa-shopping-bag text-sm"></i></div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Booking</p>
                        <h3 class="text-xl font-black text-slate-900 italic">{{ $totalBookings }} <span class="text-[10px] font-bold not-italic text-slate-400">Nota</span></h3>
                        <p class="text-[9px] text-indigo-600 font-black mt-2"><i class="fas fa-chart-bar mr-1"></i> Global</p>
                    </a>
                    
                    <a href="{{ route('admin.bookings.index', ['search' => 'pending']) }}" class="block bg-white p-5 rounded-[2rem] border border-slate-100 shadow-sm border-l-4 border-l-amber-400 relative overflow-hidden hover:-translate-y-1 hover:shadow-md transition-all cursor-pointer group">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 group-hover:text-amber-500 transition-colors">Menunggu</p>
                        <h3 class="text-xl font-black text-amber-500 italic">{{ $pendingCount }} <span class="text-[10px] font-bold not-italic text-slate-400">Inv</span></h3>
                        <p class="text-[9px] text-slate-400 font-black mt-2 italic">Awaiting pay</p>
                    </a>
                    
                    <a href="{{ route('admin.bookings.index', ['search' => 'checked_in']) }}" class="block bg-white p-5 rounded-[2rem] border border-slate-100 shadow-sm border-l-4 border-l-indigo-600 relative overflow-hidden hover:-translate-y-1 hover:shadow-md transition-all cursor-pointer group">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 group-hover:text-indigo-500 transition-colors">Di Lokasi</p>
                        <h3 class="text-xl font-black text-indigo-600 italic">{{ $checkedInCount }} <span class="text-[10px] font-bold not-italic text-slate-400">Tamu</span></h3>
                        <p class="text-[9px] text-slate-400 font-black mt-2 italic">Active campers</p>
                    </a>

                    <a href="{{ route('admin.reviews.index') }}" class="block bg-white p-5 rounded-[2rem] border border-slate-100 shadow-sm relative overflow-hidden group hover:-translate-y-1 hover:shadow-md hover:border-cyan-200 transition-all cursor-pointer">
                        <div class="absolute -right-4 -top-4 w-16 h-16 bg-cyan-50 rounded-full group-hover:scale-110 transition-transform duration-300 flex items-center justify-center text-cyan-500 text-xs pl-2 pt-2"><i class="fas fa-star text-sm"></i></div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Ulasan</p>
                        <h3 class="text-xl font-black text-slate-900 italic">{{ $totalReviews ?? 0 }} <span class="text-[10px] font-bold not-italic text-slate-400">Rating</span></h3>
                        <p class="text-[9px] text-cyan-600 font-black mt-2"><i class="fas fa-comments mr-1"></i> Suara Tamu</p>
                    </a>
                </div>

                {{-- GRAFIK VISUALISASI DATA (LINE CHART & DONUT CHART) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2 bg-white p-6 lg:p-8 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col justify-between">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
                            <div>
                                <h3 class="font-black text-slate-900 uppercase italic tracking-widest text-xs flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Revenue Overview</h3>
                                <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">Filter Periode: <span class="text-slate-800 font-black">{{ strtoupper($filter) }}</span></p>
                            </div>
                            
                            <div class="bg-slate-100 p-1 rounded-xl flex items-center gap-0.5 shadow-inner self-end sm:self-auto">
                                @foreach(['day' => 'Hari', 'week' => 'Minggu', 'month' => 'Bulan', 'year' => 'Tahun'] as $period => $label)
                                    <a href="{{ route('admin.dashboard', array_merge(request()->except('period'), ['period' => $period])) }}" 
                                       class="px-3 py-1.5 text-[9px] font-black uppercase rounded-lg no-underline transition-all {{ $filter === $period ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-400 hover:text-slate-600' }}">
                                        {{ $label }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                        <div class="h-60 w-full relative">
                            <canvas id="revenueLineChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white p-6 lg:p-8 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col justify-between">
                        <div class="text-center mb-2">
                            <h3 class="font-black text-slate-900 uppercase italic tracking-widest text-xs">Top Destinations</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Area Slot Terpopuler</p>
                        </div>
                        <div class="h-44 relative w-full flex items-center justify-center">
                            <canvas id="topDestinationsDonutChart"></canvas>
                        </div>
                        <div id="donutLegendContainer" class="space-y-1.5 mt-2 pt-2 border-t border-slate-50 max-h-32 overflow-y-auto custom-scroll"></div>
                    </div>
                </div>

                {{-- TABEL KOMPREHENSIF: DAFTAR SELURUH TRANSAKSI --}}
                <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                        <div>
                            <h3 class="font-black text-slate-900 uppercase italic tracking-widest text-xs">Daftar Kelola Seluruh Transaksi</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">Manajemen Log Reservasi Masuk</p>
                        </div>
                        <span class="px-3 py-1 bg-emerald-50 border border-emerald-100 text-emerald-600 text-[9px] font-black rounded-full uppercase tracking-wider">Live Database</span>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 text-[9px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                <tr>
                                    <th class="px-8 py-4">Nomor Invoice</th>
                                    <th class="px-8 py-4">Nama Tamu</th>
                                    <th class="px-8 py-4">Area Slot</th>
                                    <th class="px-8 py-4 text-center">Status</th>
                                    <th class="px-8 py-4 text-right">Total Biaya</th>
                                    <th class="px-8 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 text-xs">
                                @forelse($allBookings as $booking)
                                    <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                                        <td class="px-8 py-4 font-bold font-mono text-[11px] text-emerald-600">#{{ $booking->invoice_number }}</td>
                                        
                                        <td class="px-8 py-4 font-bold text-slate-800">{{ $booking->user->first_name ?? 'Grounded' }} {{ $booking->user->last_name ?? '' }}</td>
                                        
                                        {{-- UPDATE: Menambahkan badge indikator sewa alat --}}
                                        <td class="px-8 py-4">
                                            <div class="flex items-center gap-2">
                                                <span class="text-slate-500 font-semibold">{{ $booking->campingGround->name ?? 'General Space' }}</span>
                                                @if(isset($booking->equipments) && $booking->equipments->count() > 0)
                                                    <span class="px-1.5 py-0.5 bg-sky-50 text-sky-600 border border-sky-100 rounded text-[8px] font-black uppercase tracking-widest" title="Menyewa Perlengkapan Tambahan">
                                                        + Alat
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        
                                        <td class="px-8 py-4 text-center">
                                            {!! $booking->status_badge !!} 
                                        </td>
                                        <td class="px-8 py-4 font-black text-slate-900 text-right">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                        <td class="px-8 py-4 text-center">
                                            @if(in_array(strtolower($booking->status), ['success', 'settlement', 'capture', 'checked_in']))
                                                <a href="{{ route('admin.bookings.receipt', $booking->id) }}" target="_blank" class="text-slate-400 hover:text-emerald-600 transition-colors" title="Cetak Struk Kasir">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                            @else
                                                <span class="text-slate-200"><i class="fas fa-print"></i></span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-8 py-12 text-center text-slate-400 font-bold italic">Data transaksi pesanan tidak ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($allBookings->hasPages())
                        <div class="p-4 bg-slate-50/50 border-t border-slate-50 flex justify-center">
                            {{ $allBookings->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- -----------------------------------------------------------------
                PANEL KANAN: MINI PROFILE, WIDGET KALENDER & UPCOMING ARRIVALS (25%)
                ----------------------------------------------------------------- --}}
            <div class="lg:col-span-3 space-y-6">
                
                {{-- Profile Widget Mini --}}
                <div class="bg-white p-5 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-600 flex items-center justify-center text-white font-black text-sm italic shadow-md shadow-emerald-600/10 uppercase">
                        {{ substr(Auth::user()->first_name ?? 'AS', 0, 2) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-black text-slate-900 uppercase italic tracking-tighter truncate">{{ Auth::user()->first_name ?? 'Admin' }} {{ Auth::user()->last_name ?? '' }}</p>
                        <p class="text-[9px] text-slate-400 uppercase font-black tracking-widest mt-0.5">Super Owner</p>
                    </div>
                </div>

                {{-- Kalender Monitor yang Dinamis --}}
                <div class="bg-white p-5 rounded-[2.5rem] border border-slate-100 shadow-sm">
                    <div class="flex justify-between items-center mb-4 px-1">
                        {{-- Tombol Navigasi Prev --}}
                        <a href="{{ route('admin.dashboard', array_merge(request()->except(['month', 'year']), ['month' => $prevMonth->format('m'), 'year' => $prevMonth->format('Y')])) }}" 
                        class="text-slate-400 hover:text-emerald-600 transition-colors">
                            <i class="fas fa-chevron-left text-[10px]"></i>
                        </a>

                        <h3 class="text-[10px] font-black text-slate-900 uppercase italic tracking-widest">
                            {{ \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y') }}
                        </h3>

                        {{-- Tombol Navigasi Next --}}
                        <a href="{{ route('admin.dashboard', array_merge(request()->except(['month', 'year']), ['month' => $nextMonth->format('m'), 'year' => $nextMonth->format('Y')])) }}" 
                        class="text-slate-400 hover:text-emerald-600 transition-colors">
                            <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>

                    <div class="grid grid-cols-7 gap-1 text-center text-[8px] font-black text-slate-300 mb-2">
                        <span>S</span><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span>
                    </div>
                    
                    <div class="grid grid-cols-7 gap-y-1.5 gap-x-1 text-center text-[10px] font-bold text-slate-700">
                        @php
                            $currentMonthDate = \Carbon\Carbon::createFromDate($year, $month, 1);
                            $daysInMonth = $currentMonthDate->daysInMonth;
                            $startDay = $currentMonthDate->dayOfWeek; // 0 (Sun) - 6 (Sat)
                            $selectedDate = request('date');
                        @endphp

                        @for($x = 0; $x < $startDay; $x++)
                            <span></span>
                        @endfor

                        @for($i = 1; $i <= $daysInMonth; $i++)
                            @php
                                $dateVal = sprintf("%04d-%02d-%02d", $year, $month, $i);
                                $isSelected = ($selectedDate == $dateVal);
                            @endphp
                            
                            <a href="{{ route('admin.dashboard', array_merge(request()->except(['date']), ['date' => $dateVal])) }}" 
                            class="flex flex-col items-center justify-center cursor-pointer group">
                                <span class="w-6 h-6 flex items-center justify-center rounded-lg transition-all 
                                    {{ $isSelected ? 'bg-emerald-600 text-white font-black shadow-md shadow-emerald-600/20' : 
                                    ($i == date('d') && $month == date('m') && $year == date('Y') ? 'bg-slate-900 text-white font-black' : 'hover:bg-slate-100') }}">
                                    {{ $i }}
                                </span>
                                
                                {{-- Indikator Occupancy / Jadwal --}}
                                @if(in_array(sprintf("%02d", $i), $calendarOccupancy))
                                    <span class="w-1 h-1 rounded-full bg-emerald-400 mt-0.5 group-hover:bg-emerald-600"></span>
                                @else
                                    <span class="w-1 h-1 mt-0.5"></span>
                                @endif
                            </a>
                        @endfor
                    </div>
                </div>
                
                {{-- Upcoming Campers (Tamu Mendatang Yang Sudah Lunas) --}}
                <div class="space-y-3">
                    <h3 class="text-[10px] font-black text-slate-900 uppercase italic tracking-widest ml-2 flex items-center gap-1.5">
                        <i class="fas fa-plane-arrival text-emerald-500"></i> Upcoming Campers
                    </h3>
                    
                    @forelse($upcomingArrivals as $arrival)
                    <a href="{{ route('admin.bookings.index', ['search' => $arrival->invoice_number]) }}" class="block bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between group hover:border-emerald-500 hover:shadow-md transition-all duration-300 cursor-pointer">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex flex-col items-center justify-center flex-shrink-0 group-hover:bg-emerald-50 group-hover:border-emerald-100 transition-colors">
                                <span class="text-[7px] font-black text-emerald-600 uppercase tracking-tighter">{{ date('M', strtotime($arrival->check_in)) }}</span>
                                <span class="text-xs font-black text-slate-800 leading-none mt-0.5">{{ date('d', strtotime($arrival->check_in)) }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] font-black text-slate-900 uppercase italic truncate group-hover:text-emerald-600 transition-colors">{{ $arrival->user->first_name ?? 'Explorer' }} {{ $arrival->user->last_name ?? '' }}</p>
                                <p class="text-[9px] text-slate-400 font-bold truncate mt-0.5">{{ $arrival->campingGround->name ?? 'Skyline Area' }}</p>
                            </div>
                        </div>
                        <span class="text-slate-300 group-hover:text-emerald-500 group-hover:translate-x-1 transition-all pl-2 text-xs">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </a>
                    @empty
                    <div class="p-5 bg-white rounded-2xl border border-dashed border-slate-200 text-center text-[10px] font-bold text-slate-400 italic">
                        Tidak ada antrean kedatangan terdekat.
                    </div>
                    @endforelse
                </div>

                {{-- Live Activity Log --}}
                <div class="bg-slate-900 p-6 rounded-[2.5rem] shadow-xl shadow-slate-900/10 relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-white/[0.02] rounded-full"></div>
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-[9px] font-black text-emerald-400 uppercase tracking-[0.2em] flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span> Live Activity
                        </h3>
                    </div>
                    
                    <div class="space-y-4 text-[10px] font-bold max-h-60 overflow-y-auto custom-scroll pr-2">
                        @forelse($recentActivities ?? [] as $activity)
                            <div class="flex gap-3 items-start border-l-2 border-{{ $activity['color'] }}-500/40 pl-3 relative group">
                                <div>
                                    <div class="flex items-center gap-1.5 mb-0.5">
                                        <i class="fas {{ $activity['icon'] }} text-{{ $activity['color'] }}-400 text-[9px]"></i>
                                        <p class="text-white font-medium uppercase tracking-tight">{{ $activity['title'] }}</p>
                                    </div>
                                    <p class="text-[9px] text-slate-400 italic leading-relaxed">{{ $activity['description'] }}</p>
                                    <p class="text-[8px] text-slate-500 mt-1"><i class="far fa-clock mr-1"></i> {{ $activity['time'] }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-slate-500 text-[10px] italic text-center py-4">Sistem berjalan normal. Belum ada aktivitas baru.</div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

{{-- CONFIG ENGINE SCRIPT CHART.JS --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. PASOKAN DATA ARRAY DARI CONTROLLER LARAVEL
        const lineLabels  = @json($chartLabels);
        const lineRevenue = @json($chartRevenue);

        const donutLabels = @json($topCampsites->pluck('name'));
        const donutData   = @json($topCampsites->pluck('total_sales'));

        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.font.weight = '700';

        // 2. CONSTRUCT GRAFIK LINE: REVENUE OVERVIEW (SMOOTH GRADIENT)
        const ctxLine = document.getElementById('revenueLineChart').getContext('2d');
        const glowGradient = ctxLine.createLinearGradient(0, 0, 0, 300);
        glowGradient.addColorStop(0, 'rgba(16, 185, 129, 0.12)');
        glowGradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: lineLabels.length ? lineLabels : ['No Data'],
                datasets: [{
                    data: lineRevenue.length ? lineRevenue : [0],
                    borderColor: '#10b981',
                    borderWidth: 4,
                    tension: 0.38,
                    fill: true,
                    backgroundColor: glowGradient,
                    pointRadius: lineLabels.length <= 1 ? 6 : 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#10b981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        border: { display: false },
                        ticks: { color: '#94A3B8', font: { size: 9 } }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: '#94A3B8', font: { size: 9 } }
                    }
                }
            }
        });

        // 3. CONSTRUCT GRAFIK DONUT: TOP DESTINATIONS
        const ctxDonut = document.getElementById('topDestinationsDonutChart').getContext('2d');
        const colorPalette = ['#10B981', '#6366F1', '#F59E0B', '#F43F5E'];

        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: donutLabels,
                datasets: [{
                    data: donutData,
                    backgroundColor: colorPalette,
                    borderWidth: 0,
                    cutout: '80%',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });

        // 4. RENDER LEGENDA GRAFIK DONUT SECARA AMAN (Mencegah DOM XSS via textContent)
        const legendBox = document.getElementById('donutLegendContainer');
        if(donutLabels.length > 0) {
            donutLabels.forEach((label, idx) => {
                const itemRow = document.createElement('div');
                itemRow.className = "flex items-center justify-between text-[10px] font-bold";
                
                const leftContainer = document.createElement('div');
                leftContainer.className = "flex items-center gap-2 min-w-0";
                
                const colorIndicator = document.createElement('span');
                colorIndicator.className = "w-2 h-2 rounded-full flex-shrink-0";
                colorIndicator.style.background = colorPalette[idx] || '#64748B';
                
                const textLabel = document.createElement('span');
                textLabel.className = "text-slate-500 truncate block w-28 uppercase tracking-tight";
                textLabel.textContent = label; 
                
                const rightValue = document.createElement('span');
                rightValue.className = "text-slate-800 font-black italic";
                rightValue.textContent = `${donutData[idx]} Slot`;

                leftContainer.appendChild(colorIndicator);
                leftContainer.appendChild(textLabel);
                itemRow.appendChild(leftContainer);
                itemRow.appendChild(rightValue);
                legendBox.appendChild(itemRow);
            });
        } else {
            legendBox.innerHTML = `<p class="text-center text-[10px] text-slate-400 font-bold italic">Belum ada rincian data area kamping.</p>`;
        }
    });
</script>
@endpush
@endsection