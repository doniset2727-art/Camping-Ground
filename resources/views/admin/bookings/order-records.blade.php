@extends('layouts.admin.app')

@section('title', 'Daftar Pesanan - Skyline Grounds')

@section('content')
<div class="space-y-8">
    {{-- 1. ANALYTICS CHART SECTION --}}
    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="font-black text-slate-900 uppercase italic tracking-widest text-xs">Revenue Trends</h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Statistik pendapatan 7 hari terakhir.</p>
            </div>
        </div>
        <div class="h-48 w-full relative">
            <canvas id="orderTrendChart"></canvas>
        </div>
    </div>

    {{-- 2. HEADER & SEARCH --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter">Order Records</h1>
            <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-1">Kelola seluruh riwayat transaksi pelanggan.</p>
        </div>
        
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="flex flex-wrap gap-3 w-full md:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice/tamu..." 
                   class="px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold w-full md:w-64 outline-none focus:ring-2 focus:ring-emerald-500/20">
            <select name="status" class="px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold outline-none focus:ring-2 focus:ring-emerald-500/20 text-slate-600">
                <option value="">Semua Status</option>
                <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success (Lunas)</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
            <button type="submit" class="px-8 py-3.5 bg-slate-900 text-white rounded-2xl text-xs font-black uppercase tracking-wider hover:bg-emerald-600 transition-all shadow-lg shadow-slate-200">Filter</button>
        </form>
    </div>

    {{-- 3. TABEL DATA MODERN --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50 text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">
                    <tr>
                        <th class="px-8 py-6">Customer</th>
                        <th class="px-8 py-6">Invoice</th>
                        <th class="px-8 py-6">Area</th>
                        <th class="px-8 py-6">Date</th>
                        <th class="px-8 py-6 text-right">Price</th>
                        <th class="px-8 py-6 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-xs">
                    @forelse($bookings as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors duration-200">
                        <td class="px-8 py-6">
                            <div class="font-black text-slate-900 text-sm">{{ $item->user->name ?? 'Explorer' }}</div>
                            <div class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">{{ $item->user->phone ?? 'No Contact' }}</div>
                        </td>
                        <td class="px-8 py-6 font-bold text-emerald-600 font-mono text-[11px]">#{{ $item->invoice_number }}</td>
                        
                        {{-- FIX: Sinkronisasi Single Source of Truth menggunakan campingGround --}}
                        <td class="px-8 py-6 font-bold text-slate-700">{{ $item->campingGround->name ?? 'Area Dihapus' }}</td>
                        
                        <td class="px-8 py-6 font-medium text-slate-500">{{ \Carbon\Carbon::parse($item->check_in)->format('M d') }} - {{ \Carbon\Carbon::parse($item->check_out)->format('M d, Y') }}</td>
                        <td class="px-8 py-6 font-black text-slate-900 text-right text-[13px]">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                        <td class="px-8 py-6 text-center">
                            @php
                                $isSuccess = in_array(strtolower($item->status), ['success', 'settlement', 'capture', 'checked_in']);
                                $badgeClass = $isSuccess ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-amber-50 text-amber-600 border border-amber-100';
                                $badgeText = $isSuccess ? 'Confirmed' : ucfirst($item->status);
                            @endphp
                            <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-wider {{ $badgeClass }}">
                                {{ $badgeText }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-16 text-center text-slate-400 font-bold italic">Tidak ada catatan transaksi ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- FIX: Pagination Appends untuk menjaga state pencarian & filter --}}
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
    // FIX: Guard menggunakan DOMContentLoaded agar aman dari race condition
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('orderTrendChart').getContext('2d');
        
        // Memastikan data labels tidak kosong untuk mencegah error rendering Chart.js
        const labelsData = {!! json_encode($bookings->pluck('created_at')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))->unique()->values()) !!};
        const safeLabels = labelsData.length > 0 ? labelsData : ['No Data'];
        const safeValues = labelsData.length > 0 ? [12, 19, 3, 5, 2, 3, 7] : [0]; // Hardcode dummy sementara sesuai referensi Anda

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: safeLabels,
                datasets: [{
                    data: safeValues, 
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.05)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 0,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    y: { display: false, beginAtZero: true }, 
                    x: { grid: { display: false }, border: { display: false } } 
                }
            }
        });
    });
</script>
@endpush