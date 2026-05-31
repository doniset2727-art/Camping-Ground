<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    {{-- FIX SECURITY: Wajib untuk mengamankan request AJAX/Fetch API dari serangan CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- Update Title sesuai Business Plan --}}
    <title>@yield('title', 'Skyline Healing Ground - Elevating Your Soul')</title>
    
    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Dependencies --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <style>
        html {
            scroll-behavior: smooth;
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            -webkit-font-smoothing: antialiased;
        }
        {{-- Custom scrollbar Emerald agar senada dengan Skyline --}}
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f8fafc; }
        ::-webkit-scrollbar-thumb { 
            background: #10b981; 
            border-radius: 10px; 
        }
        ::-webkit-scrollbar-thumb:hover { background: #059669; }

        /* Animasi halusan untuk Alert */
        .alert-animate {
            animation: slideIn 0.5s ease forwards;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body class="bg-white flex flex-col min-h-screen antialiased text-slate-900 overflow-x-hidden">

    {{-- Navbar Utama --}}
    @include('layouts.user.partials.navbar')

    <main class="flex-grow flex flex-col">
        
        {{-- FIX UX: Alert System yang Fully Responsive (Mobile & Desktop) --}}
        <div class="fixed top-24 right-4 left-4 sm:left-auto sm:right-6 sm:w-full sm:max-w-sm z-[9999] pointer-events-none flex flex-col gap-3">
            @if(session('success'))
                <div class="alert-animate pointer-events-auto bg-emerald-600 text-white shadow-2xl rounded-2xl p-4 flex items-center gap-3 border border-emerald-400/20">
                    <i class="fas fa-check-circle text-xl flex-shrink-0"></i>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-animate pointer-events-auto bg-rose-600 text-white shadow-2xl rounded-2xl p-4 flex items-center gap-3 border border-rose-400/20">
                    <i class="fas fa-exclamation-triangle text-xl flex-shrink-0"></i>
                    <span class="font-bold text-sm">{{ session('error') }}</span>
                </div>
            @endif
        </div>
        
        {{-- Konten Dinamis --}}
        @yield('content')
        
    </main>

    {{-- FIX LOGIC: Menampilkan Footer di semua halaman KECUALI halaman otentikasi (Login/Register) --}}
    @if(!Route::is('login') && !Route::is('register') && !Route::is('password.*'))
        @include('layouts.user.partials.footer')
    @endif

    {{-- Script tambahan --}}
    @stack('scripts')
    
    <script>
        $(document).ready(function() {
            // FIX BUG CONSOLE: Hanya inisialisasi select2 jika elemennya benar-benar ada di halaman tersebut
            if($('.select2').length > 0) {
                $('.select2').select2();
            }
            
            // Auto hide alert setelah 5 detik dengan transisi fadeOut
            setTimeout(function() {
                $('.alert-animate').fadeOut('slow');
            }, 5000);
        });
    </script>
</body>
</html>