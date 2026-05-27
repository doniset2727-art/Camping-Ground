{{-- Navbar Skyline Grounds. - Full Width Luxury Edition --}}
@php
    $isHome = Route::currentRouteName() == 'home';
@endphp

<nav class="fixed top-0 inset-x-0 z-[100] transition-all duration-500 py-4 px-6 md:px-12 
    {{ $isHome ? 'bg-transparent border-transparent' : 'bg-slate-900 shadow-xl border-b border-white/5' }}" id="mainNavbar">
        
    <div class="max-w-[100%] mx-auto flex items-center justify-between">
        {{-- LOGO SECTION --}}
        <div class="flex-none">
            <a href="{{ route('home') }}" class="group flex items-center gap-4">
                <div class="bg-emerald-500 p-2.5 rounded-xl shadow-lg group-hover:rotate-6 transition-transform">
                    <i class="fas fa-mountain text-white text-sm"></i>
                </div>
                <span class="text-xl font-black italic uppercase tracking-tighter text-white">
                    Skyline <span class="text-emerald-400">Grounds.</span>
                </span>
            </a>
        </div> 
        
        {{-- NAVIGATION MENU --}}
        <div class="flex-none flex items-center gap-8">
            <ul class="hidden md:flex items-center gap-8 font-black text-[11px] uppercase tracking-[0.2em] text-white/90 italic" id="navLinks">
                <li><a href="{{ url('/') }}#home" class="hover:text-emerald-400 transition-all">Home</a></li>
                <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 transition-all">Destinasi</a></li>
                @auth
                <li><a href="{{ route('bookings.history') }}" class="{{ !$isHome ? 'text-emerald-400' : 'hover:text-emerald-400' }} transition-all">Riwayat</a></li>
                @endauth
            </ul>

            <div class="h-8 w-[1px] bg-white/20 hidden md:block" id="navDivider"></div>

            {{-- USER AREA --}}
            @auth
                <div class="dropdown dropdown-end">
                    <label tabindex="0" class="btn btn-ghost btn-circle avatar border-2 border-white/20 hover:border-emerald-400 transition-all p-0.5 bg-white/5">
                        <div class="w-10 rounded-full bg-emerald-600 text-white flex items-center justify-center ring-2 ring-emerald-500/20">
                            <span class="text-xs font-black not-italic">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                        </div>
                    </label>
                    <ul tabindex="0" class="dropdown-content z-[110] menu p-4 shadow-2xl bg-white rounded-[2.5rem] w-72 mt-6 border border-slate-100 animate-in fade-in slide-in-from-top-4">
                        <div class="px-6 py-5 mb-4 bg-slate-50 rounded-[2rem]">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Authenticated Explorer</p>
                            <p class="font-black text-slate-900 truncate text-base italic">{{ auth()->user()->name }}</p>
                        </div>
                        
                        @if(auth()->user()->role === 'admin')
                        <li><a href="{{ route('admin.dashboard') }}" class="py-4 font-black text-emerald-600 hover:bg-emerald-50 rounded-2xl px-6">Dashboard Admin</a></li>
                        <div class="divider opacity-5"></div>
                        @endif

                        <li><a href="{{ route('profile.edit') }}" class="py-4 font-bold text-slate-600 px-6 italic">Profil Saya</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                                @csrf
                                <button type="submit" class="w-full text-left py-4 px-6 font-black text-rose-500 italic flex items-center gap-2 hover:bg-rose-50 rounded-2xl transition-colors">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-white font-black text-[11px] uppercase tracking-widest italic" id="loginBtn">Login</a>
                    <a href="{{ route('register') }}" class="bg-emerald-500 hover:bg-emerald-400 text-white font-black text-[11px] uppercase tracking-[0.2em] px-8 py-3.5 rounded-full shadow-2xl shadow-emerald-500/40 transition-all italic">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<script>
    window.addEventListener('scroll', function() {
        const isHome = {{ $isHome ? 'true' : 'false' }};
        const nav = document.getElementById('mainNavbar');
        const logoText = document.querySelector('#navLogoText'); // Menggunakan querySelector agar lebih akurat
        const navLinks = document.getElementById('navLinks');
        const divider = document.getElementById('navDivider');
        const loginBtn = document.getElementById('loginBtn');

        // Logic scroll hanya aktif jika di halaman Home
        if (isHome) {
            if (window.scrollY > 80) {
                nav.classList.add('bg-slate-900', 'shadow-2xl', 'py-3', 'border-b', 'border-white/10');
                nav.classList.remove('bg-transparent', 'border-transparent', 'py-4');
                
                // Pada halaman home, saat di-scroll, warna teks tetap putih karena background jadi gelap (Slate-900)
                if(navLinks) navLinks.classList.add('text-white');
            } else {
                nav.classList.remove('bg-slate-900', 'shadow-2xl', 'py-3', 'border-b', 'border-white/10');
                nav.classList.add('bg-transparent', 'border-transparent', 'py-4');
            }
        }
    });
</script>