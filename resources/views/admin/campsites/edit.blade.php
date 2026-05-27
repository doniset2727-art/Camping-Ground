@extends('layouts.admin.app')

@section('content')
<div class="mb-10">
    <a href="{{ route('admin.campsites.index') }}" class="text-slate-400 hover:text-slate-900 font-bold text-xs uppercase tracking-widest flex items-center gap-2 mb-4 transition-all">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Batal Edit
    </a>
    <h3 class="text-2xl font-black italic uppercase tracking-tighter text-slate-900">Edit Area: {{ $campsite->name }}</h3>
</div>

<div class="max-w-4xl bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
    
    <form action="{{ route('admin.campsites.update', $campsite->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') 
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Nama Area --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Nama Area</label>
                <input type="text" name="name" value="{{ $campsite->name }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" required>
            </div>

            {{-- Harga --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Harga Per Malam</label>
                <input type="number" name="price_per_night" value="{{ (int)$campsite->price_per_night }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold text-emerald-600 italic focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" required>
            </div>

            {{-- Kapasitas --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Kapasitas (Orang)</label>
                <input type="number" name="capacity" value="{{ $campsite->capacity }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" required>
            </div>

            {{-- REVISI: SINKRONISASI KATEGORI --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Kategori Area</label>
                <div class="relative">
                    <select name="category" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold appearance-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" required>
                        <option value="Regular Camp" {{ $campsite->category == 'Regular Camp' ? 'selected' : '' }}>Regular Camp (Lahan Saja)</option>
                        <option value="Glamping" {{ $campsite->category == 'Glamping' ? 'selected' : '' }}>Glamping (Fasilitas Lengkap)</option>
                        {{-- Opsi Sinkron: Explore Slots --}}
                        <option value="Explore Slots" {{ $campsite->category == 'Explore Slots' ? 'selected' : '' }}>Explore Slots (Hidden Gem)</option>
                    </select>
                    <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Foto Sekarang & Input Baru --}}
            <div class="md:col-span-2 flex flex-col gap-4">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Manajemen Foto</label>
                <div class="flex flex-col md:flex-row items-center gap-8 p-8 bg-slate-50 rounded-[2.5rem] border border-slate-100">
                    <div class="flex flex-col items-center gap-2">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Foto Saat Ini</p>
                        <div class="w-32 h-32 rounded-3xl overflow-hidden border-4 border-white shadow-xl">
                            <img src="{{ asset('uploads/campsites/' . $campsite->image) }}" class="w-full h-full object-cover">
                        </div>
                    </div>
                    
                    <div class="flex-1 w-full">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-3">Ganti Foto (Opsional)</p>
                        <input type="file" name="image" id="imageInput" class="block w-full text-xs font-bold text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-all">
                        <p class="mt-2 text-[9px] text-slate-400 italic">*Biarkan kosong jika tidak ingin mengganti foto utama</p>
                        <p id="fileName" class="mt-2 text-[10px] font-bold text-emerald-600 uppercase tracking-tighter hidden italic"></p>
                    </div>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="flex flex-col gap-2 md:col-span-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Deskripsi</label>
                <textarea name="description" rows="5" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all">{{ $campsite->description }}</textarea>
            </div>
        </div>

        <button type="submit" class="w-full mt-10 bg-slate-900 hover:bg-emerald-600 text-white py-6 rounded-[2rem] font-black uppercase tracking-[0.2em] shadow-2xl shadow-slate-200 transition-all hover:-translate-y-1 active:scale-95">
            Simpan Perubahan Data
        </button>
    </form>
</div>

<script>
    document.getElementById('imageInput').onchange = function () {
        if (this.files && this.files[0]) {
            const fileName = this.files[0].name;
            const nameDisplay = document.getElementById('fileName');
            nameDisplay.innerText = "File Baru Terpilih: " + fileName;
            nameDisplay.classList.remove('hidden');
        }
    };
</script>
@endsection