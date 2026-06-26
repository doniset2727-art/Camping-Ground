@extends('layouts.admin.app') {{-- Sesuaikan dengan nama layout admin kamu --}}

@section('title', 'Edit Perlengkapan - Admin Skyline Grounds')

@section('content')
<div class="p-6 md:p-10 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto">
        
        {{-- Header & Navigasi Kembali --}}
        <div class="flex items-center justify-between mb-10">
            <div>
                <a href="{{ route('admin.equipments.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-emerald-500 text-[10px] font-black uppercase tracking-widest italic mb-2 transition-colors">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
                <h1 class="text-3xl font-black text-slate-900 italic uppercase tracking-tighter">
                    Edit <span class="text-emerald-500">Alat.</span>
                </h1>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 p-8 md:p-10">
            {{-- TAMBAHAN WAJIB: enctype="multipart/form-data" --}}
            <form action="{{ route('admin.equipments.update', $equipment->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT') {{-- SANGAT PENTING: Laravel membutuhkan ini untuk rute Update/Resource --}}

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Nama Alat --}}
                    <div class="space-y-3 md:col-span-2">
                        <label for="name" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-2">Nama Perlengkapan <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $equipment->name) }}" 
                               class="w-full bg-slate-50 border @error('name') border-rose-500 @else border-slate-200 @enderror rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500 focus:bg-white transition-all" 
                               placeholder="Contoh: Tenda Dome Kapasitas 4 Orang" required>
                        @error('name')
                            <p class="text-[10px] font-bold text-rose-500 ml-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Harga Sewa --}}
                    <div class="space-y-3">
                        <label for="price" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-2">Harga Sewa / Malam (Rp) <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-6 top-4 text-sm font-black text-slate-400 italic">Rp</span>
                            <input type="number" name="price" id="price" min="0" value="{{ old('price', (int)$equipment->price) }}" 
                                class="w-full bg-slate-50 border @error('price') border-rose-500 @else border-slate-200 @enderror rounded-2xl pl-14 pr-24 py-4 text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500 focus:bg-white transition-all" 
                                placeholder="50000" required>
                            <span class="absolute right-6 top-4 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">/ Malam</span>
                        </div>
                        @error('price')
                            <p class="text-[10px] font-bold text-rose-500 ml-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Stok --}}
                    <div class="space-y-3">
                        <label for="stock" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-2">Jumlah Stok <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="number" name="stock" id="stock" min="0" value="{{ old('stock', $equipment->stock) }}" 
                                   class="w-full bg-slate-50 border @error('stock') border-rose-500 @else border-slate-200 @enderror rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500 focus:bg-white transition-all" 
                                   placeholder="Contoh: 10" required>
                            <span class="absolute right-6 top-4 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Unit</span>
                        </div>
                        @error('stock')
                            <p class="text-[10px] font-bold text-rose-500 ml-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- BAGIAN: EDIT FOTO PERLENGKAPAN --}}
                    {{-- Diberi md:col-span-2 agar panjangnya selaras dengan field Nama Perlengkapan --}}
                    <div class="space-y-3 md:col-span-2">
                        <label for="image" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-2">Foto Perlengkapan (Opsional)</label>
                        <div class="relative">
                            <div id="dropzone" class="w-full bg-slate-50 border-2 border-dashed @error('image') border-rose-500 @else border-slate-200 @enderror rounded-2xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4 transition-all hover:bg-slate-100/50">
                                <div class="flex items-center gap-4 text-left">
                                    {{-- Jika ada foto lama, tampilkan fotonya langsung --}}
                                    <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-200 flex items-center justify-center text-slate-400 transition-all" id="icon-container">
                                        @if($equipment->image)
                                            <img src="{{ asset('storage/' . $equipment->image) }}" id="image-preview" class="w-full h-full object-cover">
                                        @else
                                            <i class="fas fa-camera text-base" id="upload-icon"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-xs font-black text-slate-700 uppercase tracking-tight" id="upload-text">
                                            {{ $equipment->image ? 'Ganti atau seret gambar baru di sini...' : 'Seret gambar ke sini atau klik untuk mengunggah...' }}
                                        </p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">Format: JPG, JPEG, PNG. Maksimal 2MB.</p>
                                    </div>
                                </div>
                                <button type="button" onclick="document.getElementById('image').click()" class="bg-emerald-500 hover:bg-emerald-400 text-white px-5 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all shadow-md active:scale-95 border-none cursor-pointer whitespace-nowrap">
                                    Pilih Gambar
                                </button>
                            </div>
                            <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                        </div>
                        @error('image')
                            <p class="text-[10px] font-bold text-rose-500 ml-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi Opsional --}}
                    <div class="space-y-3 md:col-span-2">
                        <label for="description" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-2">Catatan / Deskripsi (Opsional)</label>
                        <textarea name="description" id="description" rows="3" 
                                  class="w-full bg-slate-50 border @error('description') border-rose-500 @else border-slate-200 @enderror rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500 focus:bg-white transition-all" 
                                  placeholder="Tambahkan informasi spesifikasi alat di sini jika diperlukan...">{{ old('description', $equipment->description) }}</textarea>
                        @error('description')
                            <p class="text-[10px] font-bold text-rose-500 ml-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status Aktif Toggle --}}
                    <div class="md:col-span-2 p-6 rounded-2xl border border-slate-200 bg-slate-50 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-black text-slate-900 italic uppercase">Aktifkan untuk Disewakan</p>
                            <p class="text-[10px] text-slate-500 font-medium mt-1">Jika dimatikan, alat ini tidak akan muncul di form reservasi pengunjung.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            {{-- Pengecekan otomatis status is_active lama --}}
                            <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $equipment->is_active) ? 'checked' : '' }}>
                            <div class="w-14 h-7 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-500"></div>
                        </label>
                    </div>
                </div>

                <div class="pt-8 mt-4 border-t border-slate-100 flex justify-end gap-3">
                    <a href="{{ route('admin.equipments.index') }}" class="inline-flex items-center justify-center bg-slate-200 hover:bg-slate-300 text-slate-600 px-8 py-5 rounded-2xl font-black text-[11px] uppercase tracking-widest transition-all italic active:scale-95">
                        Batal
                    </a>
                    <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-10 py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.3em] shadow-xl shadow-emerald-500/20 transition-all italic active:scale-95 border-none cursor-pointer">
                        UPDATE PERLENGKAPAN
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT UNTUK LIVE PREVIEW FOTO --}}
<script>
    function previewImage(input) {
        const file = input.files[0];
        const textElement = document.getElementById('upload-text');
        const iconElement = document.getElementById('upload-icon');
        const container = document.getElementById('icon-container');
        
        if (file) {
            textElement.innerText = file.name;
            textElement.className = "text-xs font-black text-emerald-600 uppercase tracking-tight";
            
            const reader = new FileReader();
            reader.onload = function(e) {
                container.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover rounded-xl">`;
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection