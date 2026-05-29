<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Alfa Business' }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800 min-h-screen flex flex-col md:flex-row">

    <!-- HEADER MÓVIL (solo visible en mobile) -->
    <header class="md:hidden fixed top-0 left-0 right-0 bg-white border-b border-slate-100 z-50 flex items-center justify-between px-4 py-3 h-14">
        <div class="flex items-center gap-2">
            <div class="bg-indigo-600 p-1.5 rounded-lg text-white">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <span class="font-black text-base text-slate-900">Alfa</span>
        </div>
        <button id="menuToggle" class="p-2 rounded-lg hover:bg-slate-100 transition-all cursor-pointer" aria-label="Toggle menu">
            <svg id="menuIcon" class="h-6 w-6 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </header>

    <!-- OVERLAY MÓVIL -->
    <div id="mobileMenu" class="md:hidden fixed inset-0 bg-black/50 opacity-0 invisible transition-all duration-300 z-30 top-14"></div>

    <!-- SIDEBAR MÓVIL (deslizable) -->
    <aside id="sidebar" class="md:hidden fixed left-0 top-14 bottom-0 w-64 bg-white transform -translate-x-full transition-transform duration-300 z-40 overflow-y-auto">
        <div class="p-4 space-y-6">
            <!-- Logo Completo -->
            <div class="flex items-center gap-2">
                <div class="bg-indigo-600 p-2 rounded-xl text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <span class="font-extrabold text-lg text-slate-900">Alfa Business</span>
            </div>

            <!-- Profile Info -->
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                <h4 class="font-black text-slate-900 text-sm truncate">{{ Auth::user()->nombre }}</h4>
                <p class="text-2xs font-extrabold text-slate-400 uppercase tracking-widest mt-1">Rol: {{ Auth::user()->rol }}</p>
                @if(Auth::user()->rol === 'Asesor')
                    <p class="text-2xs font-semibold text-indigo-600 mt-1 bg-indigo-50/50 px-2 py-1 rounded inline-block truncate max-w-full">
                        {{ $teamName ?? 'Asesor Alfa' }}
                    </p>
                @elseif(Auth::user()->rol === 'Team Líder' && isset($team))
                    <p class="text-2xs font-semibold text-indigo-600 mt-1 bg-indigo-50/50 px-2 py-1 rounded inline-block truncate max-w-full">
                        Oficina: {{ $team->oficina->nombre ?? 'Santa Cruz' }}
                    </p>
                @endif
            </div>

            <!-- Nav Links -->
            <nav class="space-y-1">
                @if(Auth::user()->rol === 'Asesor')
                    <a href="{{ route('dashboard') }}" onclick="closeMobileMenu()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50' }} transition-all">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
                        </svg>
                        <span>Mi Dashboard</span>
                    </a>

                    <a href="{{ route('dashboard.reporte') }}" onclick="closeMobileMenu()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold {{ request()->routeIs('dashboard.reporte') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50' }} transition-all">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Parte Diario</span>
                    </a>

                    <a href="{{ route('dashboard.historial') }}" onclick="closeMobileMenu()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold {{ request()->routeIs('dashboard.historial') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50' }} transition-all">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Mi Historial</span>
                    </a>
                @elseif(Auth::user()->rol === 'Team Líder')
                    <a href="{{ route('dashboard') }}" onclick="closeMobileMenu()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50' }} transition-all">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
                        </svg>
                        <span>Monitoreo Equipo</span>
                    </a>
                @elseif(Auth::user()->rol === 'Director')
                    <a href="{{ route('dashboard') }}" onclick="closeMobileMenu()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50' }} transition-all">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Panel Directivo</span>
                    </a>
                @endif

                <a href="{{ route('profile.edit') }}" onclick="closeMobileMenu()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold {{ request()->routeIs('profile.edit') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50' }} transition-all">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Mi Perfil</span>
                </a>
            </nav>
        </div>

        <!-- Logout -->
        <div class="p-4 border-t border-slate-100 mt-auto sticky bottom-0 bg-white">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition-all cursor-pointer">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Cerrar Sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- SIDEBAR DESKTOP (visible solo en desktop) -->
    <aside class="hidden md:flex w-64 bg-white border-r border-slate-100 flex-col justify-between flex-shrink-0 min-h-screen overflow-y-auto sticky top-0 h-screen">
        <div class="p-6 space-y-8">
            <!-- Logo -->
            <div class="flex items-center gap-2">
                <div class="bg-indigo-600 p-2 rounded-xl text-white shadow-md shadow-indigo-150">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">Alfa Business</span>
            </div>

            <!-- Profile Info -->
            <div class="p-3 bg-slate-50/50 rounded-2xl border border-slate-100/50">
                <h4 class="font-black text-slate-900 text-sm tracking-tight truncate">{{ Auth::user()->nombre }}</h4>
                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-widest mt-0.5">{{ Auth::user()->rol }}</p>
                @if(Auth::user()->rol === 'Asesor')
                    <p class="text-xs font-semibold text-indigo-600 mt-1 max-w-full truncate">{{ $teamName ?? 'Asesor Alfa' }}</p>
                @elseif(Auth::user()->rol === 'Team Líder' && isset($team))
                    <p class="text-xs font-semibold text-indigo-600 mt-1 max-w-full truncate">Oficina: {{ $team->oficina->nombre ?? 'Santa Cruz' }}</p>
                @endif
            </div>

            <!-- Nav Links -->
            <nav class="space-y-1">
                @if(Auth::user()->rol === 'Asesor')
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100/30 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} transition-all">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
                        </svg>
                        <span>Mi Dashboard</span>
                    </a>

                    <a href="{{ route('dashboard.reporte') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('dashboard.reporte') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100/30 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} transition-all">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Enviar Parte Diario</span>
                    </a>

                    <a href="{{ route('dashboard.historial') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('dashboard.historial') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100/30 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} transition-all">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Mi Historial</span>
                    </a>
                @elseif(Auth::user()->rol === 'Team Líder')
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('dashboard') || request()->routeIs('team-leader.historial') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100/30 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} transition-all">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
                        </svg>
                        <span>Monitoreo Equipo</span>
                    </a>
                @elseif(Auth::user()->rol === 'Director')
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100/30 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} transition-all">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Panel Directivo</span>
                    </a>
                @endif

                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('profile.edit') ? 'bg-indigo-50 text-indigo-600 border border-indigo-100/30 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} transition-all">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Mi Perfil</span>
                </a>
            </nav>
        </div>

        <!-- Logout -->
        <div class="p-6 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-all cursor-pointer">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Cerrar Sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <main class="w-full md:flex-1 min-h-screen pt-14 md:pt-0 pb-6 md:pb-0 px-4 md:px-6 lg:px-8 py-6 md:py-8 overflow-y-auto">
        <!-- Success Alert -->
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800 text-xs md:text-sm font-bold flex items-center gap-2">
                <svg class="h-5 w-5 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Mobile sidebar toggler JS -->
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const mobileMenu = document.getElementById('mobileMenu');

        function openMobileMenu() {
            sidebar.classList.remove('-translate-x-full');
            mobileMenu.classList.remove('opacity-0', 'invisible');
        }

        function closeMobileMenu() {
            sidebar.classList.add('-translate-x-full');
            mobileMenu.classList.add('opacity-0', 'invisible');
        }

        if (menuToggle && sidebar && mobileMenu) {
            menuToggle.addEventListener('click', () => {
                if (sidebar.classList.contains('-translate-x-full')) {
                    openMobileMenu();
                } else {
                    closeMobileMenu();
                }
            });
            mobileMenu.addEventListener('click', closeMobileMenu);
        }
    </script>
</body>
</html>
