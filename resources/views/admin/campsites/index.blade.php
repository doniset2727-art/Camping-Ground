@extends('layouts.admin.app')

@section('title', 'Kelola Area Camping - Skyline Grounds')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
    <div>
        <h3 class="text-2xl font-black italic uppercase tracking-tighter text-slate-900">Kelola Area Camping</h3>
        <p class="text-sm text-slate-500 font-medium">Atur daftar lokasi, kategori pengalaman, tarif sewa, dan kapasitas area camp <span class="text-emerald-600 font-bold">Skyline Grounds</span>.</p>
    </div>
    <a href="{{ route('admin.campsites.create') }}" class="group bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-emerald-600/20 transition-all flex items-center gap-2 border-none no-underline">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Area Baru
    </a>
</div>

{{-- NOTIFIKASI GLOBAL (SUKSES & ERROR) --}}
@if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 shadow-sm">
        <div class="p-1.5 bg-emerald-500 text-white rounded-lg text-xs">
            <i class="fas fa-check-circle"></i>
        </div>
        <span class="font-bold text-sm">{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-800 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 shadow-sm">
        <div class="p-1.5 bg-rose-500 text-white rounded-lg text-xs">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <span class="font-bold text-sm">{{ session('error') }}</span>
    </div>
@endif

<div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5">Area & Foto</th>
                    <th class="px-8 py-5 text-center">Kategori Slot</th>
                    <th class="px-8 py-5">Kapasitas</th>
                    <th class="px-8 py-5">Tarif Sewa & Tiket</th>
                    <th class="px-8 py-5 text-right">Aksi Manajemen</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 text-sm">
                @forelse($campsites as $site)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    
                    {{-- AREA & FOTO THUMBNAIL --}}
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 shadow-sm flex-shrink-0">
                                @if($site->image)
                                    @php
                                        $catLower = strtolower($site->category ?? '');
                                        $fallbackImg = 'https://images.unsplash.com/photo-1504280390467-3335b40d750d?auto=format&fit=crop&w=200&q=80';
                                        
                                        if (str_contains($catLower, 'glamping')) {
                                            $fallbackImg = 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=200&q=80';
                                        } elseif (str_contains($catLower, 'regular')) {
                                            $fallbackImg = 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=200&q=80';
                                        } elseif (str_contains($catLower, 'open space')) {
                                            $fallbackImg = 'https://images.unsplash.com/photo-1445307399722-b9e07fb8d356?auto=format&fit=crop&w=200&q=80';
                                        }
                                    @endphp
                                    <img src="{{ asset('uploads/campsites/' . $site->image) }}" 
                                         onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" 
                                         alt="{{ $site->name }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <i class="fas fa-image text-xl"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="flex flex-col">
                                <span class="font-bold text-slate-900 group-hover:text-emerald-600 transition-colors text-base">{{ $site->name }}</span>
                                <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider mt-0.5">ID: #CP-{{ $site->id }}</span>
                            </div>
                        </div>
                    </td>

                    {{-- KATEGORI SLOT DINAMIS --}}
                    <td class="px-8 py-6 text-center">
                        @php
                            $cat = strtolower($site->category ?? '');
                            $badge = match($cat) {
                                'glamping luxe' => 'bg-purple-50 text-purple-600 border border-purple-200',
                                'explore slots' => 'bg-amber-50 text-amber-600 border border-amber-200',
                                'open space'    => 'bg-sky-50 text-sky-600 border border-sky-200',
                                default         => 'bg-emerald-50 text-emerald-600 border border-emerald-200',
                            };
                        @endphp
                        <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider {{ $badge }}">
                            {{ $site->category ?? 'General Slot' }}
                        </span>
                    </td>

                    {{-- KAPASITAS DENGAN LOGIKA TERBARU (LAHAN VS ORANG) --}}
                    <td class="px-8 py-6">
                        <div class="flex flex-col text-slate-600 font-bold">
                            <div class="flex items-center gap-2">
                                @if($site->category == 'Open Space')
                                    <i class="fas fa-campground text-sky-400 text-sm"></i>
                                    <span>{{ $site->capacity }} Area</span>
                                @else
                                    <i class="fas fa-users text-slate-400 text-sm"></i>
                                    <span>{{ $site->capacity }} Orang</span>
                                @endif
                            </div>
                            <span class="text-[9px] text-slate-400 font-normal uppercase tracking-widest mt-1 ml-6">
                                {{ $site->category == 'Open Space' ? 'Kavling Tersedia' : 'Maksimal / Tenda' }}
                            </span>
                        </div>
                    </td>

                    {{-- HARGA & TIKET DINAMIS --}}
                    <td class="px-8 py-6">
                        <div class="flex flex-col gap-1.5">
                            {{-- Harga Area (Selalu Muncul) --}}
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded text-[9px] font-black uppercase tracking-wider border border-emerald-100">Lahan</span>
                                <span class="font-black text-slate-700 italic text-sm">
                                    Rp {{ number_format($site->price_per_night ?? 0, 0, ',', '.') }} <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest not-italic">/ Malam</span>
                                </span>
                            </div>
                            
                            {{-- Harga Tiket (Hanya Muncul Jika Open Space) --}}
                            @if($site->category == 'Open Space')
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 bg-sky-50 text-sky-600 rounded text-[9px] font-black uppercase tracking-wider border border-sky-100">Tiket</span>
                                <span class="font-black text-slate-700 italic text-sm">
                                    Rp {{ number_format($site->ticket_price ?? 0, 0, ',', '.') }} <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest not-italic">/ Orang</span>
                                </span>
                            </div>
                            @endif
                        </div>
                    </td>

                    {{-- TOMBOL AKSI MANAJEMEN --}}
                    <td class="px-8 py-6 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <a href="{{ route('admin.campsites.edit', $site->id) }}" class="p-2.5 bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white rounded-xl transition-all shadow-sm shadow-amber-100" title="Edit Data Area">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            
                            <form action="{{ route('admin.campsites.destroy', $site->id) }}" method="POST" class="m-0 p-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus area {{ addslashes($site->name) }} secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2.5 bg-red-50 text-red-600 hover:bg-red-500 hover:text-white rounded-xl transition-all shadow-sm shadow-red-100 border-none cursor-pointer" title="Hapus Area">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="bg-slate-100 p-4 rounded-full mb-4 text-slate-300">
                                <i class="fas fa-campground text-2xl"></i>
                            </div>
                            <p class="font-bold text-slate-400">Belum ada area camping yang terdaftar di database.</p>
                            <p class="text-xs text-slate-400 uppercase tracking-widest mt-2">Mulai kelola bisnis dengan menambah area baru!</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($campsites, 'hasPages') && $campsites->hasPages())
        <div class="p-6 bg-slate-50/50 border-t border-slate-50">
            {{ $campsites->links() }}
        </div>
    @endif
</div>
@endsection