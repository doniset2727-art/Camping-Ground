<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    {{-- FIX SECURITY: Standar wajib Laravel untuk mengamankan request AJAX di masa depan --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Admin Panel - Skyline Grounds')</title>
    
    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Memastikan elemen alpine/js yang disembunyikan tidak berkedip saat reload */
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 flex min-h-screen antialiased text-slate-900 overflow-x-hidden">

    {{-- FIX UX: Overlay gelap untuk mobile saat sidebar terbuka --}}
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity opacity-0" onclick="toggleSidebar()"></div>

    {{-- FIX UX: SIDEBAR (Dibuat fixed dan bisa digeser/slide di mode mobile) --}}
    <aside id="adminSidebar" class="w-72 bg-slate-900 text-white flex flex-col fixed inset-y-0 left-0 z-50 transform -translate-x-full lg:relative lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl flex-shrink-0 h-screen">
        <div class="p-8 flex justify-between items-center">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="bg-emerald-500 p-2 rounded-xl italic">
                    <i class="fas fa-mountain text-white"></i>
                </div>
                <span class="text-xl font-black italic tracking-tighter">Skyline<span class="text-emerald-500">Grounds.</span></span>
            </a>
            
            {{-- Tombol Tutup Sidebar (Hanya muncul di Mobile) --}}
            <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <nav class="flex-grow px-4 space-y-2 overflow-y-auto overflow-x-hidden hide-scrollbar">
            <p class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4 mt-2">Main Menu</p>
            
            {{-- MENU: DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.dashboard') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-home w-5"></i> Dashboard
            </a>

            {{-- MENU: KELOLA PESANAN --}}
            <a href="{{ route('admin.bookings.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.bookings.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-receipt w-5"></i> Data Pesanan
            </a>

            {{-- MENU: KELOLA AREA CAMP --}}
            <a href="{{ route('admin.campsites.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.campsites.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-campground w-5"></i> Kelola Area Camp
            </a>

            {{-- MENU: BROADCAST PROMO --}}
            <a href="{{ route('admin.broadcast.form') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ Route::is('admin.broadcast.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fab fa-whatsapp w-5"></i> Broadcast Promo
            </a>
        </nav>

        {{-- TOMBOL KELUAR --}}
        <div class="p-6 border-t border-slate-800 mt-auto">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-rose-500/10 text-rose-500 py-3 rounded-2xl font-bold hover:bg-rose-500 hover:text-white transition-all border-none cursor-pointer">
                    <i class="fas fa-sign-out-alt"></i> Keluar Panel
                </button>
            </form>
        </div>
    </aside>

    {{-- KONTEN UTAMA --}}
    {{-- FIX: Lebar main dinamis agar tidak tertimpa sidebar di desktop --}}
    <main class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
        
        <header class="flex justify-between items-center p-6 lg:p-10 bg-white border-b border-slate-100 sticky top-0 z-30">
            <div class="flex items-center gap-4">
                {{-- FIX UX: Tombol Hamburger Mobile --}}
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-600 hover:text-emerald-600 focus:outline-none p-2 bg-slate-50 rounded-xl">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <div>
                    <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] hidden sm:block">Welcome Back,</h2>
                    <p class="text-lg lg:text-xl font-black italic truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                </div>
            </div>
            
            <a href="{{ route('home') }}" class="text-[10px] sm:text-xs font-bold bg-slate-900 text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl shadow-lg hover:bg-slate-800 transition-all no-underline flex items-center gap-2">
                <span class="hidden sm:inline">Lihat Web Utama</span>
                <span class="sm:hidden">Web</span>
                <i class="fas fa-external-link-alt"></i>
            </a>
        </header>

        <section class="p-4 sm:p-6 lg:p-10 flex-1">
            @yield('content')
        </section>
    </main>

    {{-- FIX UX: Script Vanilla JS untuk Mobile Menu Toggle --}}
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            // Toggle posisi slide
            if (sidebar.classList.contains('-translate-x-full')) {
                // Buka Sidebar
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                // Sedikit delay untuk efek fade
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);
                document.body.classList.add('overflow-hidden'); // Kunci scroll belakang
            } else {
                // Tutup Sidebar
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300); // Tunggu transisi CSS selesai
                document.body.classList.remove('overflow-hidden');
            }
        }

        // Khusus CSS: Sembunyikan scrollbar bawaan agar rapi
        document.head.insertAdjacentHTML("beforeend", `<style>
            .hide-scrollbar::-webkit-scrollbar { display: none; }
            .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        </style>`);
    </script>

    @stack('scripts')
</body>
</html>