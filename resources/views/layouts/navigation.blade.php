<div class="flex flex-col h-[100dvh] bg-gradient-to-b from-[#4A3728] to-[#2E2218] text-white shadow-2xl border-r border-white/5 relative">

    <div class="p-8 pb-6 relative shrink-0">
        <button onclick="closeSidebar()" class="md:hidden absolute top-4 right-4 p-2 text-white/50 hover:text-white hover:bg-white/10 rounded-full transition focus:outline-none z-50">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>

        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" onclick="closeSidebar()" class="flex flex-col items-center group mt-2 md:mt-0">
            <div class="bg-white/10 p-3 rounded-2xl backdrop-blur-sm transition transform group-hover:-translate-y-1 group-hover:shadow-lg duration-300">
                <img src="{{ asset('images/SportCGB.png') }}" alt="Logo" class="h-12 w-auto filter drop-shadow-md">
            </div>
            <span class="mt-4 text-xl font-black tracking-widest uppercase text-white drop-shadow-sm">SportCGB</span>
            <div class="h-1 w-12 bg-[#10B981] rounded-full mt-2 shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
        </a>
    </div>

    <div class="px-6 py-5 border-y border-white/5 bg-black/10 shrink-0">
        <div class="flex items-center space-x-3">
            <div class="shrink-0 w-10 h-10 rounded-2xl bg-gradient-to-tr {{ Auth::user()->role === 'admin' ? 'from-blue-600 to-blue-800' : 'from-[#10B981] to-[#059669]' }} flex items-center justify-center text-white font-black shadow-lg border border-white/10">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="flex flex-col overflow-hidden">
                <span class="text-sm font-black text-white truncate">
                    Halo, {{ Auth::user()->name }}
                </span>
                <span class="text-[10px] {{ Auth::user()->role === 'admin' ? 'text-blue-200/80' : 'text-green-100/60' }} leading-tight mt-0.5 font-medium uppercase tracking-wider">
                    {{ Auth::user()->role === 'admin' ? 'Administrator Panel' : 'Member SportCGB' }}
                </span>
            </div>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto overflow-x-hidden px-4 pb-6 custom-scrollbar overscroll-contain">

        @if(Auth::user()->role === 'admin')
            <p class="px-4 text-[10px] font-black text-blue-300/50 tracking-[0.2em] mb-2 mt-6 uppercase">Menu Kelola Data</p>
            <nav class="space-y-1.5">
                <a href="{{ route('admin.dashboard') }}" onclick="closeSidebar()" class="flex items-center px-4 py-3.5 rounded-2xl transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30 font-bold' : 'hover:bg-white/10 text-gray-300 hover:text-white font-medium' }}">
                    <svg class="w-5 h-5 mr-3 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span>Dashboard Admin</span>
                </a>
                <a href="{{ route('admin.court.index') }}" onclick="closeSidebar()" class="flex items-center px-4 py-3.5 rounded-2xl transition duration-200 {{ request()->routeIs('admin.court.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30 font-bold' : 'hover:bg-white/10 text-gray-300 hover:text-white font-medium' }}">
                    <svg class="w-5 h-5 mr-3 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span>Data Lapangan</span>
                </a>
                <a href="{{ route('admin.reservations') }}" onclick="closeSidebar()" class="flex items-center px-4 py-3.5 rounded-2xl transition duration-200 {{ request()->routeIs('admin.reservations', 'admin.booking.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30 font-bold' : 'hover:bg-white/10 text-gray-300 hover:text-white font-medium' }}">
                    <svg class="w-5 h-5 mr-3 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    <span>Kelola Reservasi</span>
                </a>
                <a href="{{ route('admin.calendar') }}" onclick="closeSidebar()" class="flex items-center px-4 py-3.5 rounded-2xl transition duration-200 {{ request()->routeIs('admin.calendar') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30 font-bold' : 'hover:bg-white/10 text-gray-300 hover:text-white font-medium' }}">
                    <svg class="w-5 h-5 mr-3 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Kalender Admin</span>
                </a>
                <a href="{{ route('admin.reviews.index') }}" onclick="closeSidebar()" class="flex items-center px-4 py-3.5 rounded-2xl transition duration-200 {{ request()->routeIs('admin.reviews.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30 font-bold' : 'hover:bg-white/10 text-gray-300 hover:text-white font-medium' }}">
                    <svg class="w-5 h-5 mr-3 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                    <span>Ulasan Pelanggan</span>
                </a>
            </nav>
        @else
            <p class="px-4 text-[10px] font-black text-white/40 tracking-[0.2em] mb-2 mt-6 uppercase">Menu Utama</p>
            <nav class="space-y-1.5">
                <a href="{{ route('user.dashboard') }}" onclick="closeSidebar()" class="flex items-center px-4 py-3.5 rounded-2xl transition duration-200 {{ request()->routeIs('user.dashboard') ? 'bg-gradient-to-r from-[#10B981] to-[#059669] text-white shadow-lg shadow-green-900/30 font-bold' : 'hover:bg-white/10 text-gray-300 hover:text-white font-medium' }}">
                    <svg class="w-5 h-5 mr-3 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span>Dashboard Saya</span>
                </a>
                <a href="{{ route('user.history') }}" onclick="closeSidebar()" class="flex items-center px-4 py-3.5 rounded-2xl transition duration-200 {{ request()->routeIs('user.history') ? 'bg-gradient-to-r from-[#10B981] to-[#059669] text-white shadow-lg shadow-green-900/30 font-bold' : 'hover:bg-white/10 text-gray-300 hover:text-white font-medium' }}">
                    <svg class="w-5 h-5 mr-3 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    <span>Riwayat Saya</span>
                </a>
                <a href="{{ route('user.calendar') }}" onclick="closeSidebar()" class="flex items-center px-4 py-3.5 rounded-2xl transition duration-200 {{ request()->routeIs('user.calendar') ? 'bg-gradient-to-r from-[#10B981] to-[#059669] text-white shadow-lg shadow-green-900/30 font-bold' : 'hover:bg-white/10 text-gray-300 hover:text-white font-medium' }}">
                    <svg class="w-5 h-5 mr-3 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Kalender Jadwal</span>
                </a>
            </nav>
        @endif

        <p class="px-4 text-[10px] font-black text-white/40 tracking-[0.2em] mb-2 mt-8 uppercase">Pengaturan</p>
        <nav class="space-y-1.5">
            <a href="{{ route('profile.edit') }}" onclick="closeSidebar()" class="flex items-center px-4 py-3.5 rounded-2xl transition duration-200 {{ request()->routeIs('profile.edit') ? 'bg-white/20 text-white shadow-lg font-bold' : 'hover:bg-white/10 text-gray-300 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 opacity-90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span>Profil Akun</span>
            </a>
        </nav>
    </div>

    <div class="p-4 bg-black/20 shrink-0 border-t border-white/5">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" onclick="closeSidebar()" class="w-full flex items-center justify-center px-4 py-3.5 text-red-400 font-bold hover:bg-red-500 hover:text-white rounded-xl transition duration-300 shadow-sm">
                <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar Aplikasi
            </button>
        </form>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.15); border-radius: 10px; }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.3); }
</style>
