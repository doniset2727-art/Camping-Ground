{{-- Navbar Skyline Grounds. - Full Width Luxury Edition --}}
@php
    $isHome = Route::currentRouteName() == 'home';
@endphp

<nav class="fixed top-0 inset-x-0 z-[100] transition-all duration-500 py-4 px-4 sm:px-6 md:px-12 
    {{ $isHome ? 'bg-transparent border-transparent' : 'bg-slate-900 shadow-xl border-b border-white/5' }}" id="mainNavbar">
        
    <div class="max-w-[100%] mx-auto flex items-center justify-between">
        
        {{-- LOGO SECTION --}}
        <div class="flex-none z-50 relative">
            <a href="{{ route('home') }}" class="group flex items-center gap-3 sm:gap-4 no-underline">
                <div class="bg-emerald-500 p-2 sm:p-2.5 rounded-xl shadow-lg group-hover:rotate-6 transition-transform">
                    <i class="fas fa-mountain text-white text-xs sm:text-sm"></i>
                </div>
                <span class="text-lg sm:text-xl font-black italic uppercase tracking-tighter text-white">
                    Skyline <span class="text-emerald-400">Grounds.</span>
                </span>
            </a>
        </div> 
        
        {{-- NAVIGATION MENU (DESKTOP) & USER AREA --}}
        <div class="flex-none flex items-center gap-4 sm:gap-8">
            
            {{-- Desktop Links --}}
            <ul class="hidden md:flex items-center gap-8 font-black text-[11px] uppercase tracking-[0.2em] text-white/90 italic list-none m-0 p-0" id="navLinks">
                <li><a href="{{ url('/') }}#home" class="hover:text-emerald-400 transition-all no-underline text-inherit">Home</a></li>
                <li><a href="{{ url('/') }}#explore" class="hover:text-emerald-400 transition-all no-underline text-inherit">Destinasi</a></li>
                
                {{-- UPDATE: Menu Baru Sewa Alat --}}
                <li><a href="{{ url('/') }}#fasilitas-sewa" class="hover:text-emerald-400 transition-all no-underline text-inherit">Sewa Alat</a></li>
                
                <li><a href="{{ url('/') }}#reviews" class="hover:text-emerald-400 transition-all no-underline text-inherit">Review</a></li>
                @auth
                <li><a href="{{ route('bookings.history') }}" class="{{ !$isHome ? 'text-emerald-400' : 'hover:text-emerald-400' }} transition-all no-underline text-inherit">Riwayat</a></li>
                @endauth
            </ul>

            <div class="h-8 w-[1px] bg-white/20 hidden md:block" id="navDivider"></div>

            {{-- USER AREA (Desktop & Mobile Avatar) --}}
            @auth
                <div class="dropdown dropdown-end">
                    <label tabindex="0" class="btn btn-ghost btn-circle avatar hover:scale-105 transition-all p-0 bg-transparent cursor-pointer">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full overflow-hidden ring-2 ring-emerald-500/50 shadow-lg bg-white">
                            <img src="{{ Auth::user()->avatar ? asset('storage/avatars/'.Auth::user()->avatar).'?v='.time() : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->first_name.' '.Auth::user()->last_name).'&background=10b981&color=fff&bold=true' }}" 
                                 class="w-full h-full object-cover" 
                                 alt="User Avatar">
                        </div>
                    </label>
                    <ul tabindex="0" class="dropdown-content z-[110] menu p-4 shadow-2xl bg-white rounded-[2.5rem] w-64 sm:w-72 mt-6 border border-slate-100 animate-in fade-in slide-in-from-top-4">
                        <div class="px-6 py-5 mb-4 bg-slate-50 rounded-[2rem]">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Authenticated Explorer</p>
                            <p class="font-black text-slate-900 truncate text-sm sm:text-base italic">
                                {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                            </p>
                        </div>
                        
                        @if(Auth::user()->role === 'admin')
                        <li><a href="{{ route('admin.dashboard') }}" class="py-4 font-black text-emerald-600 hover:bg-emerald-50 rounded-2xl px-6 no-underline">Dashboard Admin</a></li>
                        <div class="my-1 border-t border-slate-100"></div>
                        @endif

                        <li><a href="{{ route('profile.edit') }}" class="py-4 font-bold text-slate-600 px-6 italic no-underline">Profil Saya</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0 w-full">
                                @csrf
                                <button type="submit" class="w-full text-left py-4 px-6 font-black text-rose-500 italic flex items-center gap-2 hover:bg-rose-50 rounded-2xl transition-colors border-none bg-transparent cursor-pointer">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <div class="hidden md:flex items-center gap-4">
                    <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="text-white font-black text-[11px] uppercase tracking-widest italic no-underline hover:text-emerald-400 transition-colors" id="loginBtn">Login</a>
                    
                    <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="bg-emerald-500 hover:bg-emerald-400 text-white font-black text-[11px] uppercase tracking-[0.2em] px-8 py-3.5 rounded-full shadow-2xl shadow-emerald-500/40 transition-all italic no-underline">Daftar</a>
                </div>
            @endauth

            {{-- TOMBOL HAMBURGER MOBILE --}}
            <button id="mobileMenuToggle" class="md:hidden flex items-center justify-center p-2 text-white hover:text-emerald-400 transition-colors focus:outline-none z-50 relative border-none bg-transparent cursor-pointer">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </div>
</nav>

{{-- MOBILE MENU DRAWER (Hanya Muncul di HP) --}}
<div id="mobileMenuDrawer" class="fixed inset-0 bg-slate-900 z-[90] transform translate-x-full transition-transform duration-300 ease-in-out md:hidden flex flex-col pt-24 px-6 pb-8">
    <div class="flex flex-col gap-6 text-white text-xl font-black italic uppercase tracking-tighter">
        <a href="{{ url('/') }}#home" class="mobile-nav-link hover:text-emerald-400 transition-colors border-b border-white/10 pb-4 no-underline">Home</a>
        <a href="{{ url('/') }}#explore" class="mobile-nav-link hover:text-emerald-400 transition-colors border-b border-white/10 pb-4 no-underline">Destinasi</a>
        
        {{-- UPDATE: Menu Baru Sewa Alat versi Mobile --}}
        <a href="{{ url('/') }}#fasilitas-sewa" class="mobile-nav-link hover:text-emerald-400 transition-colors border-b border-white/10 pb-4 no-underline">Sewa Alat</a>
        
        <a href="{{ url('/') }}#reviews" class="mobile-nav-link hover:text-emerald-400 transition-colors border-b border-white/10 pb-4 no-underline">Review</a>
        
        @auth
            <a href="{{ route('bookings.history') }}" class="mobile-nav-link hover:text-emerald-400 transition-colors border-b border-white/10 pb-4 no-underline">Riwayat Pesanan</a>
        @else
            <div class="flex flex-col gap-4 mt-8">
                <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="mobile-nav-link w-full py-4 rounded-2xl border border-white/20 text-center text-sm tracking-widest hover:bg-white/5 transition-colors no-underline text-white">Login Akun</a>
                <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="mobile-nav-link w-full py-4 rounded-2xl bg-emerald-500 text-white text-center text-sm tracking-widest shadow-lg shadow-emerald-500/30 no-underline">Daftar Sekarang</a>
            </div>
        @endauth
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const isHome = {{ $isHome ? 'true' : 'false' }};
        const nav = document.getElementById('mainNavbar');
        const navLinks = document.getElementById('navLinks');

        window.addEventListener('scroll', function() {
            if (isHome) {
                if (window.scrollY > 80) {
                    nav.classList.add('bg-slate-900', 'shadow-2xl', 'py-3', 'border-b', 'border-white/10');
                    nav.classList.remove('bg-transparent', 'border-transparent', 'py-4');
                    if(navLinks) navLinks.classList.add('text-white');
                } else {
                    nav.classList.remove('bg-slate-900', 'shadow-2xl', 'py-3', 'border-b', 'border-white/10');
                    nav.classList.add('bg-transparent', 'border-transparent', 'py-4');
                }
            }
        });

        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenuDrawer = document.getElementById('mobileMenuDrawer');
        const mobileIcon = mobileMenuToggle.querySelector('i');
        const mobileLinks = document.querySelectorAll('.mobile-nav-link');

        function toggleMenu() {
            const isClosed = mobileMenuDrawer.classList.contains('translate-x-full');
            if(isClosed) {
                mobileMenuDrawer.classList.remove('translate-x-full');
                mobileIcon.classList.remove('fa-bars');
                mobileIcon.classList.add('fa-times');
                document.body.style.overflow = 'hidden'; 
                nav.classList.add('bg-slate-900'); 
            } else {
                mobileMenuDrawer.classList.add('translate-x-full');
                mobileIcon.classList.remove('fa-times');
                mobileIcon.classList.add('fa-bars');
                document.body.style.overflow = '';
                if(isHome && window.scrollY <= 80) nav.classList.remove('bg-slate-900');
            }
        }

        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', toggleMenu);
        }

        if (mobileLinks) {
            mobileLinks.forEach(link => {
                link.addEventListener('click', toggleMenu);
            });
        }
    });
</script>
@endpush