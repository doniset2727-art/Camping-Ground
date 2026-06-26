@extends('layouts.admin.app')

@section('title', 'Daftar Pesanan - Skyline Grounds')

@section('content')
<div class="space-y-8 pb-10">
    
    {{-- 1. ANALYTICS CHART SECTION --}}
    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm transition-all duration-300 hover:shadow-md relative overflow-hidden">
        <div class="absolute -right-10 -top-10 w-32 h-32 bg-emerald-50 rounded-full blur-2xl"></div>
        <div class="flex justify-between items-center mb-6 relative z-10">
            <div>
                <h3 class="font-black text-slate-900 uppercase italic tracking-widest text-xs flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Revenue Trends
                </h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Statistik pendapatan dari data pesanan yang difilter.</p>
            </div>
        </div>
        <div class="h-48 w-full relative z-10">
            <canvas id="orderTrendChart"></canvas>
        </div>
    </div>

    {{-- 2. HEADER & SEARCH --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white p-6 md:p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter">Order Records</h1>
            <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-1">Kelola seluruh riwayat transaksi pelanggan.</p>
        </div>
        
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
            <div class="relative w-full md:w-64">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice / tamu..." 
                    class="pl-10 pr-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold w-full outline-none focus:ring-2 focus:ring-emerald-500/20 focus:bg-white transition-all text-slate-700">
            </div>
            
            <div class="flex gap-3 w-full md:w-auto">
                <div class="relative flex-1 md:w-48">
                    <select name="status" class="w-full pl-5 pr-10 py-3.5 appearance-none bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold outline-none focus:ring-2 focus:ring-emerald-500/20 text-slate-600 focus:bg-white transition-all cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="settlement" {{ request('status') == 'settlement' ? 'selected' : '' }}>Settlement (Sukses)</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Di Lokasi</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </div>
                
                <button type="submit" class="px-6 py-3.5 bg-slate-900 text-white rounded-2xl text-xs font-black uppercase tracking-wider hover:bg-emerald-600 transition-all shadow-lg shadow-slate-900/20 flex-shrink-0 flex items-center justify-center gap-2">
                    <span class="hidden sm:inline">Filter</span>
                    <i class="fas fa-filter sm:hidden"></i>
                </button>
            </div>
        </form>
    </div>

    {{-- 3. TABEL DATA MODERN --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto custom-scroll">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead class="bg-slate-50/50 text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-6">Customer</th>
                        <th class="px-8 py-6">Invoice</th>
                        <th class="px-8 py-6">Area</th>
                        <th class="px-8 py-6">Jadwal (WIB)</th>
                        <th class="px-8 py-6 text-right">Price</th>
                        <th class="px-8 py-6 text-center">Status</th>
                        <th class="px-8 py-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-xs">
                    @forelse($bookings as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors duration-200">
                        <td class="px-8 py-6">
                            <div class="font-black text-slate-900 text-sm flex items-center gap-2">
                                {{-- Gunakan Null-Safe Operator (?->) agar anti-error jika user dihapus --}}
                                {{ $item->user?->first_name ?? 'Grounded' }} {{ $item->user?->last_name ?? '' }}
                            </div>
                            <div class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">
                                {{-- Prioritaskan nomor WA yang diinput saat checkout --}}
                                <i class="fas fa-phone mr-1"></i> {{ $item->contact_whatsapp ?? $item->user?->phone ?? 'No Contact' }}
                            </div>
                            <div class="inline-flex items-center gap-1.5 mt-2 px-2 py-0.5 bg-slate-50 border border-slate-100 rounded text-[9px] font-black text-slate-500 uppercase tracking-widest">
                                <i class="fas fa-users text-slate-400"></i> {{ $item->guest_count ?? 1 }} Tamu
                            </div>
                        </td>
                        <td class="px-8 py-6 font-bold text-emerald-600 font-mono text-[11px] bg-emerald-50/30">#{{ $item->invoice_number }}</td>
                        
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-700">{{ $item->campingGround?->name ?? 'General Area' }}</span>
                                @if(isset($item->equipments) && $item->equipments->count() > 0)
                                    <span class="px-1.5 py-0.5 bg-sky-50 text-sky-600 border border-sky-100 rounded text-[8px] font-black uppercase tracking-widest" title="Menyewa Perlengkapan Tambahan">
                                        + Alat
                                    </span>
                                @endif
                            </div>
                        </td>
                        
                        {{-- JADWAL DENGAN WAKTU YANG SUDAH DISUNTIK DARI CONTROLLER --}}
                        <td class="px-8 py-6 font-medium text-slate-500 text-[11px]">
                            <div class="text-slate-800 font-bold whitespace-nowrap">
                                <i class="fas fa-sign-in-alt text-emerald-500 mr-1 w-3 text-center"></i> {{ \Carbon\Carbon::parse($item->check_in)->format('d M Y, H:i') }} WIB
                            </div>
                            <div class="text-slate-600 font-bold mt-1 whitespace-nowrap">
                                <i class="fas fa-sign-out-alt text-rose-400 mr-1 w-3 text-center"></i> {{ \Carbon\Carbon::parse($item->check_out)->format('d M Y, H:i') }} WIB
                            </div>
                            <div class="text-[9px] mt-2 text-slate-400 uppercase tracking-widest font-bold">
                                <i class="far fa-clock mr-1"></i> Trx: {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                            </div>
                        </td>

                        <td class="px-8 py-6 font-black text-slate-900 text-right text-[13px] bg-slate-50/30">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                        <td class="px-8 py-6 text-center">
                            {!! $item->status_badge !!}
                        </td>
                        <td class="px-8 py-6 text-center">
                            @if(in_array(strtolower($item->status), ['success', 'settlement', 'capture', 'checked_in']))
                                <a href="{{ route('admin.bookings.receipt', $item->id) }}" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-emerald-500 hover:text-white hover:shadow-md transition-all mx-auto" title="Cetak Struk Kasir">
                                    <i class="fas fa-print"></i>
                                </a>
                            @else
                                <span class="w-8 h-8 flex items-center justify-center rounded-xl bg-slate-50 text-slate-200 mx-auto cursor-not-allowed" title="Menunggu Pembayaran">
                                    <i class="fas fa-print"></i>
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-20 text-center">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                                <i class="fas fa-receipt text-2xl"></i>
                            </div>
                            <p class="text-slate-500 font-black text-sm italic">Tidak ada catatan transaksi ditemukan.</p>
                            <p class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-widest">Coba gunakan kata kunci pencarian yang lain.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($bookings->hasPages())
            <div class="p-6 bg-slate-50/50 border-t border-slate-50">
                {{ $bookings->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const rawBookings = @json($bookings->items());
        
        const labelsData = [...new Set(rawBookings.map(b => {
            const date = new Date(b.created_at);
            return date.toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
        }))].sort();

        const revenueMap = {};
        rawBookings.forEach(b => {
            const dateStr = new Date(b.created_at).toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
            revenueMap[dateStr] = (revenueMap[dateStr] || 0) + Number(b.total_price);
        });

        const safeLabels = labelsData.length > 0 ? labelsData : ['No Data'];
        const safeValues = labelsData.length > 0 ? labelsData.map(label => revenueMap[label]) : [0]; 

        const ctx = document.getElementById('orderTrendChart').getContext('2d');
        const glowGradient = ctx.createLinearGradient(0, 0, 0, 300);
        glowGradient.addColorStop(0, 'rgba(16, 185, 129, 0.1)');
        glowGradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: safeLabels,
                datasets: [{
                    data: safeValues, 
                    borderColor: '#10b981',
                    backgroundColor: glowGradient,
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: safeLabels.length <= 1 ? 6 : 0, 
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#10b981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    y: { display: false, beginAtZero: true }, 
                    x: { grid: { display: false }, border: { display: false }, ticks: { color: '#94A3B8', font: { size: 9, weight: 'bold' } } } 
                }
            }
        });
    });
</script>
@endpush