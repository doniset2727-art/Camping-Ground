@extends('layouts.admin.app')

@section('content')
<div class="mb-10">
    <a href="{{ route('admin.campsites.index') }}" class="text-slate-400 hover:text-slate-900 font-bold text-xs uppercase tracking-widest flex items-center gap-2 mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        Batal Edit
    </a>
    <h3 class="text-2xl font-black italic uppercase tracking-tighter text-slate-900">Edit Area: {{ $campsite->name }}</h3>
</div>

<div class="max-w-4xl bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
    <form action="{{ route('admin.campsites.update', $campsite->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- PENTING: Gunakan method PUT untuk update --}}
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Nama Area</label>
                <input type="text" name="name" value="{{ $campsite->name }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold" required>
            </div>

            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Harga Per Malam</label>
                <input type="number" name="price_per_night" value="{{ (int)$campsite->price_per_night }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold text-emerald-600 italic" required>
            </div>

            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Kapasitas</label>
                <input type="number" name="capacity" value="{{ $campsite->capacity }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold" required>
            </div>

            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Kategori</label>
                <select name="category" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold appearance-none">
                    <option value="River Side" {{ $campsite->category == 'River Side' ? 'selected' : '' }}>River Side</option>
                    <option value="Forest Area" {{ $campsite->category == 'Forest Area' ? 'selected' : '' }}>Forest Area</option>
                    <option value="Mountain View" {{ $campsite->category == 'Mountain View' ? 'selected' : '' }}>Mountain View</option>
                </select>
            </div>

            {{-- Foto Sekarang --}}
            <div class="md:col-span-2 flex flex-col gap-4">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Foto Saat Ini</label>
                <div class="w-40 h-40 rounded-3xl overflow-hidden border-4 border-white shadow-lg">
                    <img src="{{ asset('uploads/campsites/' . $campsite->image) }}" class="w-full h-full object-cover">
                </div>
                <input type="file" name="image" class="mt-2 text-xs font-bold text-slate-400">
                <p class="text-[9px] text-slate-400 italic">*Kosongkan jika tidak ingin mengganti foto</p>
            </div>

            <div class="flex flex-col gap-2 md:col-span-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Deskripsi</label>
                <textarea name="description" rows="5" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold">{{ $campsite->description }}</textarea>
            </div>
        </div>

        <button type="submit" class="w-full mt-10 bg-slate-900 hover:bg-black text-white py-6 rounded-[2rem] font-black uppercase tracking-[0.2em] transition-all">
            Simpan Perubahan Data
        </button>
    </form>
</div>
@endsection