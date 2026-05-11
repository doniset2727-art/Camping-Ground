@extends('layouts.user.user')

@section('title', $site->name . ' - PineRiver Family Camp')

@section('content')
<div class="min-h-screen bg-white py-20 px-4 md:px-10">
    <div class="max-w-7xl mx-auto">
        
        <div class="mb-10">
            <a href="{{ route('home') }}" class="group inline-flex items-center gap-3 text-gray-400 hover:text-success transition-all font-black uppercase text-xs tracking-widest">
                <div class="w-10 h-10 rounded-full border border-gray-100 flex items-center justify-center group-hover:border-success transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </div>
                Kembali ke Beranda
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            
            <div class="lg:col-span-8">
                <div class="relative rounded-[3rem] overflow-hidden shadow-2xl mb-12 h-[500px]">
                    <img src="{{ asset('images/' . $site->image) }}" class="w-full h-full object-cover" alt="{{ $site->name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                    <div class="absolute bottom-10 left-10">
                        <span class="bg-success text-white px-6 py-2 rounded-2xl font-black uppercase text-xs tracking-[0.2em] shadow-xl">
                            {{ $site->category }} Area
                        </span>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <h1 class="text-5xl md:text-6xl font-black italic text-neutral tracking-tighter">{{ $site->name }}</h1>
                        <div class="flex items-center gap-6 bg-gray-50 px-8 py-4 rounded-[2rem] border border-gray-100">
                            <div class="text-center">
                                <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Kapasitas</p>
                                <p class="text-lg font-black text-neutral">{{ $site->capacity }} Orang</p>
                            </div>
                            <div class="w-px h-8 bg-gray-200"></div>
                            <div class="text-center">
                                <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Fasilitas</p>
                                <p class="text-lg font-black text-neutral">Lengkap</p>
                            </div>
                        </div>
                    </div>

                    <div class="prose prose-lg max-w-none">
                        <h3 class="text-xl font-black italic text-neutral uppercase tracking-tighter">Tentang Slot Ini</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">
                            {{ $site->description }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-10">
                        @php
                            $amenities = [
                                ['icon' => 'fa-wifi', 'label' => 'Free Wifi'],
                                ['icon' => 'fa-plug', 'label' => 'Listrik'],
                                ['icon' => 'fa-shower', 'label' => 'Toilet Bersih'],
                                ['icon' => 'fa-fire', 'label' => 'Api Unggun'],
                            ];
                        @endphp
                        @foreach($amenities as $item)
                        <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-white">
                            <i class="fa-solid {{ $item['icon'] }} text-success"></i>
                            <span class="text-xs font-black uppercase tracking-tighter">{{ $item['label'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="sticky top-24">
                    <div class="bg-neutral p-10 rounded-[3rem] shadow-2xl text-white relative overflow-hidden">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-success/20 rounded-full blur-3xl"></div>
                        
                        <h3 class="text-2xl font-black mb-8 italic uppercase tracking-tighter">Atur Jadwal Camping</h3>
                        
                        <form action="{{ route('booking.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="camping_ground_id" value="{{ $site->id }}">
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Check-In</label>
                                        
                                        <input type="date" name="check_in" id="check_in" 
                                            min="{{ date('Y-m-d') }}" 
                                            class="w-full bg-white/10 border border-white/20 rounded-2xl px-4 py-4 text-white focus:outline-none focus:border-success" required>
                                            
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Check-Out</label>
                                        
                                        <input type="date" name="check_out" id="check_out" 
                                            min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                            class="w-full bg-white/10 border border-white/20 rounded-2xl px-4 py-4 text-white focus:outline-none focus:border-success" required>
                                            
                                    </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Jumlah Tamu (Max {{ $site->capacity }})</label>
                                <input type="number" name="guest_count" max="{{ $site->capacity }}" min="1" class="w-full bg-white/10 border border-white/20 rounded-2xl px-6 py-4 text-white focus:outline-none" placeholder="Contoh: 2" required>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Catatan Khusus (Opsional)</label>
                                <textarea name="note" rows="2" class="w-full bg-white/10 border border-white/20 rounded-2xl px-6 py-4 text-white focus:outline-none" placeholder="Contoh: Siapkan api unggun jam 7 malam"></textarea>
                            </div>

                            <div class="pt-8 mt-8 border-t border-white/10">
                                <button type="submit" class="btn btn-success btn-block h-16 rounded-2xl text-white font-black text-lg border-none shadow-xl shadow-success/40 hover:scale-105 transition-all">
                                    KONFIRMASI BOOKING
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="mt-8 p-6 bg-gray-50 rounded-[2rem] border border-gray-100 text-center">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Butuh Bantuan?</p>
                        <p class="text-sm font-black text-neutral italic">Hubungi Admin PineRiver (WA: 0812-8726-3415)</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection