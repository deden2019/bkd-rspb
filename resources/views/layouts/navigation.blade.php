@php
    $settingActive = request()->routeIs('units.*', 'positions.*');
@endphp

<!-- Backdrop Mobile -->
<div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden"></div>

<!-- SIDEBAR KIRI (Gaya Portal IHC) -->
<aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 flex flex-col shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">
    <!-- Brand Header + Search Menu -->
    <div class="px-4 pt-4 pb-3 border-b border-slate-100">
        <div class="flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <x-application-logo class="block h-8 w-auto fill-current text-emerald-700 shrink-0" />
                <div class="leading-tight min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="font-bold text-slate-900 text-sm tracking-tight truncate">e-File RSPB</span>
                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-sky-50 text-sky-700 border border-sky-100 shrink-0">IHC</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5 truncate">Portal Kepegawaian</p>
                </div>
            </a>
            <button type="button" onclick="toggleSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Search Menu -->
        <div class="mt-3 relative">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
            </svg>
            <input
                id="sidebar-search"
                type="text"
                placeholder="Search menu..."
                oninput="filterSidebarMenu(this.value)"
                class="w-full pl-9 pr-3 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-700 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/15 transition"
            >
        </div>
    </div>

    <!-- Navigasi Utama -->
    <nav id="sidebar-nav" class="flex-1 overflow-y-auto px-3 py-3 space-y-1 text-[13px]">
        <a href="{{ route('dashboard') }}" data-menu-item
           class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('dashboard') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-sky-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('employees.index') }}" data-menu-item
           class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('employees.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('employees.*') ? 'text-sky-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Data Pegawai</span>
        </a>

        <a href="{{ route('documents.index') }}" data-menu-item
           class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('documents.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('documents.*') ? 'text-sky-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Dokumen</span>
        </a>

        <a href="{{ route('monitoring.str-sip') }}" data-menu-item
           class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('monitoring.str-sip') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('monitoring.str-sip') ? 'text-sky-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            <span>Monitoring STR/SIP</span>
        </a>

        @if (\Illuminate\Support\Facades\Route::has('reports.index'))
            <a href="{{ route('reports.index') }}" data-menu-item
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('reports.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('reports.*') ? 'text-sky-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Laporan</span>
            </a>
        @endif

        <!-- Setting Accordion (Unit & Posisi) -->
        <div data-menu-group class="pt-1">
            <button type="button" onclick="toggleSubmenu('submenu-setting', this)"
                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ $settingActive ? 'bg-sky-50/70 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <span class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0 {{ $settingActive ? 'text-sky-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Setting</span>
                </span>
                <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-150 {{ $settingActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div id="submenu-setting" class="mt-1 pl-7 space-y-1 {{ $settingActive ? '' : 'hidden' }}">
                <a href="{{ route('units.index') }}" data-menu-item
                   class="block px-3 py-1.5 rounded-md text-xs {{ request()->routeIs('units.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                    Unit
                </a>
                <a href="{{ route('positions.index') }}" data-menu-item
                   class="block px-3 py-1.5 rounded-md text-xs {{ request()->routeIs('positions.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                    Posisi
                </a>
            </div>
        </div>
    </nav>

    <!-- Profil User di Kiri Bawah -->
    @auth
    <div class="p-3 border-t border-slate-200 bg-slate-50/70">
        <div class="relative">
            <button type="button" onclick="toggleUserMenu()" class="w-full flex items-center justify-between p-2 rounded-lg hover:bg-white transition text-left">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-full bg-slate-800 text-white text-xs font-semibold flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                </svg>
            </button>

            <div id="user-menu-popover" class="hidden absolute bottom-full left-0 right-0 mb-1.5 bg-white border border-slate-200 rounded-lg shadow-lg py-1 z-50">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-1.5 text-xs text-slate-700 hover:bg-slate-50">
                    {{ __('Profile') }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-1.5 text-xs text-rose-600 hover:bg-rose-50 font-medium">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endauth
</aside>