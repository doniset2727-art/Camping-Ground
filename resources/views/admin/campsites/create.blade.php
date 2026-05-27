@extends('layouts.admin.app')

@section('content')
<div class="mb-10">
    <a href="{{ route('admin.campsites.index') }}" class="text-slate-400 hover:text-slate-900 font-bold text-xs uppercase tracking-widest flex items-center gap-2 mb-4 transition-all">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar
    </a>
    <h3 class="text-2xl font-black italic uppercase tracking-tighter text-slate-900">Tambah Area Camping Baru</h3>
</div>

<div class="max-w-4xl bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
    
    @if ($errors->any())
        <div class="bg-red-100 text-red-600 p-4 rounded-2xl mb-5">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('admin.campsites.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            {{-- Nama Area --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Nama Area</label>
                <input type="text" name="name" placeholder="Contoh: The Whispering River (Slot A)" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all font-bold text-slate-700" required>
            </div>

            {{-- Harga --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Harga Per Malam (Rp)</label>
                <input type="number" name="price_per_night" placeholder="350000" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all font-bold text-emerald-600 italic" required>
            </div>

            {{-- Kapasitas --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Kapasitas (Orang)</label>
                <input type="number" name="capacity" placeholder="4" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all font-bold text-slate-700" required>
            </div>

            {{-- REVISI: SINKRONISASI KATEGORI --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Kategori Area</label>
                <div class="relative">
                    <select name="category" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all font-bold text-slate-700 appearance-none" required>
                        <option value="" disabled selected>Pilih Kategori</option>
                        <option value="Regular Camp">Regular Camp (Lahan Saja)</option>
                        <option value="Glamping">Glamping (Fasilitas Lengkap)</option>
                        <option value="Explore Slots">Explore Slots (Hidden Gem)</option>
                    </select>
                    <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Upload Foto --}}
            <div class="flex flex-col gap-2 md:col-span-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2 text-center">Foto Utama Area</label>
                <div class="w-full p-10 border-2 border-dashed border-slate-200 rounded-[2.5rem] bg-slate-50 flex flex-col items-center justify-center gap-4 hover:border-emerald-500 transition-all group">
                    <input type="file" name="image" class="hidden" id="imageInput" accept="image/*" required>
                    <label for="imageInput" class="cursor-pointer flex flex-col items-center gap-4">
                        <div class="p-5 bg-white rounded-2xl shadow-sm text-slate-300 group-hover:text-emerald-500 group-hover:scale-110 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="text-center">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Klik untuk Upload Foto</p>
                            <p class="text-[10px] text-slate-300">Format: JPG, PNG, JPEG (Max. 2MB)</p>
                        </div>
                    </label>
                    <p id="fileName" class="text-[10px] font-bold text-emerald-600 uppercase tracking-tighter hidden italic"></p>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="flex flex-col gap-2 md:col-span-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Deskripsi Lengkap</label>
                <textarea name="description" rows="5" placeholder="Berikan penjelasan mendalam mengenai fasilitas, keunggulan, dan suasana di area ini..." class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all font-bold text-slate-700"></textarea>
            </div>
        </div>

        <button type="submit" class="w-full mt-10 bg-emerald-600 hover:bg-emerald-700 text-white py-6 rounded-[2rem] font-black uppercase tracking-[0.2em] shadow-2xl shadow-emerald-200 transition-all hover:-translate-y-1 active:scale-95">
            Simpan & Publish Area
        </button>
    </form>
</div>

<script>
    document.getElementById('imageInput').onchange = function () {
        const fileName = this.files[0].name;
        const nameDisplay = document.getElementById('fileName');
        nameDisplay.innerText = "File Terpilih: " + fileName;
        nameDisplay.classList.remove('hidden');
    };
</script>
@endsection