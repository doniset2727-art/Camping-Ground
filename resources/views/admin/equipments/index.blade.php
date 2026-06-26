@extends('layouts.admin.app') {{-- Sesuaikan dengan nama layout admin kamu --}}

@section('title', 'Manajemen Perlengkapan - Admin Skyline Grounds')

@section('content')
<div class="p-6 md:p-10 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto">
        
        {{-- Header & Tombol Tambah --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
            <div>
                <h1 class="text-3xl font-black text-slate-900 italic uppercase tracking-tighter">
                    Master <span class="text-emerald-500">Equipments.</span>
                </h1>
                <p class="text-slate-500 font-medium italic">Kelola daftar perlengkapan sewa untuk area Open Space.</p>
            </div>
            
            <a href="{{ route('admin.equipments.create') }}" 
               class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-emerald-600 text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-slate-200 active:scale-95">
                <i class="fas fa-plus"></i>
                Tambah Alat Baru
            </a>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-500 text-white rounded-2xl shadow-lg shadow-emerald-200 flex items-center gap-3 animate-bounce">
                <i class="fas fa-check-circle text-xl"></i>
                <p class="font-bold italic">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Tabel Perlengkapan --}}
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 italic">Info Alat</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 italic">Harga Sewa / Malam</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 italic">Stok</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 italic text-center">Status</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 italic text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($equipments as $equipment)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            
                            {{-- BAGIAN INFO ALAT (UPDATE: THUMBNAIL FOTO) --}}
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    {{-- Cek apakah alat punya foto di database --}}
                                    @if($equipment->image)
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden border border-slate-200 shrink-0 shadow-sm">
                                            <img src="{{ asset('storage/' . $equipment->image) }}" alt="{{ $equipment->name }}" class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        {{-- Fallback: Jika tidak ada foto, tampilkan icon tenda --}}
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-emerald-100 group-hover:text-emerald-600 transition-all font-bold shrink-0 shadow-sm">
                                            <i class="fas fa-campground"></i>
                                        </div>
                                    @endif
                                    
                                    <div>
                                        <p class="font-black text-slate-900 italic uppercase tracking-tight">{{ $equipment->name }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">ID: #EQP-{{ str_pad($equipment->id, 3, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-8 py-6">
                                <div class="flex items-center gap-2">
                                    <span class="font-black text-slate-700 italic">Rp {{ number_format($equipment->price, 0, ',', '.') }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase italic">/ Malam</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-2">
                                    <span class="font-black {{ $equipment->stock <= 5 ? 'text-rose-500' : 'text-slate-700' }}">
                                        {{ $equipment->stock }}
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase italic">Unit</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                @if($equipment->is_active)
                                    <span class="bg-emerald-100 text-emerald-600 px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest italic border border-emerald-200">Aktif</span>
                                @else
                                    <span class="bg-slate-100 text-slate-400 px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest italic border border-slate-200">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.equipments.edit', $equipment->id) }}" 
                                       class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 hover:bg-sky-500 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    
                                    {{-- Delete --}}
                                    <form action="{{ route('admin.equipments.destroy', $equipment->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus perlengkapan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 hover:bg-rose-500 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <i class="fas fa-box-open text-6xl mb-4"></i>
                                    <p class="font-black italic uppercase tracking-widest">Belum ada perlengkapan</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            @if($equipments->hasPages())
            <div class="px-8 py-6 bg-slate-50 border-t border-slate-100">
                {{ $equipments->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection