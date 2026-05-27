<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    {{-- Update Title sesuai Business Plan --}}
    <title>@yield('title', 'Skyline Healing Ground - Elevating Your Soul')</title>
    
    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- PENTING: Font Awesome untuk Ikon di Tombol Filter --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    {{-- Select2 untuk Form Booking yang lebih Pro --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            scroll-behavior: smooth; 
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
<body class="bg-white flex flex-col min-h-screen antialiased text-slate-900">

    {{-- Navbar Utama --}}
    @include('layouts.user.partials.navbar')

    <main class="flex-grow"> {{-- Tambah padding top agar konten tidak tertutup navbar fixed --}}
        
        {{-- Alert System (Notification) --}}
        <div class="fixed top-24 right-6 z-[9999] w-full max-w-sm pointer-events-none">
            @if(session('success'))
                <div class="alert-animate pointer-events-auto bg-emerald-600 text-white shadow-2xl rounded-2xl p-4 mb-4 flex items-center gap-3 border border-emerald-400/20">
                    <i class="fas fa-check-circle text-xl"></i>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-animate pointer-events-auto bg-rose-600 text-white shadow-2xl rounded-2xl p-4 flex items-center gap-3 border border-rose-400/20">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                    <span class="font-bold text-sm">{{ session('error') }}</span>
                </div>
            @endif
        </div>
        
        {{-- Konten Dinamis --}}
        @yield('content')
        
    </main>

    {{-- Footer Utama (Pastikan filenya ada di path ini) --}}
    {{-- Logika: Tampilkan footer HANYA jika ini halaman Home --}}
    @if(Route::currentRouteName() == 'home')
        @include('layouts.user.partials.footer')
    @endif

    {{-- Script tambahan --}}
    @stack('scripts')
    
    <script>
        $(document).ready(function() {
            // Inisialisasi Select2 jika ada di halaman booking
            $('.select2').select2();
            
            // Auto hide alert setelah 5 detik
            setTimeout(function() {
                $('.alert-animate').fadeOut('slow');
            }, 5000);
        });
    </script>
</body>
</html>