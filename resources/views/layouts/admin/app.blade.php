<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - PineRiver</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 flex min-h-screen antialiased text-slate-900">

    {{-- SIDEBAR --}}
    <aside class="w-72 bg-slate-900 text-white flex flex-col sticky top-0 h-screen shadow-2xl">
        <div class="p-8">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="bg-emerald-500 p-2 rounded-xl italic">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.99 7.99 0 0120 13a7.98 7.98 0 01-2.343 5.657z" /></svg>
                </div>
                <span class="text-xl font-black italic tracking-tighter">Skyline<span class="text-emerald-500">Healing</span></span>
            </a>
        </div>

        <nav class="flex-grow px-4 space-y-2">
            <p class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4">Main Menu</p>
            
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-500/10 text-emerald-400 font-bold transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Daftar Pesanan
            </a>

            <a href="{{ route('admin.campsites.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-400 hover:bg-slate-800 hover:text-white transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Kelola Area Camp
            </a>
        </nav>

        <div class="p-6 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center justify-center gap-2 bg-red-500/10 text-red-500 py-3 rounded-2xl font-bold hover:bg-red-500 hover:text-white transition-all">
                    Keluar Panel
                </button>
            </form>
        </div>
    </aside>

    {{-- KONTEN UTAMA --}}
    <main class="flex-grow p-10">
        {{-- Header Atas --}}
        <header class="flex justify-between items-center mb-10">
            <div>
                <h2 class="text-xs font-black text-slate-400 uppercase tracking-[0.3em]">Welcome Back,</h2>
                <p class="text-xl font-black italic">{{ auth()->user()->name }}</p>
            </div>
            <a href="{{ route('home') }}" class="text-xs font-bold bg-white px-6 py-3 rounded-2xl shadow-sm border border-slate-100 hover:bg-slate-50 transition-all">
                Lihat Web Utama
            </a>
        </header>

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>