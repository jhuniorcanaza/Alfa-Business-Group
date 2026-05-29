<x-dashboard-layout title="Alfa Business - Panel Directivo Global">

    <!-- Header -->
    <header class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Consola de Dirección</h1>
            <p class="text-xs font-semibold text-slate-400 mt-1">Supervisión en tiempo real, auditoría e infraestructura de red</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center text-2xs font-extrabold bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-xl border border-indigo-100 uppercase tracking-widest">
                Modo: Director Ejecutivo
            </span>
        </div>
    </header>

    <!-- Navigation Tabs -->
    <nav class="mb-6 flex border-b border-slate-200">
        <button id="consolidado-btn" onclick="showTab('consolidado')" class="tab-btn px-4 py-2.5 border-b-2 border-indigo-600 font-extrabold text-sm text-indigo-600 transition-all cursor-pointer">
            📊 Panel Consolidado
        </button>
        <button id="historicos-btn" onclick="showTab('historicos')" class="tab-btn px-4 py-2.5 border-b-2 border-transparent font-bold text-sm text-slate-500 hover:text-slate-800 transition-all cursor-pointer">
            📈 Auditoría de Reportes
        </button>
        <button id="gestion-btn" onclick="showTab('gestion')" class="tab-btn px-4 py-2.5 border-b-2 border-transparent font-bold text-sm text-slate-500 hover:text-slate-800 transition-all cursor-pointer">
            ⚙️ Personal & Sucursales
        </button>
        <button id="metas-btn" onclick="showTab('metas')" class="tab-btn px-4 py-2.5 border-b-2 border-transparent font-bold text-sm text-slate-500 hover:text-slate-800 transition-all cursor-pointer">
            🎯 KPI Config
        </button>
    </nav>

    <!-- ================= TAB 1: PANEL CONSOLIDADO ================= -->
    <div id="consolidado" class="tab-content space-y-6">

        <!-- Filters & Date Range Selection -->
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs">
            <form action="{{ route('dashboard') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
                <input type="hidden" name="active_tab" value="consolidado">
                
                <div class="flex-1 space-y-1.5 w-full">
                    <label for="filter_type" class="block text-2xs font-extrabold text-slate-400 uppercase tracking-wider">Período de Análisis</label>
                    <select name="filter_type" id="filter_type" onchange="toggleCustomDates(this.value)" class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-xs font-bold text-slate-700">
                        <option value="dia" {{ $filterType === 'dia' ? 'selected' : '' }}>Hoy ({{ Carbon\Carbon::today()->format('d/m') }})</option>
                        <option value="semana" {{ $filterType === 'semana' ? 'selected' : '' }}>Esta Semana (Acumulado)</option>
                        <option value="mes" {{ $filterType === 'mes' ? 'selected' : '' }}>Este Mes</option>
                        <option value="personalizado" {{ $filterType === 'personalizado' ? 'selected' : '' }}>Rango de Fechas...</option>
                    </select>
                </div>

                <div id="custom-dates" class="flex-1 flex gap-3 w-full {{ $filterType !== 'personalizado' ? 'hidden' : '' }}">
                    <div class="space-y-1.5 w-full">
                        <label for="fecha_inicio" class="block text-2xs font-extrabold text-slate-400 uppercase tracking-wider">Desde</label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio" value="{{ $startDate }}" class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-xs font-semibold">
                    </div>
                    <div class="space-y-1.5 w-full">
                        <label for="fecha_fin" class="block text-2xs font-extrabold text-slate-400 uppercase tracking-wider">Hasta</label>
                        <input type="date" name="fecha_fin" id="fecha_fin" value="{{ $endDate }}" class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-xs font-semibold">
                    </div>
                </div>

                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs py-3 px-5 rounded-xl transition-all shadow-xs cursor-pointer flex items-center gap-2 justify-center w-full md:w-auto">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                    <span>Filtrar Datos</span>
                </button>
            </form>
        </div>

        <!-- 1. EXECUTIVE STATS CARDS -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-2xs flex items-center gap-4">
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <span class="block text-2xs font-extrabold text-slate-400 uppercase tracking-wider">Oficinas Activas</span>
                    <span class="text-2xl font-black text-slate-800 tracking-tight">{{ $stats['oficinas'] }}</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-2xs flex items-center gap-4">
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <span class="block text-2xs font-extrabold text-slate-400 uppercase tracking-wider">Asesores Activos</span>
                    <span class="text-2xl font-black text-slate-800 tracking-tight">{{ $stats['asesores'] }}</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-2xs flex items-center gap-4">
                <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <span class="block text-2xs font-extrabold text-slate-400 uppercase tracking-wider">Team Líderes</span>
                    <span class="text-2xl font-black text-slate-800 tracking-tight">{{ $stats['lideres'] }}</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-2xs flex items-center gap-4">
                <div class="p-3 bg-rose-50 text-rose-600 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <span class="block text-2xs font-extrabold text-slate-400 uppercase tracking-wider">Partes de Hoy</span>
                    <span class="text-2xl font-black text-slate-800 tracking-tight">{{ $stats['reportes_hoy'] }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- COMPARATIVO POR SUCURSALES (OFICINAS) -->
            <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-4">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight">Rendimiento por Oficina</h3>
                    <p class="text-xs font-semibold text-slate-400">Rango: <span class="text-indigo-600 font-bold">{{ $startDate }}</span> a <span class="text-indigo-600 font-bold">{{ $endDate }}</span></p>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-2xs font-extrabold text-slate-400 uppercase tracking-wider">
                                <th class="p-3">Oficina / Sucursal</th>
                                <th class="p-3">Asesores</th>
                                <th class="p-3">Captaciones</th>
                                <th class="p-3">Cierres</th>
                                <th class="p-3">Visitas</th>
                                <th class="p-3">Llamadas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                            @foreach($officeComparison as $offComp)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="p-3 font-extrabold text-slate-900">{{ $offComp['nombre'] }}</td>
                                    <td class="p-3 text-slate-500 font-bold">{{ $offComp['asesores'] }}</td>
                                    <td class="p-3 text-indigo-600 font-extrabold">{{ $offComp['captaciones'] }}</td>
                                    <td class="p-3 font-black text-slate-850">{{ $offComp['cierres'] }}</td>
                                    <td class="p-3 text-slate-650">{{ $offComp['visitas'] }}</td>
                                    <td class="p-3 text-slate-650">{{ $offComp['llamadas'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PROFILING: CANDIDATOS A TEAM LEADER -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-4">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight flex items-center gap-2">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        Talent Profiling
                    </h3>
                    <p class="text-2xs font-semibold text-slate-400 uppercase tracking-wider">Candidatos a Líderes de Equipo</p>
                </div>

                <div class="space-y-3">
                    @forelse($candidates as $cand)
                        <div class="p-3 rounded-xl bg-indigo-50/50 border border-indigo-100 flex flex-col gap-1">
                            <div class="flex items-center justify-between">
                                <h4 class="font-black text-xs text-slate-900">{{ $cand['nombre'] }}</h4>
                                <span class="bg-indigo-100 text-indigo-700 text-3xs font-black px-2 py-0.5 rounded-full">Score Alto</span>
                            </div>
                            <p class="text-3xs font-semibold text-indigo-600 uppercase">{{ $cand['reason'] }}</p>
                            <div class="grid grid-cols-3 gap-2 mt-1.5 pt-1.5 border-t border-indigo-100/30 text-center">
                                <div>
                                    <span class="block text-3xs font-semibold text-slate-400">Captac.</span>
                                    <span class="text-xs font-black text-indigo-700">{{ $cand['captaciones'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-3xs font-semibold text-slate-400">Cierres</span>
                                    <span class="text-xs font-black text-indigo-700">{{ $cand['cierres'] }}</span>
                                </div>
                                <div>
                                    <span class="block text-3xs font-semibold text-slate-400">Llamadas</span>
                                    <span class="text-xs font-black text-indigo-700">{{ $cand['llamadas'] }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center rounded-xl border border-dashed border-slate-200">
                            <p class="text-xs font-semibold text-slate-400">No hay asesores postulantes con metas excepcionales en esta vista.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- GLOBAL ADVISOR RANKINGS -->
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-4">
            <div>
                <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight flex items-center gap-2">
                    <svg class="h-5 w-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Ranking de Alto Rendimiento
                </h3>
                <p class="text-xs font-semibold text-slate-400">Asesores ordenados por su total de captaciones (Letrero + Exclusiva)</p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-slate-100">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-2xs font-extrabold text-slate-400 uppercase tracking-wider">
                            <th class="p-3">Rango</th>
                            <th class="p-3">Asesor</th>
                            <th class="p-3">Captaciones</th>
                            <th class="p-3">Cierres</th>
                            <th class="p-3">Visitas</th>
                            <th class="p-3">Llamadas</th>
                            <th class="p-3">AlphaX</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                        @forelse($rankings as $idx => $rank)
                            <tr class="hover:bg-slate-50/50">
                                <td class="p-3 text-center">
                                    <span class="flex items-center justify-center font-black text-2xs text-slate-500 rounded-full bg-slate-100 h-5 w-5 {{ $idx == 0 ? 'bg-amber-100 text-amber-600' : '' }} {{ $idx == 1 ? 'bg-slate-200 text-slate-600' : '' }} {{ $idx == 2 ? 'bg-orange-100 text-orange-600' : '' }}">
                                        {{ $idx + 1 }}
                                    </span>
                                </td>
                                <td class="p-3 font-extrabold text-slate-900">{{ $rank->nombre }}</td>
                                <td class="p-3 font-black text-indigo-600">{{ $rank->captaciones }}</td>
                                <td class="p-3 font-black text-slate-800">{{ $rank->cierres }}</td>
                                <td class="p-3 text-slate-500">{{ $rank->visitas }}</td>
                                <td class="p-3 text-slate-500">{{ $rank->llamadas }}</td>
                                <td class="p-3 text-slate-500">{{ $rank->propiedades }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-slate-450">Ningún asesor ha enviado reportes para este rango.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- ================= TAB 2: HISTÓRICOS & AUDITORÍA ================= -->
    <div id="historicos" class="tab-content hidden space-y-6">
        
        <!-- Advanced Audit Filter Card -->
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs space-y-4">
            <h3 class="font-extrabold text-slate-800 text-sm uppercase tracking-wider flex items-center gap-2">
                <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                Auditoría Profunda de Reportes
            </h3>
            
            <form action="{{ route('dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <input type="hidden" name="active_tab" value="historicos">

                <div class="space-y-1.5">
                    <label for="hist_asesor_id" class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Filtrar Asesor</label>
                    <select name="hist_asesor_id" id="hist_asesor_id" class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-xs">
                        <option value="">-- Todos los Asesores --</option>
                        @foreach($users->where('rol', 'Asesor') as $a)
                            <option value="{{ $a->id }}" {{ request('hist_asesor_id') == $a->id ? 'selected' : '' }}>{{ $a->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="hist_oficina_id" class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Filtrar Oficina</label>
                    <select name="hist_oficina_id" id="hist_oficina_id" class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-xs">
                        <option value="">-- Todas las Oficinas --</option>
                        @foreach($officesList as $o)
                            <option value="{{ $o->id }}" {{ request('hist_oficina_id') == $o->id ? 'selected' : '' }}>{{ $o->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest font-sans">Rango de Fechas</label>
                    <div class="flex gap-2">
                        <input type="date" name="hist_fecha_inicio" value="{{ request('hist_fecha_inicio') }}" class="block w-full border-slate-200 rounded-xl text-2xs focus:ring-indigo-500 focus:border-indigo-500">
                        <input type="date" name="hist_fecha_fin" value="{{ request('hist_fecha_fin') }}" class="block w-full border-slate-200 rounded-xl text-2xs focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-2xs py-3 px-4 rounded-xl cursor-pointer shadow-xs text-center transition-all">
                        Aplicar Auditoría
                    </button>
                    <a href="{{ route('dashboard') }}?active_tab=historicos" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-2xs py-3 px-4 rounded-xl text-center transition-all">
                        Limpiar
                    </a>
                </div>
            </form>
        </div>

        <!-- Auditoría Results Table -->
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight">Expedientes Hallados</h3>
                    <p class="text-xs font-semibold text-slate-400">Total: <span class="text-slate-900 font-extrabold">{{ $historicalReports->count() }}</span> reportes en pantalla</p>
                </div>
                <div>
                    <button onclick="exportTableToCSV('audit-table', 'Reportes_Alfa_Business.csv')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs py-2.5 px-4 rounded-xl shadow-xs transition-all flex items-center gap-1.5 cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        Descargar Excel/CSV
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto rounded-xl border border-slate-100">
                <table id="audit-table" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-2xs font-extrabold text-slate-400 uppercase tracking-wider">
                            <th class="p-3">Fecha</th>
                            <th class="p-3">Asesor</th>
                            <th class="p-3">Oficina / Sucursal</th>
                            <th class="p-3 text-center">Visitas</th>
                            <th class="p-3 text-center">Captaciones</th>
                            <th class="p-3 text-center">Cierres</th>
                            <th class="p-3 text-center">Llamadas</th>
                            <th class="p-3 text-center">AlphaX</th>
                            <th class="p-3 text-center">Semáforo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                        @forelse($historicalReports as $rep)
                            <tr class="hover:bg-slate-50/50">
                                <td class="p-3 font-bold text-slate-900">{{ Carbon\Carbon::parse($rep->fecha)->format('d/m/Y') }}</td>
                                <td class="p-3 font-extrabold text-slate-800">{{ $rep->asesor->nombre ?? 'N/A' }}</td>
                                <td class="p-3 text-slate-500 font-bold">{{ $rep->equipo->oficina->nombre ?? 'Sin Oficina' }}</td>
                                <td class="p-3 text-center text-slate-700">{{ $rep->visitas_realizadas }}</td>
                                <td class="p-3 text-center text-indigo-600 font-extrabold">{{ $rep->captaciones_letrero + $rep->captaciones_exclusiva }}</td>
                                <td class="p-3 text-center text-slate-900 font-black">{{ $rep->cierres }}</td>
                                <td class="p-3 text-center">
                                    <span class="text-slate-700 font-bold block">{{ $rep->llamadas_realizadas }}</span>
                                    @if($rep->llamadas_realizadas > 0)
                                        <button onclick="showCalls('{{ $rep->id }}')" class="text-indigo-500 text-3xs font-extrabold underline block hover:text-indigo-700 mx-auto cursor-pointer">Ver Números</button>
                                        <div id="calls-popover-{{ $rep->id }}" class="hidden fixed bg-white border border-slate-200 rounded-xl p-3 shadow-lg z-50 text-left text-3xs font-bold max-w-xs space-y-1">
                                            <div class="flex justify-between items-center pb-1.5 mb-1.5 border-b border-slate-100">
                                                <span class="uppercase tracking-widest text-slate-400">Números Llamados</span>
                                                <button onclick="hideCalls('{{ $rep->id }}')" class="text-slate-400 hover:text-slate-650 cursor-pointer">✕</button>
                                            </div>
                                            @php
                                                $callsList = DB::table('reporte_llamadas')->where('reporte_diario_id', $rep->id)->pluck('numero_telefono');
                                            @endphp
                                            @forelse($callsList as $phone)
                                                <div class="text-slate-700 bg-slate-50 p-1 rounded border border-slate-100">📞 {{ $phone }}</div>
                                            @empty
                                                <div class="text-slate-450 italic">Sin registro telefónico</div>
                                            @endforelse
                                        </div>
                                    @endif
                                </td>
                                <td class="p-3 text-center text-slate-600">{{ $rep->propiedades_sistema }}</td>
                                <td class="p-3 text-center">
                                    <span class="inline-flex items-center rounded-md px-2.5 py-0.5 text-2xs font-extrabold uppercase border {{ $rep->semaforo['badge'] }}">
                                        {{ $rep->semaforo['color'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-6 text-center text-slate-450">No hay partes diarios en el sistema para los parámetros indicados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- ================= TAB 3: PERSONAL & INFRAESTRUCTURA ================= -->
    <div id="gestion" class="tab-content hidden space-y-6">
        
        <!-- Tab 3 navigation grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- COL 1: PERSONAL CORPORATIVO -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm space-y-5">
                
                <!-- Create User Card -->
                <div id="create_user_section">
                    <h3 class="font-extrabold text-slate-900 text-sm uppercase tracking-wider flex items-center gap-1.5 mb-3">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                        Crear Nuevo Usuario
                    </h3>
                    <form action="{{ route('dashboard.store') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="director_action" value="create_user">
                        <input type="hidden" name="active_tab" value="gestion">

                        <div class="space-y-1">
                            <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Nombre Completo</label>
                            <input type="text" name="nombre" required class="block w-full border-slate-200 rounded-xl text-xs" placeholder="Ej. Alejandra Valdivia">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Email Corporativo</label>
                            <input type="email" name="email" required class="block w-full border-slate-200 rounded-xl text-xs" placeholder="Ej. alejandra@alfa.com">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Contraseña</label>
                                <input type="password" name="password" required class="block w-full border-slate-200 rounded-xl text-xs" placeholder="Min. 6 caracteres">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Celular/Telf.</label>
                                <input type="text" name="telefono" class="block w-full border-slate-200 rounded-xl text-xs" placeholder="Ej. +59170098221">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Rol asignado</label>
                                <select name="rol" required class="block w-full border-slate-200 rounded-xl text-xs font-bold">
                                    <option value="Asesor">Asesor</option>
                                    <option value="Team Líder">Team Líder</option>
                                    <option value="Director">Director</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Estatus Inicial</label>
                                <select name="activo" required class="block w-full border-slate-200 rounded-xl text-xs font-bold text-emerald-600">
                                    <option value="1" class="text-emerald-650">Activo (Habilitado)</option>
                                    <option value="0" class="text-rose-650">Inactivo (Suspendido)</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs py-2.5 px-4 rounded-xl cursor-pointer shadow-xs transition-all">
                            Registrar Cuenta
                        </button>
                    </form>
                </div>

                <!-- Edit User Card (Hidden initially) -->
                <div id="edit_user_section" class="hidden p-4 rounded-xl bg-amber-50/50 border border-amber-100">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-extrabold text-amber-850 text-sm uppercase tracking-wider flex items-center gap-1.5">
                            ✏️ Editar Usuario
                        </h3>
                        <button onclick="cancelEditUser()" class="text-amber-550 text-xs font-bold cursor-pointer">Cancelar</button>
                    </div>
                    <form action="{{ route('dashboard.store') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="director_action" value="update_user">
                        <input type="hidden" name="active_tab" value="gestion">
                        <input type="hidden" name="user_id" id="edit_user_id">

                        <div class="space-y-1">
                            <label class="block text-3xs font-black text-amber-800 uppercase tracking-widest">Nombre Completo</label>
                            <input type="text" name="nombre" id="edit_nombre" required class="block w-full border-slate-200 rounded-xl text-xs bg-white">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-3xs font-black text-amber-800 uppercase tracking-widest">Email Corporativo</label>
                            <input type="email" name="email" id="edit_email" required class="block w-full border-slate-200 rounded-xl text-xs bg-white">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-amber-800 uppercase tracking-widest">Nueva Clave (Opc.)</label>
                                <input type="password" name="password" class="block w-full border-slate-200 rounded-xl text-xs bg-white" placeholder="Dejar vacío si no cambia">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-amber-800 uppercase tracking-widest">Celular/Telf.</label>
                                <input type="text" name="telefono" id="edit_telefono" class="block w-full border-slate-200 rounded-xl text-xs bg-white">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-amber-800 uppercase tracking-widest">Rol</label>
                                <select name="rol" id="edit_rol" required class="block w-full border-slate-200 rounded-xl text-xs font-bold bg-white">
                                    <option value="Asesor">Asesor</option>
                                    <option value="Team Líder">Team Líder</option>
                                    <option value="Director">Director</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-amber-800 uppercase tracking-widest">Estatus</label>
                                <select name="activo" id="edit_activo" required class="block w-full border-slate-200 rounded-xl text-xs font-bold bg-white text-slate-800">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-xs py-2.5 px-4 rounded-xl cursor-pointer shadow-xs transition-all">
                            Actualizar Cuenta
                        </button>
                    </form>
                </div>

                <!-- Account List -->
                <div class="space-y-2">
                    <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Cuentas Registradas ({{ $users->count() }})</label>
                    <div class="space-y-2 max-h-96 overflow-y-auto pr-1">
                        @foreach($users as $usr)
                            <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-between hover:bg-slate-100/50 transition-all">
                                <div>
                                    <h4 class="font-extrabold text-xs text-slate-800">{{ $usr->nombre }}</h4>
                                    <p class="text-3xs font-semibold text-slate-450">{{ $usr->rol }} | {{ $usr->telefono ?? 'S/T' }}</p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button onclick="editUser('{{ $usr->id }}', '{{ addslashes($usr->nombre) }}', '{{ $usr->email }}', '{{ $usr->telefono }}', '{{ $usr->rol }}', {{ $usr->activo ? 1 : 0 }})" class="p-1 text-slate-500 hover:text-indigo-600 hover:bg-white rounded border border-transparent hover:border-slate-200 cursor-pointer">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                    </button>
                                    <form action="{{ route('dashboard.store') }}" method="POST" onsubmit="return confirm('¿Está seguro de cambiar el estatus de {{ $usr->nombre }}?')" class="inline">
                                        @csrf
                                        <input type="hidden" name="director_action" value="toggle_user">
                                        <input type="hidden" name="active_tab" value="gestion">
                                        <input type="hidden" name="user_id" value="{{ $usr->id }}">
                                        <button type="submit" class="p-1 rounded border border-transparent cursor-pointer {{ $usr->activo ? 'text-emerald-500 hover:text-rose-500 hover:bg-rose-50 hover:border-rose-100' : 'text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 hover:border-emerald-100' }}">
                                            @if($usr->activo)
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                            @else
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                            @endif
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- COL 2: GESTIÓN DE OFICINAS / SUCURSALES -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm space-y-5">
                
                <!-- Create Office -->
                <div id="create_office_section">
                    <h3 class="font-extrabold text-slate-900 text-sm uppercase tracking-wider flex items-center gap-1.5 mb-3">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" /></svg>
                        Crear Sucursal
                    </h3>
                    <form action="{{ route('dashboard.store') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="director_action" value="create_office">
                        <input type="hidden" name="active_tab" value="gestion">

                        <div class="space-y-1">
                            <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Nombre de Oficina</label>
                            <input type="text" name="nombre" required class="block w-full border-slate-200 rounded-xl text-xs" placeholder="Ej. Santa Cruz Central">
                        </div>

                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs py-2.5 px-4 rounded-xl cursor-pointer shadow-xs transition-all">
                            Registrar Sucursal
                        </button>
                    </form>
                </div>

                <!-- Edit Office (Hidden initially) -->
                <div id="edit_office_section" class="hidden p-4 rounded-xl bg-amber-50/50 border border-amber-100">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-extrabold text-amber-850 text-sm uppercase tracking-wider flex items-center gap-1.5">
                            ✏️ Editar Oficina
                        </h3>
                        <button onclick="cancelEditOffice()" class="text-amber-550 text-xs font-bold cursor-pointer">Cancelar</button>
                    </div>
                    <form action="{{ route('dashboard.store') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="director_action" value="update_office">
                        <input type="hidden" name="active_tab" value="gestion">
                        <input type="hidden" name="oficina_id" id="edit_oficina_id">

                        <div class="space-y-1">
                            <label class="block text-3xs font-black text-amber-800 uppercase tracking-widest">Nombre de Oficina</label>
                            <input type="text" name="nombre" id="edit_oficina_nombre" required class="block w-full border-slate-200 rounded-xl text-xs bg-white">
                        </div>

                        <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-xs py-2.5 px-4 rounded-xl cursor-pointer shadow-xs transition-all">
                            Guardar Nombre
                        </button>
                    </form>
                </div>

                <!-- Office List -->
                <div class="space-y-2">
                    <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Sucursales Activas ({{ $officesList->count() }})</label>
                    <div class="space-y-2 max-h-96 overflow-y-auto pr-1">
                        @foreach($officesList as $off)
                            <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-between hover:bg-slate-100/50 transition-all">
                                <span class="font-extrabold text-xs text-slate-800">{{ $off->nombre }}</span>
                                <button onclick="editOffice('{{ $off->id }}', '{{ addslashes($off->nombre) }}')" class="p-1 text-slate-500 hover:text-indigo-600 hover:bg-white rounded border border-transparent hover:border-slate-200 cursor-pointer">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- COL 3: INFRAESTRUCTURA Y ASIGNACIONES -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm space-y-5">
                
                <!-- Assign Leader to Office -->
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm uppercase tracking-wider flex items-center gap-1.5 mb-3">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" /></svg>
                        Vincular Team Líder
                    </h3>
                    <form action="{{ route('dashboard.store') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="director_action" value="assign_leader_office">
                        <input type="hidden" name="active_tab" value="gestion">

                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Team Líder</label>
                                <select name="team_lider_id" required class="block w-full border-slate-200 rounded-xl text-xs font-bold">
                                    @foreach($leadersList as $tl)
                                        <option value="{{ $tl->id }}">{{ $tl->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Destino Oficina</label>
                                <select name="oficina_id" required class="block w-full border-slate-200 rounded-xl text-xs font-bold">
                                    @foreach($officesList as $o)
                                        <option value="{{ $o->id }}">{{ $o->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs py-2 px-4 rounded-xl cursor-pointer shadow-xs transition-all">
                            Asignar Líder
                        </button>
                    </form>
                </div>

                <!-- Assign Advisor to Team -->
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm uppercase tracking-wider flex items-center gap-1.5 mb-3">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        Vincular Asesor a Equipo
                    </h3>
                    <form action="{{ route('dashboard.store') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="director_action" value="assign_asesor_team">
                        <input type="hidden" name="active_tab" value="gestion">

                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Asesor Habilitado</label>
                                <select name="asesor_id" required class="block w-full border-slate-200 rounded-xl text-xs font-bold">
                                    @foreach($users->where('rol', 'Asesor')->where('activo', 1) as $a)
                                        <option value="{{ $a->id }}">{{ $a->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Equipo Destino (Líder)</label>
                                <select name="equipo_id" required class="block w-full border-slate-200 rounded-xl text-xs font-bold">
                                    @foreach($teamEquiposList as $te)
                                        <option value="{{ $te->id }}">{{ $te->teamLider->nombre }} ({{ $te->oficina->nombre }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs py-2 px-4 rounded-xl cursor-pointer shadow-xs transition-all">
                            Asignar Asesor
                        </button>
                    </form>
                </div>

                <!-- Structural hierarchy map -->
                <div class="space-y-3">
                    <label class="block text-3xs font-black text-slate-400 uppercase tracking-widest">Organigrama Alfa Business</label>
                    <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                        @foreach($teamEquiposList as $te)
                            <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl space-y-2">
                                <div class="flex items-center justify-between border-b border-slate-200/50 pb-1.5">
                                    <div>
                                        <h5 class="font-extrabold text-2xs text-slate-900">👑 {{ $te->teamLider->nombre }}</h5>
                                        <p class="text-3xs font-semibold text-indigo-600 uppercase">{{ $te->oficina->nombre }}</p>
                                    </div>
                                    <span class="bg-indigo-50 text-indigo-700 text-3xs font-black px-2 py-0.5 rounded border border-indigo-100">Equipo</span>
                                </div>
                                <div class="space-y-1 pl-3 border-l-2 border-slate-350">
                                    @php
                                        $teamAdvisors = $asesorEquiposList->where('equipo_id', $te->id);
                                    @endphp
                                    @forelse($teamAdvisors as $ta)
                                        <div class="text-3xs font-bold text-slate-650 flex items-center justify-between">
                                            <span>💼 {{ $ta->asesor->nombre ?? 'Desconocido' }}</span>
                                            @if(!($ta->asesor->activo ?? false))
                                                <span class="text-rose-500 font-extrabold uppercase text-4xs">Inactivo</span>
                                            @endif
                                        </div>
                                    @empty
                                        <p class="text-3xs italic text-slate-400">Sin asesores vinculados</p>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach

                        @if($unassignedAdvisors->count() > 0)
                            <div class="p-3 bg-rose-50/50 border border-rose-100 rounded-xl space-y-2">
                                <h5 class="font-extrabold text-2xs text-rose-900 border-b border-rose-100 pb-1.5">⚠️ Asesores sin Líder</h5>
                                <div class="space-y-1 pl-1">
                                    @foreach($unassignedAdvisors as $ua)
                                        <div class="text-3xs font-bold text-rose-750">💼 {{ $ua->nombre }}</div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- ================= TAB 4: METAS & SEMÁFOROS (KPIS) ================= -->
    <div id="metas" class="tab-content hidden space-y-6">
        
        <div class="max-w-xl mx-auto bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-6">
            <div>
                <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight flex items-center gap-2">
                    <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Umbrales del Semáforo de Captaciones
                </h3>
                <p class="text-xs font-semibold text-slate-400 mt-1">Configuración paramétrica global que regula los colores de los asesores</p>
            </div>

            <form action="{{ route('dashboard') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="director_action" value="update_kpis">
                <input type="hidden" name="active_tab" value="metas">
                
                <!-- Meta semanal -->
                <div class="space-y-1.5">
                    <label for="meta_captaciones_semanal" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">Meta Captaciones Semanal (Umbral Verde)</label>
                    <input type="number" name="meta_captaciones_semanal" id="meta_captaciones_semanal" value="{{ $kpi->meta_captaciones_semanal }}" min="1" required class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold">
                    <span class="block text-3xs font-semibold text-slate-400">Total acumulado de captaciones (Con letrero + Exclusiva) requerido semanalmente para calificar en estatus óptimo.</span>
                </div>

                <!-- Umbral Rojo -->
                <div class="space-y-1.5">
                    <label for="porcentaje_umbral_rojo" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">Límite Umbral Rojo (%)</label>
                    <input type="number" name="porcentaje_umbral_rojo" id="porcentaje_umbral_rojo" value="{{ number_format($kpi->porcentaje_umbral_rojo, 0) }}" min="1" max="99" required class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold">
                    <span class="block text-3xs font-semibold text-slate-400">Todo avance por debajo de este porcentaje del objetivo semanal activará el Semáforo Rojo (Peligro).</span>
                </div>

                <!-- Umbral Amarillo -->
                <div class="space-y-1.5">
                    <label for="porcentaje_umbral_amarillo" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">Límite Umbral Amarillo (%)</label>
                    <input type="number" name="porcentaje_umbral_amarillo" id="porcentaje_umbral_amarillo" value="{{ number_format($kpi->porcentaje_umbral_amarillo, 0) }}" min="1" max="100" required class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold">
                    <span class="block text-3xs font-semibold text-slate-400">Todo avance comprendido entre el Rojo y este porcentaje activará el Semáforo Amarillo (Alerta).</span>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-sm py-3 px-4 rounded-xl shadow-sm hover:shadow-md transition-all cursor-pointer">
                        Actualizar Parámetros Globales
                    </button>
                </div>
            </form>
        </div>

    </div>

    <!-- Client-Side Exporter, Popover and Tab Handler Script -->
    <script>
        function showTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.getElementById(tabId).classList.remove('hidden');

            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('border-indigo-600', 'text-indigo-600', 'font-extrabold');
                btn.classList.add('border-transparent', 'text-slate-500', 'font-bold');
            });
            
            const activeBtn = document.getElementById(tabId + '-btn');
            if (activeBtn) {
                activeBtn.classList.remove('border-transparent', 'text-slate-500', 'font-bold');
                activeBtn.classList.add('border-indigo-600', 'text-indigo-600', 'font-extrabold');
            }
            
            // Set tab in URL without reload
            const url = new URL(window.location);
            url.searchParams.set('active_tab', tabId);
            window.history.pushState({}, '', url);
        }

        function toggleCustomDates(value) {
            const customDatesDiv = document.getElementById('custom-dates');
            if (value === 'personalizado') {
                customDatesDiv.classList.remove('hidden');
            } else {
                customDatesDiv.classList.add('hidden');
            }
        }

        // Popover calls
        function showCalls(reportId) {
            // Hide all popovers first
            document.querySelectorAll('[id^="calls-popover-"]').forEach(el => el.classList.add('hidden'));
            
            const popover = document.getElementById('calls-popover-' + reportId);
            const button = event.target;
            const rect = button.getBoundingClientRect();
            
            popover.classList.remove('hidden');
            popover.style.top = (window.scrollY + rect.bottom + 8) + 'px';
            popover.style.left = (window.scrollX + rect.left - 50) + 'px';
        }

        function hideCalls(reportId) {
            document.getElementById('calls-popover-' + reportId).classList.add('hidden');
        }

        // CSV Table Exporter
        function exportTableToCSV(tableId, filename) {
            let csv = [];
            let rows = document.querySelectorAll("#" + tableId + " tr");
            
            for (let i = 0; i < rows.length; i++) {
                let row = [], cols = rows[i].querySelectorAll("td, th");
                
                for (let j = 0; j < cols.length; j++) {
                    // clean text
                    let text = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").trim();
                    // exclude Popover close button text if it exists
                    text = text.replace(/✕/g, "").trim();
                    text = text.replace(/Ver Números/g, "").trim();
                    // escape double quotes
                    text = text.replace(/"/g, '""');
                    row.push('"' + text + '"');
                }
                
                csv.push(row.join(";"));
            }

            let csvFile = new Blob(["\ufeff" + csv.join("\n")], {type: "text/csv;charset=utf-8;"});
            let downloadLink = document.createElement("a");
            downloadLink.download = filename;
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }

        // User management dynamic binding
        function editUser(id, nombre, email, telefono, rol, activo) {
            document.getElementById('edit_user_section').classList.remove('hidden');
            document.getElementById('create_user_section').classList.add('hidden');
            
            document.getElementById('edit_user_id').value = id;
            document.getElementById('edit_nombre').value = nombre;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_telefono').value = telefono;
            document.getElementById('edit_rol').value = rol;
            document.getElementById('edit_activo').value = activo ? '1' : '0';
            
            document.getElementById('edit_user_section').scrollIntoView({ behavior: 'smooth' });
        }

        function cancelEditUser() {
            document.getElementById('edit_user_section').classList.add('hidden');
            document.getElementById('create_user_section').classList.remove('hidden');
        }

        // Office management dynamic binding
        function editOffice(id, nombre) {
            document.getElementById('edit_office_section').classList.remove('hidden');
            document.getElementById('create_office_section').classList.add('hidden');
            
            document.getElementById('edit_oficina_id').value = id;
            document.getElementById('edit_oficina_nombre').value = nombre;
        }

        function cancelEditOffice() {
            document.getElementById('edit_office_section').classList.add('hidden');
            document.getElementById('create_office_section').classList.remove('hidden');
        }

        // Active tab recovery on DOM load
        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('active_tab') || 'consolidado';
            showTab(activeTab);
        });
    </script>

</x-dashboard-layout>
