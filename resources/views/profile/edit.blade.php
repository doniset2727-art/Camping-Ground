@extends('layouts.user.user')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    /* Styling Custom Select2 agar serasi dengan DaisyUI */
    .select2-container--default .select2-selection--single {
        height: 3.5rem !important;
        border-radius: 1rem !important;
        border: 1px solid #e5e7eb !important;
        display: flex;
        align-items: center;
        padding-left: 0.5rem;
    }
    .select2-container--default .select2-selection__arrow {
        height: 3.5rem !important;
    }
    .select2-dropdown {
        border-radius: 1rem !important;
        border: 1px solid #e5e7eb !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        z-index: 9999;
    }
</style>

<div class="min-h-screen bg-gray-50 py-12 px-4">
    <div class="max-w-4xl mx-auto bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-gray-100">
        
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="p-8 pb-4 flex flex-col items-center bg-gradient-to-b from-success/10 to-white">
                <div class="relative group">
                    <img id="preview" src="{{ $user->avatar ? asset('uploads/avatars/'.$user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}" 
                         class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-xl">
                    <label class="absolute bottom-0 right-0 bg-success p-2.5 rounded-full cursor-pointer hover:scale-110 transition-all shadow-lg text-white border-2 border-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        <input type="file" name="avatar" class="hidden" onchange="previewImage(event)">
                    </label>
                </div>
                <h1 class="text-3xl font-black mt-4 italic tracking-tighter text-neutral">My <span class="text-success">Camping Profile.</span></h1>
            </div>

            <div class="p-10 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[10px] font-black text-gray-400 z-10 tracking-widest">FIRST NAME</span>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" class="input input-bordered w-full h-14 rounded-2xl focus:outline-success border-gray-200">
                    </div>
                    <div class="relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[10px] font-black text-gray-400 z-10 tracking-widest">LAST NAME</span>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="input input-bordered w-full h-14 rounded-2xl focus:outline-success border-gray-200">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[10px] font-black text-gray-400 z-10 tracking-widest">EMAIL ADDRESS</span>
                        <input type="email" value="{{ $user->email }}" class="input input-bordered w-full h-14 rounded-2xl bg-gray-50 opacity-60 cursor-not-allowed" readonly>
                    </div>
                    <div class="relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[10px] font-black text-gray-400 z-10 tracking-widest">PHONE NUMBER</span>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input input-bordered w-full h-14 rounded-2xl focus:outline-success border-gray-200">
                    </div>
                </div>

                <div class="relative">
                    <span class="absolute -top-2 left-4 bg-white px-2 text-[10px] font-black text-gray-400 z-10 tracking-widest">STREET ADDRESS</span>
                    <textarea name="address" rows="2" class="textarea textarea-bordered w-full rounded-2xl focus:outline-success border-gray-200 pt-4">{{ old('address', $user->address) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[10px] font-black text-gray-400 z-10 tracking-widest">COUNTRY</span>
                        <select name="country" id="select-country" class="w-full">
                            @if($user->country)
                                <option value="{{ $user->country }}" selected>{{ $user->country }}</option>
                            @endif
                            <option value="Indonesia">Indonesia</option>
                            <option value="Malaysia">Malaysia</option>
                            <option value="Singapore">Singapore</option>
                            <option value="United States">United States</option>
                            <option value="Japan">Japan</option>
                        </select>
                    </div>
                    <div class="relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[10px] font-black text-gray-400 z-10 tracking-widest">CITY / STATE</span>
                        <select name="city" id="select-city" class="w-full">
                            @if($user->city)
                                <option value="{{ $user->city }}" selected>{{ $user->city }}</option>
                            @endif
                            <option value="Bekasi">Bekasi</option>
                            <option value="Jakarta">Jakarta</option>
                            <option value="Bandung">Bandung</option>
                            <option value="Surabaya">Surabaya</option>
                        </select>
                    </div>
                </div>

                <div class="pt-6 border-t border-dashed border-gray-200">
                    <h3 class="text-xs font-black italic text-neutral mb-6 uppercase tracking-widest">Security <span class="text-error">Update.</span></h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="relative flex items-center">
                            <span class="absolute -top-2 left-4 bg-white px-2 text-[10px] font-black text-gray-400 z-10 tracking-widest">NEW PASSWORD</span>
                            <input type="password" id="p1" name="password" class="input input-bordered w-full h-14 rounded-2xl focus:outline-success pr-12">
                            <button type="button" onclick="togglePass('p1')" class="absolute right-4 text-gray-400 hover:text-success z-20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        <div class="relative flex items-center">
                            <span class="absolute -top-2 left-4 bg-white px-2 text-[10px] font-black text-gray-400 z-10 tracking-widest">CONFIRM PASSWORD</span>
                            <input type="password" id="p2" name="password_confirmation" class="input input-bordered w-full h-14 rounded-2xl focus:outline-success pr-12">
                            <button type="button" onclick="togglePass('p2')" class="absolute right-4 text-gray-400 hover:text-success z-20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-block rounded-2xl h-14 text-white font-black shadow-lg border-none hover:scale-[1.01] transition-all mt-4">
                    UPDATE MY PROFILE
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        // 1. Inisialisasi Select2 untuk Negara
        $('#select-country').select2({
            placeholder: "Pilih Negara...",
            allowClear: true,
            // Kita pakai list manual dulu biar PASTI MUNCUL & CEPAT
            data: [
                { id: 'Indonesia', text: 'Indonesia' },
                { id: 'Malaysia', text: 'Malaysia' },
                { id: 'Singapore', text: 'Singapore' },
                { id: 'Japan', text: 'Japan' },
                { id: 'United States', text: 'United States' },
                { id: 'Germany', text: 'Germany' },
                { id: 'Australia', text: 'Australia' }
            ]
        });
    

    $('#select-city').select2({
            placeholder: "Ketik atau Pilih Kota...",
            tags: true, // User bisa ngetik manual kalau gak ada di list
            allowClear: true,
            data: [
                { id: 'Bekasi', text: 'Bekasi' },
                { id: 'Jakarta', text: 'Jakarta' },
                { id: 'Bandung', text: 'Bandung' },
                { id: 'Surabaya', text: 'Surabaya' }
            ]
        });
    });

    // Preview Foto
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            document.getElementById('preview').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    // Show/Hide Password
    function togglePass(id) {
        const el = document.getElementById(id);
        el.type = el.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection