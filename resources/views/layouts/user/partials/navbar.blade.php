<nav class="navbar bg-white/90 backdrop-blur-xl shadow-md sticky top-0 z-[100] px-4 md:px-20 border-b border-gray-100">
    {{-- LOGO --}}
    <div class="flex-1">
        <a href="{{ route('home') }}" class="group flex items-center gap-2">
            <div class="bg-success p-2 rounded-xl group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-success/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.99 7.99 0 0120 13a7.98 7.98 0 01-2.343 5.657z" />
                </svg>
            </div>
            <span class="text-2xl font-black text-neutral tracking-tighter italic">Camp<span class="text-success">In</span></span>
        </a>
    </div>
    
    {{-- MENU KANAN --}}
    <div class="flex-none">
        <ul class="menu menu-horizontal px-1 font-bold text-neutral gap-1 items-center italic">
            <li class="hidden md:block"><a href="{{ url('/') }}#home" class="hover:text-success rounded-full transition-colors">Home</a></li>
            <li class="hidden md:block"><a href="{{ url('/') }}#explore" class="hover:text-success rounded-full transition-colors">Destinasi</a></li>

            @auth
                <li><a href="{{ route('bookings.history') }}" class="hover:text-success rounded-full transition-colors">Riwayat</a></li>

                {{-- DROPDOWN PROFIL --}}
                <div class="dropdown dropdown-end ml-3">
                    <label tabindex="0" class="btn btn-ghost btn-circle avatar border-2 border-success/20 hover:border-success transition-all p-0.5">
                        <div class="w-10 rounded-full bg-neutral text-white flex items-center justify-center ring ring-success ring-offset-2">
                            <span class="text-xs font-black not-italic uppercase">
                                {{ strtoupper(substr(auth()->user()->name ?? 'US', 0, 2)) }}
                            </span>
                        </div>
                    </label>
                    <ul tabindex="0" class="dropdown-content z-[110] menu p-3 shadow-2xl bg-base-100 rounded-2xl w-64 mt-4 border border-gray-100 animate-in fade-in slide-in-from-top-2 duration-200">
                        {{-- Info User --}}
                        <div class="px-4 py-3 mb-2 bg-gray-50 rounded-xl">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none mb-1">Halo, Penjelajah!</p>
                            <p class="font-black text-neutral truncate text-sm italic">{{ auth()->user()->name ?? 'User' }}</p>
                        </div>
                        
                        {{-- KHUSUS MENU ADMIN --}}
                        @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="py-3 font-black text-emerald-600 hover:bg-emerald-50 transition-colors flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                Dashboard Admin
                            </a>
                        </li>
                        <div class="divider my-1 opacity-50"></div>
                        @endif

                        <li>
                            <a href="{{ route('profile.edit') }}" class="py-3 font-bold hover:text-success transition-colors flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg> 
                                Profil Saya
                            </a>
                        </li>
                        
                        <div class="divider my-1 opacity-50"></div>
                        
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="p-0">
                                @csrf
                                <button type="submit" class="w-full text-left py-3 px-4 font-black text-error hover:bg-error/10 rounded-lg flex items-center gap-2 transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg> 
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                {{-- TOMBOL LOGIN/DAFTAR (GUEST) --}}
                <div class="flex items-center gap-2 ml-4">
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm font-black text-neutral hover:text-success px-4 rounded-full transition-all italic">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-success btn-sm text-white rounded-full px-6 shadow-lg shadow-success/30 border-none hover:scale-105 transition-all italic tracking-tight">
                        Daftar
                    </a>
                </div>
            @endauth
        </ul>
    </div>
</nav>