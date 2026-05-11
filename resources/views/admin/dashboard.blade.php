@extends('layouts.admin.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-12 px-6">
    <div class="max-w-7xl mx-auto">
        
        <div class="mb-10">
            <h1 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter">Owner Dashboard</h1>
            <p class="text-slate-500">Monitor performa bisnis PineRiver Family Camp kamu.</p>
        </div>

        {{-- Statistik Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Total Pendapatan</p>
                <h2 class="text-2xl font-black text-emerald-600 italic">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Total Booking</p>
                <h2 class="text-2xl font-black text-slate-900 italic">{{ $totalBookings }} Pesanan</h2>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 border-l-4 border-l-amber-400">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Pending</p>
                <h2 class="text-2xl font-black text-amber-500 italic">{{ $pendingCount }}</h2>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 border-l-4 border-l-emerald-400">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Success</p>
                <h2 class="text-2xl font-black text-emerald-600 italic">{{ $successCount }}</h2>
            </div>
        </div>

        {{-- Tabel Pesanan Terbaru --}}
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-black text-slate-900 uppercase italic tracking-widest">Transaksi Terbaru</h3>
                <button class="text-xs font-bold text-emerald-600 uppercase">Lihat Semua</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                        <tr>
                            <th class="px-8 py-4">Tamu</th>
                            <th class="px-8 py-4">Slot</th>
                            <th class="px-8 py-4">Status</th>
                            <th class="px-8 py-4">Total</th>
                            <th class="px-8 py-4">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm">
                        @foreach($recentBookings as $booking)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-8 py-6 font-bold text-slate-900">{{ $booking->user->name }}</td>
                            <td class="px-8 py-6 text-slate-500">{{ $booking->campsite->name }}</td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $booking->status == 'success' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td class="px-8 py-6 font-black text-slate-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="px-8 py-6 text-slate-400 text-xs">{{ $booking->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection