{{-- Partial: Sidebar del Portal Asesor --}}
{{-- Uso: @include('dashboard.asesor._sidebar', ['active' => 'dashboard', 'teamName' => $teamName]) --}}

<!-- ===== MOBILE HEADER ===== -->
<header class="lg:hidden sticky top-0 z-40 bg-white border-b border-slate-100 flex items-center justify-between px-4 h-14 shadow-sm">
    <div class="flex items-center gap-2">
        <div class="bg-indigo-600 p-1.5 rounded-lg text-white">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
        </div>
        <span class="font-extrabold text-base text-slate-900">Alfa Business</span>
    </div>
    <button onclick="toggleSidebar()" class="p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors cursor-pointer" aria-label="Abrir menú">
        <svg id="iconHamburger" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg id="iconX" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</header>

<!-- Dark overlay for mobile -->
<div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>

<!-- ===== SIDEBAR ===== -->
<aside id="sidebar"
    class="fixed top-0 left-0 z-40 h-full w-72 bg-white border-r border-slate-100 flex flex-col justify-between
           -translate-x-full lg:translate-x-0 lg:static lg:h-auto lg:min-h-screen
           transition-transform duration-300 ease-in-out">

    <div class="p-6 space-y-7 overflow-y-auto flex-1">
        <!-- Logo -->
        <div class="flex items-center gap-2 pt-2 lg:pt-0">
            <div class="bg-indigo-600 p-2 rounded-xl text-white shadow-md">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <span class="font-extrabold text-xl tracking-tight text-slate-900">Alfa Business</span>
        </div>

        <!-- Profile Card -->
        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                    <span class="text-indigo-600 font-extrabold text-base">{{ substr(Auth::user()->nombre, 0, 1) }}</span>
                </div>
                <div class="min-w-0">
                    <h4 class="font-black text-slate-900 text-sm truncate">{{ Auth::user()->nombre }}</h4>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Asesor</p>
                </div>
            </div>
            <p class="text-xs font-semibold text-indigo-600 mt-3 bg-indigo-50 px-3 py-1.5 rounded-lg border border-indigo-100 truncate">
                📍 {{ $teamName ?? 'Sin equipo asignado' }}
            </p>
        </div>

        <!-- Nav Links -->
        <nav class="space-y-1">
            @php $navActive = $active ?? 'dashboard'; @endphp

            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all
                       {{ $navActive === 'dashboard' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-slate-500 hover:text-indigo-600 hover:bg-indigo-50' }}">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
                </svg>
                Mi Dashboard
            </a>

            <a href="{{ route('dashboard.reporte') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all
                       {{ $navActive === 'reporte' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-slate-500 hover:text-indigo-600 hover:bg-indigo-50' }}">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Enviar Parte Diario
            </a>

            <a href="{{ route('dashboard.historial') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all
                       {{ $navActive === 'historial' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-slate-500 hover:text-indigo-600 hover:bg-indigo-50' }}">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Mi Historial
            </a>
        </nav>
    </div>

    <!-- Logout -->
    <div class="p-6 border-t border-slate-100 flex-shrink-0">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-all cursor-pointer">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Cerrar Sesión
            </button>
        </form>
    </div>
</aside>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const hamburger = document.getElementById('iconHamburger');
        const close = document.getElementById('iconX');
        const isOpen = !sidebar.classList.contains('-translate-x-full');
        if (isOpen) {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            hamburger.classList.remove('hidden');
            close.classList.add('hidden');
        } else {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            hamburger.classList.add('hidden');
            close.classList.remove('hidden');
        }
    }
</script>
