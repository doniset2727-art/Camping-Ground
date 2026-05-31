@extends('layouts.admin.app')

@section('title', 'Tambah Area Camping Baru - Skyline Grounds')

@section('content')
<div class="mb-10">
    <a href="{{ route('admin.campsites.index') }}" class="text-slate-400 hover:text-slate-900 font-bold text-xs uppercase tracking-widest flex items-center gap-2 mb-4 transition-all no-underline">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar
    </a>
    <h3 class="text-2xl font-black italic uppercase tracking-tighter text-slate-900">Tambah Area Camping Baru</h3>
</div>

<div class="max-w-4xl bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
    
    {{-- ALERT VALIDATION ERROR MASSAL (Sebagai Summary) --}}
    @if ($errors->any())
        <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-5 rounded-r-2xl mb-8 text-sm font-bold animate-in fade-in slide-in-from-top-4">
            <p class="uppercase tracking-wider mb-2 font-black"><i class="fas fa-exclamation-triangle mr-2"></i> Gagal Menyimpan Data:</p>
            <ul class="list-disc pl-5 space-y-1 text-xs font-semibold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.campsites.store') }}" method="POST" enctype="multipart/form-data" id="createCampsiteForm">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            {{-- Nama Area --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Nama Area</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: The Whispering River (Slot A)" class="w-full px-5 py-4 bg-slate-50 border @error('name') border-rose-500 focus:ring-rose-500/25 focus:border-rose-500 @else border-slate-100 focus:ring-emerald-500/20 focus:border-emerald-500 @enderror rounded-2xl focus:outline-none focus:ring-2 transition-all font-bold text-slate-700" required>
                @error('name')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Harga --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Harga Per Malam (Rp)</label>
                <input type="number" name="price_per_night" value="{{ old('price_per_night') }}" placeholder="350000" class="w-full px-5 py-4 bg-slate-50 border @error('price_per_night') border-rose-500 focus:ring-rose-500/25 focus:border-rose-500 @else border-slate-100 focus:ring-emerald-500/20 focus:border-emerald-500 @enderror rounded-2xl focus:outline-none focus:ring-2 transition-all font-black text-emerald-600 italic" required>
                @error('price_per_night')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Kapasitas --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Kapasitas Maks (Orang)</label>
                <input type="number" name="capacity" value="{{ old('capacity') }}" placeholder="4" class="w-full px-5 py-4 bg-slate-50 border @error('capacity') border-rose-500 focus:ring-rose-500/25 focus:border-rose-500 @else border-slate-100 focus:ring-emerald-500/20 focus:border-emerald-500 @enderror rounded-2xl focus:outline-none focus:ring-2 transition-all font-bold text-slate-700" required>
                @error('capacity')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Kategori Area --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Kategori Area</label>
                <div class="relative">
                    <select name="category" class="w-full px-5 py-4 bg-slate-50 border @error('category') border-rose-500 focus:ring-rose-500/25 focus:border-rose-500 @else border-slate-100 focus:ring-emerald-500/20 focus:border-emerald-500 @enderror rounded-2xl focus:outline-none focus:ring-2 transition-all font-bold text-slate-700 appearance-none cursor-pointer" required>
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Pilih Kategori</option>
                        <option value="Skyline Slots" {{ old('category') === 'Skyline Slots' ? 'selected' : '' }}>Skyline Slots (Exclusive View)</option>
                        <option value="Explore Slots" {{ old('category') === 'Explore Slots' ? 'selected' : '' }}>Explore Slots (Hidden Gem)</option>
                    </select>
                    <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                @error('category')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Upload Foto Utama --}}
            <div class="flex flex-col gap-2 md:col-span-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2 text-center">Foto Utama Area</label>
                <div class="w-full p-8 border-2 border-dashed @error('image') border-rose-500 bg-rose-50/30 @else border-slate-200 bg-slate-50 @enderror rounded-[2.5rem] flex flex-col items-center justify-center gap-4 hover:border-emerald-500 transition-all group relative">
                    
                    <input type="file" name="image" class="hidden" id="imageInput" accept="image/*" required>
                    
                    {{-- Container Live Preview (Akan Terisi Otomatis via JS) --}}
                    <div id="imagePreviewContainer" class="hidden w-full max-w-xs aspect-video rounded-2xl overflow-hidden shadow-md border border-slate-200 relative mb-2">
                        <img id="imagePreview" src="#" alt="Preview" class="w-full h-full object-cover">
                    </div>

                    <label for="imageInput" class="cursor-pointer flex flex-col items-center gap-4" id="uploadLabelContainer">
                        <div class="p-5 bg-white rounded-2xl shadow-sm text-slate-300 group-hover:text-emerald-500 group-hover:scale-110 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="text-center">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1" id="uploadTextHint">Klik untuk Upload Foto</p>
                            <p class="text-[10px] text-slate-300 font-bold">Format: JPG, PNG, JPEG (Max. 2MB)</p>
                        </div>
                    </label>

                    <p id="fileName" class="text-[11px] font-black text-emerald-600 uppercase tracking-wider hidden italic bg-emerald-50 px-4 py-2 rounded-full border border-emerald-100 shadow-sm animate-in fade-in zoom-in-95"></p>
                </div>
                @error('image')
                    <span class="text-rose-500 text-xs font-bold text-center mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="flex flex-col gap-2 md:col-span-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Deskripsi Lengkap</label>
                <textarea name="description" rows="5" placeholder="Berikan penjelasan mendalam mengenai fasilitas, keunggulan, dan suasana di area ini..." class="w-full px-5 py-4 bg-slate-50 border @error('description') border-rose-500 focus:ring-rose-500/25 focus:border-rose-500 @else border-slate-100 focus:ring-emerald-500/20 focus:border-emerald-500 @enderror rounded-2xl focus:outline-none focus:ring-2 transition-all font-bold text-slate-700" required>{{ old('description') }}</textarea>
                @error('description')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>
        </div>

        <button type="submit" id="btnPublish" class="w-full mt-10 bg-emerald-600 hover:bg-emerald-700 text-white py-6 rounded-[2rem] font-black uppercase tracking-[0.2em] shadow-2xl shadow-emerald-600/20 transition-all hover:-translate-y-0.5 active:scale-95 border-none cursor-pointer flex items-center justify-center gap-2">
            <i class="fas fa-paper-plane"></i> Simpan & Publish Area
        </button>
    </form>
</div>

<script>
    // Real-Time Live Image Preview & File Name Handler
    document.getElementById('imageInput').onchange = function (event) {
        const [file] = this.files;
        if (file) {
            // 1. Tampilkan Teks Nama File
            const fileName = file.name;
            const nameDisplay = document.getElementById('fileName');
            nameDisplay.innerHTML = '<i class="fas fa-file-image mr-1"></i> Terpilih: ' + fileName;
            nameDisplay.classList.remove('hidden');

            // 2. Tampilkan Real Image Preview Rendering
            const previewContainer = document.getElementById('imagePreviewContainer');
            const previewImage = document.getElementById('imagePreview');
            const uploadTextHint = document.getElementById('uploadTextHint');
            
            previewImage.src = URL.createObjectURL(file);
            previewContainer.classList.remove('hidden');
            uploadTextHint.innerText = "Ganti Foto Utama"; // Ubah instruksi tulisan
        }
    };

    // Robust UX Protection: Cegah Double-Submit Form
    document.getElementById('createCampsiteForm').addEventListener('submit', function(e) {
        // Cek validitas form HTML5 sebelum mengunci tombol
        if (this.checkValidity()) {
            const btn = document.getElementById('btnPublish');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner animate-spin mr-2"></i> Memproses Data Ke Server...';
            btn.classList.remove('bg-emerald-600', 'hover:bg-emerald-700');
            btn.classList.add('bg-slate-400', 'cursor-not-allowed', 'pointer-events-none');
        }
    });
</script>
@endsection