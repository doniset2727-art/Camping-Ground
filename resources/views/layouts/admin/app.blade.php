<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Skyline Grounds')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        /* Scrollbar styling untuk area konten agar rapi */
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

{{-- FIX 1: Body dikunci tinggi layarnya (h-screen) dan dilarang scroll global (overflow-hidden) --}}
<body class="bg-slate-100 flex h-screen antialiased text-slate-900 overflow-hidden">

    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity opacity-0" onclick="toggleSidebar()"></div>

    <aside
        id="adminSidebar"
        class="
            fixed inset-y-0 left-0 z-50
            w-72 flex flex-col flex-shrink-0
            bg-slate-900 text-white
            shadow-2xl
            transform -translate-x-full
            lg:relative lg:translate-x-0
            lg:my-4 lg:ml-4 lg:rounded-3xl lg:h-[calc(100vh-2rem)] h-screen
            transition-all duration-300 ease-in-out
        "
        style="margin-left: 0;"
    >
        <div class="flex items-center justify-between p-6 lg:p-8 border-b border-slate-800/50 flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 transition-transform duration-300 hover:scale-105">
                <div class="bg-emerald-500 p-2 rounded-xl">
                    <i class="fas fa-mountain text-white"></i>
                </div>
                <span class="text-xl font-black italic tracking-tighter text-white">
                    Skyline<span class="text-emerald-500">Grounds.</span>
                </span>
            </a>

            <button type="button" onclick="toggleSidebar()" aria-label="Close Sidebar" class="lg:hidden text-slate-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <nav class="flex-1 px-4 py-4 overflow-y-auto hide-scrollbar space-y-2">
            <p class="px-4 mb-2 mt-2 text-[10px] font-black uppercase tracking-[0.3em] text-slate-500">Main Menu</p>
            
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.dashboard') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-home w-5 text-center"></i><span>Dashboard</span>
            </a>

            {{-- MENU BARU: POS SCANNER --}}
            <a href="{{ route('admin.pos.scan') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.pos.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-qrcode w-5 text-center"></i><span>Pos Scanner</span>
            </a>

            <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.bookings.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-receipt w-5 text-center"></i><span>Data Reservasi</span>
            </a>
            
            <a href="{{ route('admin.campsites.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.campsites.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-campground w-5 text-center"></i><span>Kelola Area Camp</span>
            </a>
            
            <a href="{{ route('admin.equipments.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.equipments.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-toolbox w-5 text-center"></i><span>Kelola Perlengkapan</span>
            </a>
            
            <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.reviews.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-star w-5 text-center"></i><span>Ulasan & Penilaian</span>
            </a>
            
            <a href="{{ route('admin.broadcast.form') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.broadcast.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-bullhorn w-5 text-center"></i><span>Broadcasts</span>
            </a>
        </nav>

        <div class="p-6 mt-auto flex-shrink-0">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-2xl font-bold bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white transition-all cursor-pointer border-none">
                    <i class="fas fa-sign-out-alt"></i><span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- FIX 2: Main Area menggunakan h-screen dan flex-col --}}
    <main class="flex-1 flex flex-col min-w-0 h-screen p-0 lg:p-4 lg:pr-4 transition-all duration-300 ease-in-out">
        
        {{-- FIX 3: Wrapper Card Putih sekarang punya min-h-0 agar flexbox bisa memberikan izin scrolling ke anaknya --}}
        <div class="flex-1 flex flex-col bg-white lg:rounded-[2rem] shadow-sm border border-slate-100 min-h-0 overflow-hidden relative">
            
            <header class="flex-shrink-0 sticky top-0 z-30 flex items-center justify-between bg-white/90 backdrop-blur-md border-b border-slate-50 p-6 lg:px-10 lg:py-6">
                <div class="flex items-center gap-4">
                    <button type="button" onclick="toggleSidebar()" class="p-2 rounded-xl bg-slate-50 text-slate-600 hover:bg-emerald-50 hover:text-emerald-600 transition-colors focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div>
                        <h2 class="hidden sm:block text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Welcome Back,</h2>
                        <p class="text-lg lg:text-xl font-black italic truncate">
                            {{ auth()->user()->first_name ?? 'Administrator' }}
                            {{ auth()->user()->last_name ?? '' }}
                        </p>
                    </div>
                </div>
                <a href="{{ route('home') }}" class="flex items-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-slate-900 text-white text-[10px] sm:text-xs font-bold shadow-lg shadow-slate-900/10 hover:bg-slate-800 transition-all">
                    <span class="hidden sm:inline">Lihat Web Utama</span>
                    <span class="sm:hidden">Web</span>
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </header>

            {{-- FIX 4: Inilah jantung solusinya! Section ini yang sekarang memegang kendali scroll vertikal (overflow-y-auto) --}}
            <section class="flex-1 overflow-y-auto custom-scroll bg-slate-50/30">
                @yield('content')
            </section>
            
        </div>
    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (window.innerWidth >= 1024) {
                if (sidebar.style.marginLeft === '-19rem' || sidebar.style.marginLeft === '-18rem') {
                    sidebar.style.marginLeft = '0';
                } else {
                    sidebar.style.marginLeft = '-19rem';
                }
            } else {
                if (sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('hidden');
                    setTimeout(() => overlay.classList.remove('opacity-0'), 10);
                    document.body.classList.add('overflow-hidden'); 
                } else {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('opacity-0');
                    setTimeout(() => overlay.classList.add('hidden'), 300); 
                    document.body.classList.remove('overflow-hidden');
                }
            }
        }
    </script>
    @stack('scripts')
</body>
</html>