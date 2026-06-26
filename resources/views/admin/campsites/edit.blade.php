@extends('layouts.admin.app')

@section('title', 'Edit Area: ' . $campsite->name . ' - Skyline Grounds')

@section('content')
<div class="mb-10">
    <a href="{{ route('admin.campsites.index') }}" class="text-slate-400 hover:text-slate-900 font-bold text-xs uppercase tracking-widest flex items-center gap-2 mb-4 transition-all no-underline">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Batal Edit
    </a>
    <h3 class="text-2xl font-black italic uppercase tracking-tighter text-slate-900">Edit Area: {{ $campsite->name }}</h3>
</div>

<div class="max-w-4xl bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
    
    @if ($errors->any())
        <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-5 rounded-r-2xl mb-8 text-sm font-bold animate-in fade-in slide-in-from-top-4">
            <p class="uppercase tracking-wider mb-2 font-black"><i class="fas fa-exclamation-triangle mr-2"></i> Gagal Memperbarui Data:</p>
            <ul class="list-disc pl-5 space-y-1 text-xs font-semibold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.campsites.update', $campsite->id) }}" method="POST" enctype="multipart/form-data" id="editCampsiteForm">
        @csrf
        @method('PUT') 
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Nama Area --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Nama Area</label>
                <input type="text" name="name" value="{{ old('name', $campsite->name) }}" class="w-full px-5 py-4 bg-slate-50 border @error('name') border-rose-500 @else border-slate-100 @enderror rounded-2xl font-bold outline-none focus:border-emerald-500 transition-all text-slate-700" required>
                @error('name')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Kategori Area --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Kategori Area</label>
                <div class="relative">
                    @php $currentCategory = old('category', $campsite->category); @endphp
                    <select name="category" id="categorySelect" class="w-full px-5 py-4 bg-slate-50 border @error('category') border-rose-500 @else border-slate-100 @enderror rounded-2xl font-bold appearance-none outline-none focus:border-emerald-500 transition-all text-slate-700 cursor-pointer" required>
                        <option value="Regular Camp" {{ $currentCategory === 'Regular Camp' ? 'selected' : '' }}>Regular Camp</option>
                        <option value="Glamping Luxe" {{ $currentCategory === 'Glamping Luxe' ? 'selected' : '' }}>Glamping Luxe</option>
                        <option value="Explore Slots" {{ $currentCategory === 'Explore Slots' ? 'selected' : '' }}>Explore Slots</option>
                        <option value="Open Space" {{ $currentCategory === 'Open Space' ? 'selected' : '' }}>Open Space</option>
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

            {{-- Harga Area (Per Malam) --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Harga Sewa Area (Per Malam)</label>
                <input type="number" name="price_per_night" value="{{ old('price_per_night', (int)$campsite->price_per_night) }}" class="w-full px-5 py-4 bg-slate-50 border @error('price_per_night') border-rose-500 @else border-slate-100 @enderror rounded-2xl font-black text-emerald-600 italic outline-none focus:border-emerald-500 transition-all" required>
                @error('price_per_night')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Harga Tiket Masuk --}}
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Harga Tiket Masuk (Per Orang)</label>
                <input type="number" name="ticket_price" id="ticketPriceInput" value="{{ old('ticket_price', (int)$campsite->ticket_price) }}" class="w-full px-5 py-4 bg-slate-50 border @error('ticket_price') border-rose-500 @else border-slate-100 @enderror rounded-2xl font-black text-sky-600 italic outline-none focus:border-sky-500 transition-all" required>
                <p id="ticketHint" class="text-[9px] font-medium text-slate-400 italic px-2 mt-1 transition-all"></p>
                @error('ticket_price')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Kapasitas --}}
            <div class="flex flex-col gap-2 md:col-span-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Kapasitas Maksimal</label>
                <input type="number" name="capacity" value="{{ old('capacity', $campsite->capacity) }}" class="w-full px-5 py-4 bg-slate-50 border @error('capacity') border-rose-500 @else border-slate-100 @enderror rounded-2xl font-bold outline-none focus:border-emerald-500 transition-all text-slate-700" required>
                <p id="capacityHint" class="text-[9px] font-medium text-slate-400 italic px-2 mt-1 transition-all"></p>
                @error('capacity')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Foto Sekarang & Input Baru --}}
            <div class="md:col-span-2 flex flex-col gap-4 mt-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Manajemen Foto Area</label>
                <div class="flex flex-col md:flex-row items-center gap-8 p-8 bg-slate-50 border @error('image') border-rose-500 bg-rose-50/30 @else border-slate-100 @enderror rounded-[2.5rem]">
                    
                    <div class="flex flex-col items-center gap-2 flex-shrink-0">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest" id="previewLabel">Foto Saat Ini</p>
                        <div class="w-32 h-32 rounded-3xl overflow-hidden border-4 border-white shadow-xl bg-slate-200">
                            @if($campsite->image)
                                @php
                                    $fallbackImg = 'https://images.unsplash.com/photo-1504280390467-3335b40d750d?auto=format&fit=crop&w=400&q=80';
                                    if(str_contains(strtolower($campsite->category), 'glamping')) {
                                        $fallbackImg = 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=400&q=80';
                                    } elseif(str_contains(strtolower($campsite->category), 'regular')) {
                                        $fallbackImg = 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=400&q=80';
                                    } elseif(str_contains(strtolower($campsite->category), 'open space')) {
                                        $fallbackImg = 'https://images.unsplash.com/photo-1445307399722-b9e07fb8d356?auto=format&fit=crop&w=400&q=80';
                                    }
                                @endphp
                                <img id="currentImagePreview" 
                                     src="{{ asset('uploads/campsites/' . $campsite->image) }}" 
                                     onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                                     class="w-full h-full object-cover object-center">
                            @else
                                <div id="currentImagePreviewFallback" class="w-full h-full flex items-center justify-center text-slate-400">
                                    <i class="fas fa-image text-2xl"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex-1 w-full">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-3">Ganti Foto Pendukung (Opsional)</p>
                        <input type="file" name="image" id="imageInput" accept="image/*" class="block w-full text-xs font-bold text-slate-400 file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-all cursor-pointer">
                        <p class="mt-2 text-[9px] text-slate-400 font-medium italic">*Biarkan kosong jika tidak ingin mengganti gambar utama</p>
                        <p id="fileName" class="mt-3 text-[11px] font-black text-emerald-600 uppercase tracking-wider hidden italic bg-emerald-50 px-4 py-2 rounded-full border border-emerald-100 shadow-sm inline-block animate-in fade-in zoom-in-95"></p>
                    </div>
                </div>
                @error('image')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="flex flex-col gap-2 md:col-span-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-2">Deskripsi Lengkap</label>
                <textarea name="description" rows="5" class="w-full px-5 py-4 bg-slate-50 border @error('description') border-rose-500 @else border-slate-100 @enderror rounded-2xl font-bold outline-none focus:border-emerald-500 transition-all text-slate-700" placeholder="Masukkan deskripsi area kemping...">{{ old('description', $campsite->description) }}</textarea>
                @error('description')
                    <span class="text-rose-500 text-xs font-bold px-2 mt-1 block"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</span>
                @enderror
            </div>
        </div>

        <button type="submit" id="btnUpdate" class="w-full mt-10 bg-slate-900 hover:bg-emerald-600 text-white py-6 rounded-[2rem] font-black uppercase tracking-[0.2em] shadow-2xl shadow-slate-200 transition-all active:scale-95 border-none cursor-pointer flex items-center justify-center gap-2">
            <i class="fas fa-save"></i> Simpan Perubahan Data
        </button>
    </form>
</div>

<script>
    // 1. Dynamic Hint & Smart Lock
    const categorySelect = document.getElementById('categorySelect');
    const capacityHint = document.getElementById('capacityHint');
    const ticketPriceInput = document.getElementById('ticketPriceInput');
    const ticketHint = document.getElementById('ticketHint');

    function updateFormLogic() {
        if(categorySelect.value === 'Open Space') {
            capacityHint.innerText = '*Untuk Open Space, isi dengan jumlah KAVLING/LAHAN yang tersedia.';
            capacityHint.className = 'text-[9px] font-medium text-sky-500 italic px-2 mt-1 transition-all';
            
            ticketPriceInput.readOnly = false;
            ticketPriceInput.classList.remove('bg-slate-200', 'cursor-not-allowed', 'text-slate-400');
            ticketPriceInput.classList.add('bg-slate-50', 'text-sky-600');
            ticketHint.innerText = '*Wajib diisi. Ini adalah harga tiket masuk per orang.';
            ticketHint.className = 'text-[9px] font-medium text-sky-500 italic px-2 mt-1 transition-all';
        } else {
            capacityHint.innerText = '*Isi dengan batas maksimal orang di dalam SATU tenda/kavling privat.';
            capacityHint.className = 'text-[9px] font-medium text-slate-400 italic px-2 mt-1 transition-all';
            
            ticketPriceInput.value = 0;
            ticketPriceInput.readOnly = true;
            ticketPriceInput.classList.remove('bg-slate-50', 'text-sky-600');
            ticketPriceInput.classList.add('bg-slate-200', 'cursor-not-allowed', 'text-slate-400');
            ticketHint.innerText = '*Area privat tidak dikenakan tiket per orang (Otomatis Rp 0).';
            ticketHint.className = 'text-[9px] font-medium text-slate-400 italic px-2 mt-1 transition-all';
        }
    }

    updateFormLogic();
    categorySelect.addEventListener('change', updateFormLogic);

    // 2. Real-Time Live Image Preview
    document.getElementById('imageInput').onchange = function (event) {
        const [file] = this.files;
        if (file) {
            const nameDisplay = document.getElementById('fileName');
            nameDisplay.innerHTML = '<i class="fas fa-file-image mr-1"></i> Disiapkan: ' + file.name;
            nameDisplay.classList.remove('hidden');

            const previewImage = document.getElementById('currentImagePreview');
            const previewLabel = document.getElementById('previewLabel');
            const fallbackIcon = document.getElementById('currentImagePreviewFallback');

            if(previewImage) {
                previewImage.src = URL.createObjectURL(file);
                previewImage.onerror = null; 
            } else if (fallbackIcon) {
                const newImg = document.createElement('img');
                newImg.src = URL.createObjectURL(file);
                newImg.id = 'currentImagePreview';
                newImg.className = 'w-full h-full object-cover object-center';
                fallbackIcon.parentNode.replaceChild(newImg, fallbackIcon);
            }

            previewLabel.innerText = "Preview File Baru";
            previewLabel.classList.remove('text-slate-400');
            previewLabel.classList.add('text-emerald-500');
        }
    };

    // 3. UX Protection
    document.getElementById('editCampsiteForm').addEventListener('submit', function(e) {
        if (this.checkValidity()) {
            const btn = document.getElementById('btnUpdate');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner animate-spin mr-2"></i> Menyimpan...';
            btn.classList.remove('bg-slate-900', 'hover:bg-emerald-600');
            btn.classList.add('bg-slate-400', 'cursor-not-allowed', 'pointer-events-none');
        }
    });
</script>
@endsection