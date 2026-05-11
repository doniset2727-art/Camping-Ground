@extends('layouts.user.user') 

@section('content')
{{-- HERO SECTION --}}
<div id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1920&q=90" class="w-full h-full object-cover" alt="Hero">
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-gray-50"></div>
    </div>

    <div class="hero-content text-center text-white relative z-10">
        <div class="max-w-4xl px-4">
            <div class="inline-flex items-center gap-3 bg-success/20 backdrop-blur-xl px-8 py-3 rounded-2xl border border-success/40 mb-10 shadow-2xl animate-pulse">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-success"></span>
                </span>
                <span class="text-lg md:text-xl font-black tracking-[0.4em] text-success uppercase italic leading-none">
                    Welcome to PineRiver Family Camp
                </span>
            </div>
            
            <h1 class="text-7xl md:text-9xl font-black mb-8 leading-[0.85] tracking-tighter italic">
                HIDUPKAN <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-success to-emerald-300">MOMENMU.</span>
            </h1>
            
            <p class="text-lg md:text-2xl mb-12 opacity-90 max-w-2xl mx-auto font-medium leading-relaxed italic">
                Satu-satunya titik camping di mana sungai dan hutan pinus bertemu. <br> 
                <span class="text-success font-bold text-shadow-sm">Privasi Terjamin. Fasilitas Premium. Kenangan Abadi.</span>
            </p>

            <a href="#explore" class="btn btn-success btn-lg px-16 h-16 rounded-3xl text-white border-none shadow-2xl shadow-success/50 hover:scale-105 transition-all font-black text-xl italic uppercase">
                Mulai Petualangan
            </a>
        </div>
    </div>
</div>

{{-- EXPLORE SECTION --}}
<div id="explore" class="py-32 px-4 md:px-20 max-w-7xl mx-auto">
    <div class="mb-20 text-center">
        <h2 class="text-4xl md:text-5xl font-black tracking-tighter italic uppercase text-neutral">
            Pilih <span class="text-success underline decoration-wavy decoration-2 underline-offset-8">Area Camping</span> Kamu
        </h2>
        <p class="text-gray-400 mt-6 font-medium text-lg">Setiap slot dirancang untuk kenyamanan dan privasi maksimal di tengah alam.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
        @foreach($featuredCampsites as $site)
        <div class="group relative bg-white rounded-[2.5rem] overflow-hidden shadow-2xl shadow-gray-200 border border-gray-100 hover:-translate-y-4 transition-all duration-500 flex flex-col">
            
            {{-- IMAGE CONTAINER --}}
            <div class="h-80 relative overflow-hidden">
                {{-- LOGIC FOTO DINAMIS: Cek folder uploads/campsites --}}
                <img src="{{ asset('uploads/campsites/' . $site->image) }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000"
                     alt="{{ $site->name }}"
                     onerror="this.src='https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80'">
                
                {{-- Category Badge on Image --}}
                <div class="absolute top-6 right-6">
                    <span class="bg-white/90 backdrop-blur px-4 py-2 rounded-xl text-[10px] font-black uppercase text-success shadow-lg italic">
                        {{ $site->category }}
                    </span>
                </div>
            </div>

            {{-- CONTENT --}}
            <div class="p-8 flex flex-col flex-grow">
                <div class="flex items-center gap-2 mb-3">
                    <div class="flex items-center gap-1.5 px-3 py-1 bg-success/10 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span class="text-[10px] font-black text-success uppercase tracking-widest">{{ $site->capacity }} Orang</span>
                    </div>
                </div>

                <h2 class="text-2xl font-black italic tracking-tight text-neutral leading-tight">{{ $site->name }}</h2>
                <p class="text-gray-400 font-medium text-sm mt-3 line-clamp-2 leading-relaxed">
                    {{ $site->description }}
                </p>

                <div class="mt-auto pt-8 flex flex-col gap-5">
                    <div class="flex justify-between items-end border-t border-gray-50 pt-6">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter mb-1">Mulai Dari</span>
                            <span class="text-2xl font-black text-success italic leading-none">
                                Rp {{ number_format($site->price_per_night, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('bookings.detail', $site->slug) }}" class="btn btn-success w-full h-14 rounded-2xl text-white border-none shadow-lg shadow-success/20 hover:shadow-success/40 transition-all font-black text-sm uppercase italic tracking-widest">
                        Cek Ketersediaan
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection