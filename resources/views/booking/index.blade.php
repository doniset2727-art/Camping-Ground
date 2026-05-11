@extends('layouts.user.user')

@section('title', 'Explore Campsites - CampIn')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        
        <div class="mb-12 text-center md:text-left">
            <h1 class="text-5xl font-black text-neutral tracking-tighter italic leading-none">
                Cari <span class="text-success">Tempat</span> Camping?
            </h1>
            <p class="mt-4 text-gray-400 font-medium text-lg italic">
                Temukan spot terbaik untuk petualanganmu selanjutnya di CampIn.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($campsites as $site)
                <div class="bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-gray-100 group hover:scale-[1.02] transition-all duration-500">
                    
                    <div class="relative h-72 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&q=80&w=800" 
                             alt="{{ $site->name }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        
                        <div class="absolute top-6 right-6 bg-white/90 backdrop-blur-md px-5 py-2 rounded-2xl shadow-lg border border-white/50">
                            <span class="text-success font-black text-sm">Rp {{ number_format($site->price_per_night, 0, ',', '.') }}</span>
                            <span class="text-gray-400 text-[10px] font-bold uppercase tracking-tighter">/malam</span>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="flex items-center gap-2 text-success mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-xs font-black uppercase tracking-[0.2em]">{{ $site->location }}</span>
                        </div>

                        <h3 class="text-2xl font-black text-neutral mb-3 tracking-tight group-hover:text-success transition-colors">
                            {{ $site->name }}
                        </h3>

                        <p class="text-gray-400 text-sm font-medium leading-relaxed line-clamp-2 mb-8">
                            {{ $site->description }}
                        </p>
                        
                        <a href="#" class="btn btn-success btn-block rounded-2xl h-14 text-white font-black text-lg shadow-lg border-none hover:bg-emerald-600 active:scale-95 transition-all">
                            PESAN SEKARANG
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20 bg-white rounded-[3rem] shadow-inner border border-dashed border-gray-200">
                    <p class="text-gray-400 font-black italic text-xl">Belum ada lokasi camping tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection