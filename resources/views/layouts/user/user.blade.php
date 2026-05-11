<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    {{-- Meta Viewport ini kunci utama agar E-Ticket tampil bagus di HP --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'PineRiver - Experience The Nature')</title>
    
    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    {{-- Select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            scroll-behavior: smooth; 
            -webkit-font-smoothing: antialiased;
        }
        {{-- Custom scrollbar agar lebih aesthetic --}}
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #059669; border-radius: 10px; }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen antialiased text-slate-900">

    {{-- Navbar Utama --}}
    @include('layouts.user.partials.navbar')

    <main class="flex-grow">
        {{-- Section Alert: Dibuat lebih rapih posisinya --}}
        <div class="max-w-7xl mx-auto px-4 md:px-20 mt-6 pointer-events-none">
            <div class="fixed top-24 right-4 md:right-20 z-[9999] w-full max-w-sm pointer-events-auto">
                @if(session('success'))
                    <div class="alert alert-success shadow-2xl rounded-2xl text-white font-bold mb-4 animate-in fade-in slide-in-from-top-4 duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error shadow-2xl rounded-2xl text-white font-bold animate-in fade-in slide-in-from-top-4 duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
            </div>
        </div>
        
        {{-- Konten Dinamis --}}
        @yield('content')
    </main>

    {{-- Footer Utama --}}
    @include('layouts.user.partials.footer')

    {{-- Stack khusus untuk script tambahan di halaman tertentu --}}
    @stack('scripts')
</body>
</html>