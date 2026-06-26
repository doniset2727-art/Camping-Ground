@extends('layouts.user.user')

@section('title', 'My Camping Profile - Skyline Grounds.')

@section('content')
<style>
    /* CUSTOM SELECT2 PREMIUM - MODERN DESIGN MATCHES DAISYUI */
    .select2-container--default .select2-selection--single {
        height: 3.5rem !important;
        border-radius: 1rem !important;
        border: 1px solid #e2e8f0 !important;
        display: flex;
        align-items: center;
        padding-left: 0.75rem;
        background-color: #ffffff;
        transition: all 0.3s ease;
    }
    .select2-container--default .select2-selection--single:focus-within {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        font-weight: 600;
        font-size: 0.875rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 3.5rem !important;
        right: 10px !important;
    }
    .select2-dropdown {
        border-radius: 1.25rem !important;
        border: 1px solid #f1f5f9 !important;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        padding: 0.5rem;
        z-index: 9999;
        background-color: #ffffff;
    }
    .select2-results__option {
        border-radius: 0.75rem !important;
        padding: 0.625rem 0.75rem !important;
        font-size: 0.875rem;
        font-weight: 600;
        transition: background-color 0.2s;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #10b981 !important;
    }
</style>

<div class="min-h-screen bg-[#F8FAFC] pt-32 pb-20 px-4 md:px-8 flex items-center justify-center">
    <div class="max-w-3xl w-full bg-white rounded-[3rem] shadow-2xl shadow-slate-200/50 overflow-hidden border border-slate-100">
        
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf
            @method('PUT')
            
            {{-- HEADER PROFILE AREA --}}
            <div class="p-10 pb-6 flex flex-col items-center bg-gradient-to-b from-emerald-50 via-emerald-50/20 to-white relative text-center">
                
                {{-- ALERT PESAN SUKSES DARI CONTROLLER --}}
                @if(session('success'))
                    <div class="absolute top-4 left-1/2 -translate-x-1/2 w-[90%] max-w-md bg-emerald-500 text-white px-4 py-3 rounded-2xl shadow-xl shadow-emerald-200/50 flex items-center gap-3 animate-[bounce_1s_ease-in-out]">
                        <i class="fas fa-check-circle text-xl"></i>
                        <p class="text-xs font-black tracking-wide">{{ session('success') }}</p>
                    </div>
                @endif

                {{-- DISPLAY FOTO DENGAN PREVIEW INTERAKTIF --}}
                <div class="relative group mt-8">
                    <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-2xl ring-4 ring-emerald-500/10 bg-white">
                        {{-- FIX: Hapus file_exists, panggil pakai asset() agar bebas error symlink XAMPP --}}
                        <img id="preview" 
                             src="{{ $user->avatar ? asset('storage/avatars/'.$user->avatar).'?v='.time() : 'https://ui-avatars.com/api/?name='.urlencode($user->first_name.' '.$user->last_name).'&background=10b981&color=fff&bold=true' }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" 
                             alt="Avatar">
                    </div>
                    <label class="absolute bottom-0 right-0 bg-emerald-500 hover:bg-emerald-600 p-3 rounded-full cursor-pointer hover:scale-110 transition-all shadow-xl text-white border-4 border-white flex items-center justify-center">
                        <i class="fas fa-camera text-sm"></i>
                        <input type="file" name="avatar" class="hidden" onchange="previewImage(event)" accept="image/*">
                    </label>
                </div>

                <h1 class="text-3xl font-black mt-5 italic tracking-tighter text-slate-900 uppercase">
                    My <span class="text-emerald-500">Camping Profile.</span>
                </h1>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">ID Explorer: #LOG-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
            </div>

            {{-- FORM ISIAN DATA --}}
            <div class="p-10 pt-4 space-y-6">
                
                {{-- BARIS 1: NAMA DEPAN & BELAKANG --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">FIRST NAME</span>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" class="input input-bordered w-full h-14 rounded-2xl focus:outline-emerald-500 font-bold text-slate-800 @error('first_name') border-rose-500 @else border-slate-200 @enderror text-sm">
                        @error('first_name') <p class="text-[10px] font-bold text-rose-500 mt-1 ml-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">LAST NAME</span>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="input input-bordered w-full h-14 rounded-2xl focus:outline-emerald-500 font-bold text-slate-800 @error('last_name') border-rose-500 @else border-slate-200 @enderror text-sm">
                        @error('last_name') <p class="text-[10px] font-bold text-rose-500 mt-1 ml-2">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- BARIS 2: EMAIL & TELEPON --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">EMAIL ADDRESS</span>
                        <input type="email" value="{{ $user->email }}" class="input input-bordered w-full h-14 rounded-2xl bg-slate-50 text-slate-400 font-bold border-slate-200 text-sm cursor-not-allowed" readonly title="Email tidak dapat diubah demi keamanan">
                    </div>
                    <div class="relative">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">PHONE NUMBER</span>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input input-bordered w-full h-14 rounded-2xl focus:outline-emerald-500 font-bold text-slate-800 @error('phone') border-rose-500 @else border-slate-200 @enderror text-sm">
                        @error('phone') <p class="text-[10px] font-bold text-rose-500 mt-1 ml-2">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- BARIS 3: ALAMAT RUMAH --}}
                <div class="relative mt-4">
                    <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">STREET ADDRESS</span>
                    <textarea name="address" rows="2" class="textarea textarea-bordered w-full rounded-2xl focus:outline-emerald-500 font-bold text-slate-800 @error('address') border-rose-500 @else border-slate-200 @enderror text-sm pt-4 leading-relaxed">{{ old('address', $user->address) }}</textarea>
                    @error('address') <p class="text-[10px] font-bold text-rose-500 mt-1 ml-2">{{ $message }}</p> @enderror
                </div>

                {{-- BARIS 4: NEGARA & KOTA (HTML MURNI ANTI GAGAL) --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    {{-- NEGARA (Pakai Select Bawaan DaisyUI - GLOBAL FULL) --}}
                    <div class="relative flex flex-col">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">COUNTRY</span>
                        <select name="country" class="select select-bordered w-full h-14 rounded-2xl focus:outline-emerald-500 font-bold text-slate-800 text-sm @error('country') border-rose-500 @else border-slate-200 @enderror">
                            <option value="">Pilih Negara...</option>
                            @php 
                                $countries = [
                                    "Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burundi", "Cabo Verde", "Cambodia", "Cameroon", "Canada", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo", "Costa Rica", "Croatia", "Cuba", "Cyprus", "Czechia", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Eswatini", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Monaco", "Mongolia", "Montenegro", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "North Korea", "North Macedonia", "Norway", "Oman", "Pakistan", "Palau", "Palestine", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Serbia", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Korea", "South Sudan", "Spain", "Sri Lanka", "Sudan", "Suriname", "Sweden", "Switzerland", "Syria", "Tajikistan", "Tanzania", "Thailand", "Timor-Leste", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"
                                ]; 
                                $userCountry = old('country', $user->country);
                            @endphp
                            
                            @foreach($countries as $c)
                                <option value="{{ $c }}" {{ $userCountry == $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                            
                            @if($userCountry && !in_array($userCountry, $countries))
                                <option value="{{ $userCountry }}" selected>{{ $userCountry }}</option>
                            @endif
                        </select>
                        @error('country') <p class="text-[10px] font-bold text-rose-500 mt-1 ml-2">{{ $message }}</p> @enderror
                    </div>

                    {{-- KOTA (Pakai Datalist - Bisa Diketik Bebas Tanpa JS!) --}}
                    <div class="relative flex flex-col">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">CITY / STATE</span>
                        <input list="city-list" name="city" value="{{ old('city', $user->city) }}" placeholder="Ketik atau pilih kota..." class="input input-bordered w-full h-14 rounded-2xl focus:outline-emerald-500 font-bold text-slate-800 text-sm @error('city') border-rose-500 @else border-slate-200 @enderror">
                        <datalist id="city-list">
                            @foreach(['Bekasi', 'Jakarta', 'Bandung', 'Surabaya', 'Bogor', 'Tangerang', 'Bali', 'Tokyo', 'London', 'New York'] as $city)
                                <option value="{{ $city }}">
                            @endforeach
                        </datalist>
                        @error('city') <p class="text-[10px] font-bold text-rose-500 mt-1 ml-2">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- PANEL UPDATE KEAMANAN (PASSWORD) --}}
                <div class="pt-6 mt-6 border-t border-dashed border-slate-200">
                    <div class="flex items-center gap-2 mb-6">
                        <i class="fas fa-shield-alt text-rose-500 text-xs"></i>
                        <h3 class="text-xs font-black italic text-slate-900 uppercase tracking-widest">Security <span class="text-rose-500">Update.</span></h3>
                    </div>
                    
                    <div class="relative flex flex-col mb-6 mt-4">
                        <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">CURRENT PASSWORD (LAMA)</span>
                        <div class="relative flex items-center">
                            <input type="password" id="p0" name="current_password" class="input input-bordered w-full h-14 rounded-2xl focus:outline-emerald-500 @error('current_password') border-rose-500 @else border-slate-200 @enderror font-bold text-slate-800 pr-12 text-sm" placeholder="Isi untuk konfirmasi update">
                            <button type="button" onclick="togglePass('p0', 'eye-icon-0')" class="absolute right-4 text-slate-400 hover:text-emerald-500 z-20 transition-colors border-none bg-transparent cursor-pointer">
                                <i id="eye-icon-0" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                        @error('current_password') <p class="text-[10px] font-bold text-rose-500 mt-1 ml-2">{{ $message }}</p> @enderror
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div class="relative flex flex-col">
                            <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">NEW PASSWORD</span>
                            <div class="relative flex items-center">
                                <input type="password" id="p1" name="password" class="input input-bordered w-full h-14 rounded-2xl focus:outline-emerald-500 @error('password') border-rose-500 @else border-slate-200 @enderror font-bold text-slate-800 pr-12 text-sm">
                                <button type="button" onclick="togglePass('p1', 'eye-icon-1')" class="absolute right-4 text-slate-400 hover:text-emerald-500 z-20 transition-colors border-none bg-transparent cursor-pointer">
                                    <i id="eye-icon-1" class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                            @error('password') <p class="text-[10px] font-bold text-rose-500 mt-1 ml-2">{{ $message }}</p> @enderror
                        </div>
                        <div class="relative flex flex-col mt-4 md:mt-0">
                            <span class="absolute -top-2 left-4 bg-white px-2 text-[9px] font-black text-slate-400 z-10 tracking-widest">CONFIRM PASSWORD</span>
                            <div class="relative flex items-center">
                                <input type="password" id="p2" name="password_confirmation" class="input input-bordered w-full h-14 rounded-2xl focus:outline-emerald-500 border-slate-200 font-bold text-slate-800 pr-12 text-sm">
                                <button type="button" onclick="togglePass('p2', 'eye-icon-2')" class="absolute right-4 text-slate-400 hover:text-emerald-500 z-20 transition-colors border-none bg-transparent cursor-pointer">
                                    <i id="eye-icon-2" class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL SUBMIT EKSEKUSI --}}
                <button type="submit" id="btnUpdateProfile" class="btn btn-block bg-emerald-500 hover:bg-emerald-600 h-16 rounded-2xl text-white font-black text-sm uppercase tracking-[0.2em] shadow-xl shadow-emerald-100 border-none transition-all hover:scale-[1.01] active:scale-95 mt-6 cursor-pointer flex justify-center items-center gap-2">
                    UPDATE MY PROFILE
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Proteksi Double Submit
        $('#profileForm').on('submit', function() {
            const btn = document.getElementById('btnUpdateProfile');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner animate-spin"></i> MEMPROSES DATA...';
            btn.classList.add('opacity-80', 'cursor-not-allowed');
        });
    });

    // JavaScript Live Preview Upload Image
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            document.getElementById('preview').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    // Interactive Show/Hide Password
    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash', 'text-emerald-500');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash', 'text-emerald-500');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endpush
@endsection