<x-dashboard-layout title="Alfa Business - Monitoreo de Asesores" :team="$team ?? null">
    <div class="space-y-6">

            @if(isset($error))
                <!-- Error State -->
                <div class="bg-white rounded-2xl p-8 text-center border border-slate-100 shadow-sm space-y-4">
                    <div class="inline-flex items-center justify-center bg-rose-50 text-rose-500 rounded-full p-4 border border-rose-100">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900">Equipo no asignado</h3>
                    <p class="text-slate-500 text-sm max-w-md mx-auto">{{ $error }}</p>
                </div>
            @else

                <!-- 1. HEADER & ALERTA ACTIVIDAD -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2 bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 rounded-2xl p-6 shadow-xl text-white relative overflow-hidden flex flex-col justify-between">
                        <div class="absolute top-0 right-0 h-32 w-32 translate-x-8 -translate-y-8 rounded-full bg-indigo-500/10 blur-2xl"></div>
                        <div class="relative z-10 space-y-2">
                            <p class="text-indigo-400 font-bold text-xs uppercase tracking-widest">Alfa Business Group — Santa Cruz</p>
                            <h1 class="text-2xl sm:text-3xl font-black">¡Hola, {{ Auth::user()->nombre }}! 📈</h1>
                            <p class="text-slate-300 text-sm font-medium">
                                Oficina: <strong class="text-white">{{ $team->oficina->nombre }}</strong>
                            </p>
                        </div>
                    </div>

                    <!-- ALERTA DE REPORTES FALTIANTES -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col justify-between relative overflow-hidden {{ $missingCount > 0 ? 'border-rose-100 shadow-rose-100/10' : '' }}">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Control del Día</h4>
                            @if($missingCount > 0)
                                <span class="flex h-3 w-3 relative">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
                                </span>
                            @else
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                            @endif
                        </div>

                        <div class="mt-4 space-y-1">
                            @if($missingCount > 0)
                                <span class="text-3xl font-black text-rose-600">{{ $missingCount }}</span>
                                <p class="text-xs font-extrabold text-slate-700">Asesores sin reportar hoy</p>
                                <p class="text-3xs font-semibold text-slate-400">Te recomendamos recordarles su reporte diario.</p>
                            @else
                                <span class="text-3xl font-black text-emerald-500">¡Equipo al Día!</span>
                                <p class="text-xs font-extrabold text-slate-700">Todos los reportes diarios recibidos</p>
                                <p class="text-3xs font-semibold text-slate-400">Excelente nivel de compromiso hoy.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 2. TOTALES ACUMULADOS SEMANALES DEL EQUIPO -->
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-4">
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight flex items-center gap-2">
                        <svg class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
                        </svg>
                        Acumulado Semanal del Equipo (Totales)
                    </h3>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                        <!-- Captaciones -->
                        <div class="p-4 bg-indigo-50/50 rounded-2xl border border-indigo-100/50 flex flex-col justify-between">
                            <span class="text-2xs font-bold text-indigo-500 uppercase tracking-widest">Captaciones Totales</span>
                            <span class="text-2xl font-black text-indigo-950 mt-1">{{ $teamStats['captaciones'] }}</span>
                        </div>
                        <!-- Visitas -->
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col justify-between">
                            <span class="text-2xs font-bold text-slate-500 uppercase tracking-widest">Visitas</span>
                            <span class="text-2xl font-black text-slate-800 mt-1">{{ $teamStats['visitas'] }}</span>
                        </div>
                        <!-- Cierres -->
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col justify-between">
                            <span class="text-2xs font-bold text-slate-500 uppercase tracking-widest">Cierres</span>
                            <span class="text-2xl font-black text-slate-800 mt-1">{{ $teamStats['cierres'] }}</span>
                        </div>
                        <!-- Letreros -->
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col justify-between">
                            <span class="text-2xs font-bold text-slate-500 uppercase tracking-widest">Con Letrero</span>
                            <span class="text-2xl font-black text-slate-800 mt-1">{{ $teamStats['letreros'] }}</span>
                        </div>
                        <!-- Exclusivas -->
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col justify-between">
                            <span class="text-2xs font-bold text-slate-500 uppercase tracking-widest">Con Exclusiva</span>
                            <span class="text-2xl font-black text-slate-800 mt-1">{{ $teamStats['exclusivas'] }}</span>
                        </div>
                        <!-- Propiedades AlphaX -->
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col justify-between">
                            <span class="text-2xs font-bold text-slate-500 uppercase tracking-widest">En AlphaX</span>
                            <span class="text-2xl font-black text-slate-800 mt-1">{{ $teamStats['propiedades'] }}</span>
                        </div>
                    </div>
                </div>

                <!-- 3. MONITOREO DE ASESORES (TABLA EN TIEMPO REAL) -->
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm overflow-hidden space-y-4">
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight">Estatus Operativo del Equipo</h3>
                        <p class="text-xs font-semibold text-slate-400">Verifica en tiempo real los indicadores diarios de tus asesores.</p>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100 text-2xs font-extrabold text-slate-400 uppercase tracking-wider">
                                    <th class="p-3">Asesor</th>
                                    <th class="p-3 text-center">Hoy</th>
                                    <th class="p-3">Detalle Hoy</th>
                                    <th class="p-3">Semáforo Semanal</th>
                                    <th class="p-3">Visitas Semanales</th>
                                    <th class="p-3">Cierres Semanales</th>
                                    <th class="p-3">Llamadas Semanales</th>
                                    <th class="p-3 text-right">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                                @forelse($monitoreo as $item)
                                    <tr class="hover:bg-slate-50/50">
                                        <!-- Nombre y contacto -->
                                        <td class="p-3">
                                            <p class="text-slate-900 font-extrabold text-sm">{{ $item['nombre'] }}</p>
                                            <p class="text-3xs font-semibold text-slate-400">Telf: {{ $item['telefono'] ?? 'Sin teléfono' }}</p>
                                        </td>
                                        
                                        <!-- Reportó hoy -->
                                        <td class="p-3 text-center">
                                            @if($item['reporto_hoy'])
                                                <span class="inline-flex items-center justify-center h-6 w-6 rounded-full bg-emerald-50 text-emerald-500 border border-emerald-100">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center h-6 w-6 rounded-full bg-rose-50 text-rose-500 border border-rose-100">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Detalle hoy -->
                                        <td class="p-3 text-slate-500">
                                            @if($item['reporto_hoy'])
                                                <div class="grid grid-cols-3 gap-x-2 gap-y-0.5 text-2xs">
                                                    <span>Vis: <strong class="text-slate-800">{{ $item['detalles_hoy']->visitas_realizadas }}</strong></span>
                                                    <span>Lla: <strong class="text-slate-800">{{ $item['detalles_hoy']->llamadas_realizadas }}</strong></span>
                                                    <span>Cie: <strong class="text-slate-800">{{ $item['detalles_hoy']->cierres }}</strong></span>
                                                    <span>Let: <strong class="text-slate-800">{{ $item['detalles_hoy']->captaciones_letrero }}</strong></span>
                                                    <span>Exc: <strong class="text-slate-800">{{ $item['detalles_hoy']->captaciones_exclusiva }}</strong></span>
                                                    <span>Sys: <strong class="text-slate-800">{{ $item['detalles_hoy']->propiedades_sistema }}</strong></span>
                                                </div>
                                            @else
                                                <span class="text-rose-500 italic text-2xs font-extrabold">Pendiente de envío</span>
                                            @endif
                                        </td>

                                        <!-- Semáforo Semanal -->
                                        <td class="p-3">
                                            <div class="flex items-center gap-2">
                                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-2xs font-black uppercase {{ $item['badge'] }}">
                                                    {{ $item['color_semaforo'] }}
                                                </span>
                                                <span class="text-slate-800 font-extrabold">
                                                    {{ $item['total_captaciones'] }} capt.
                                                </span>
                                            </div>
                                        </td>

                                        <!-- Visitas Semanales -->
                                        <td class="p-3 text-slate-800">
                                            {{ $item['acumulado_semanal']->visitas ?? 0 }}
                                        </td>

                                        <!-- Cierres Semanales -->
                                        <td class="p-3 text-slate-900 font-black">
                                            {{ $item['acumulado_semanal']->cierres ?? 0 }}
                                        </td>

                                        <!-- Llamadas Semanales -->
                                        <td class="p-3 text-slate-800">
                                            {{ $item['acumulado_semanal']->llamadas ?? 0 }}
                                        </td>

                                        <!-- Acciones Directas -->
                                        <td class="p-3 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('team-leader.historial', $item['id']) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-600 text-2xs font-extrabold px-3 py-1.5 border border-indigo-100 transition-all">
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Historial
                                                </a>
                                                @if($item['telefono'])
                                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item['telefono']) }}?text=Hola%20{{ urlencode($item['nombre']) }},%20recuerda%20enviar%20tu%20reporte%20diario%20de%20hoy%20por%20favor." target="_blank" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-600 text-2xs font-extrabold px-3 py-1.5 border border-emerald-100 transition-all">
                                                        <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.863-9.864.001-2.636-1.023-5.11-2.884-6.974C16.69 1.898 14.216.87 11.581.869 6.137.869 1.719 5.287 1.716 10.73c-.001 1.67.439 3.3 1.272 4.733l-.979 3.578 3.638-.954zm10.934-7.506c-.328-.164-1.94-.959-2.24-1.07-.3-.11-.518-.165-.738.165-.219.33-.852 1.07-1.043 1.29-.19.219-.382.246-.71.082-.328-.164-1.386-.511-2.64-1.631-.975-.87-1.633-1.947-1.824-2.275-.19-.328-.02-.505.144-.668.148-.147.328-.382.493-.574.164-.192.219-.328.328-.547.11-.219.055-.411-.027-.574-.082-.164-.738-1.782-1.01-2.44-.266-.64-.537-.552-.738-.562-.19-.01-.41-.01-.628-.01s-.574.082-.875.411c-.3.33-1.15 1.123-1.15 2.74s1.203 3.178 1.368 3.4c.164.219 2.37 3.619 5.74 5.076.802.346 1.428.553 1.917.708.805.256 1.54.219 2.119.133.64-.096 1.94-.794 2.21-1.562.272-.767.272-1.424.19-1.562-.081-.137-.3-.219-.628-.382z" />
                                                        </svg>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="p-6 text-center text-slate-400">No hay asesores activos asignados a tu equipo en este momento.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 4. RANKING DE ASESORES DESTACADOS -->
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-4">
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight flex items-center gap-2">
                        <svg class="h-5 w-5 text-amber-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        Ranking de Asesores Destacados (Acumulado Semanal)
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Top Visitas -->
                        <div class="p-4 bg-gradient-to-br from-sky-50 to-blue-50 rounded-2xl border border-sky-200/50">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-2xs font-black text-sky-600 uppercase">👁️ Top Visitas</h4>
                                <span class="text-lg">👑</span>
                            </div>
                            <div class="space-y-2">
                                @php
                                    $topVisitas = collect($monitoreo)->sortByDesc('acumulado_semanal.visitas')->take(3);
                                @endphp
                                @forelse($topVisitas as $idx => $item)
                                    <div class="flex justify-between items-center bg-white/70 rounded-lg p-2.5 text-xs">
                                        <div>
                                            <span class="font-black text-sky-600">{{ $idx + 1 }}.</span>
                                            <span class="font-bold text-slate-800 ml-1">{{ $item['nombre'] }}</span>
                                        </div>
                                        <span class="font-black text-sky-700">{{ $item['acumulado_semanal']->visitas ?? 0 }}</span>
                                    </div>
                                @empty
                                    <p class="text-2xs text-slate-400 italic">Sin datos aún</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Top Cierres -->
                        <div class="p-4 bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl border border-emerald-200/50">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-2xs font-black text-emerald-600 uppercase">✅ Top Cierres</h4>
                                <span class="text-lg">🏆</span>
                            </div>
                            <div class="space-y-2">
                                @php
                                    $topCierres = collect($monitoreo)->sortByDesc('acumulado_semanal.cierres')->take(3);
                                @endphp
                                @forelse($topCierres as $idx => $item)
                                    <div class="flex justify-between items-center bg-white/70 rounded-lg p-2.5 text-xs">
                                        <div>
                                            <span class="font-black text-emerald-600">{{ $idx + 1 }}.</span>
                                            <span class="font-bold text-slate-800 ml-1">{{ $item['nombre'] }}</span>
                                        </div>
                                        <span class="font-black text-emerald-700">{{ $item['acumulado_semanal']->cierres ?? 0 }}</span>
                                    </div>
                                @empty
                                    <p class="text-2xs text-slate-400 italic">Sin datos aún</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Top Llamadas -->
                        <div class="p-4 bg-gradient-to-br from-violet-50 to-purple-50 rounded-2xl border border-violet-200/50">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-2xs font-black text-violet-600 uppercase">📞 Top Llamadas</h4>
                                <span class="text-lg">📱</span>
                            </div>
                            <div class="space-y-2">
                                @php
                                    $topLlamadas = collect($monitoreo)->sortByDesc('acumulado_semanal.llamadas')->take(3);
                                @endphp
                                @forelse($topLlamadas as $idx => $item)
                                    <div class="flex justify-between items-center bg-white/70 rounded-lg p-2.5 text-xs">
                                        <div>
                                            <span class="font-black text-violet-600">{{ $idx + 1 }}.</span>
                                            <span class="font-bold text-slate-800 ml-1">{{ $item['nombre'] }}</span>
                                        </div>
                                        <span class="font-black text-violet-700">{{ $item['acumulado_semanal']->llamadas ?? 0 }}</span>
                                    </div>
                                @empty
                                    <p class="text-2xs text-slate-400 italic">Sin datos aún</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Top Captaciones Letrero -->
                        <div class="p-4 bg-gradient-to-br from-orange-50 to-red-50 rounded-2xl border border-orange-200/50">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-2xs font-black text-orange-600 uppercase">🏷️ Top Letrero</h4>
                                <span class="text-lg">🎯</span>
                            </div>
                            <div class="space-y-2">
                                @php
                                    $topLetrero = collect($monitoreo)->sortByDesc(function($item) {
                                        return $item['acumulado_semanal']->letreros ?? 0;
                                    })->take(3);
                                @endphp
                                @forelse($topLetrero as $idx => $item)
                                    <div class="flex justify-between items-center bg-white/70 rounded-lg p-2.5 text-xs">
                                        <div>
                                            <span class="font-black text-orange-600">{{ $idx + 1 }}.</span>
                                            <span class="font-bold text-slate-800 ml-1">{{ $item['nombre'] }}</span>
                                        </div>
                                        <span class="font-black text-orange-700">{{ $item['acumulado_semanal']->letreros ?? 0 }}</span>
                                    </div>
                                @empty
                                    <p class="text-2xs text-slate-400 italic">Sin datos aún</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Top Captaciones Exclusiva -->
                        <div class="p-4 bg-gradient-to-br from-pink-50 to-rose-50 rounded-2xl border border-pink-200/50">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-2xs font-black text-pink-600 uppercase">📋 Top Exclusiva</h4>
                                <span class="text-lg">💎</span>
                            </div>
                            <div class="space-y-2">
                                @php
                                    $topExclusiva = collect($monitoreo)->sortByDesc(function($item) {
                                        return $item['acumulado_semanal']->exclusivas ?? 0;
                                    })->take(3);
                                @endphp
                                @forelse($topExclusiva as $idx => $item)
                                    <div class="flex justify-between items-center bg-white/70 rounded-lg p-2.5 text-xs">
                                        <div>
                                            <span class="font-black text-pink-600">{{ $idx + 1 }}.</span>
                                            <span class="font-bold text-slate-800 ml-1">{{ $item['nombre'] }}</span>
                                        </div>
                                        <span class="font-black text-pink-700">{{ $item['acumulado_semanal']->exclusivas ?? 0 }}</span>
                                    </div>
                                @empty
                                    <p class="text-2xs text-slate-400 italic">Sin datos aún</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Top Propiedades Sistema -->
                        <div class="p-4 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl border border-indigo-200/50">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-2xs font-black text-indigo-600 uppercase">🏠 Top AlphaX</h4>
                                <span class="text-lg">⭐</span>
                            </div>
                            <div class="space-y-2">
                                @php
                                    $topPropiedades = collect($monitoreo)->sortByDesc(function($item) {
                                        return $item['acumulado_semanal']->propiedades ?? 0;
                                    })->take(3);
                                @endphp
                                @forelse($topPropiedades as $idx => $item)
                                    <div class="flex justify-between items-center bg-white/70 rounded-lg p-2.5 text-xs">
                                        <div>
                                            <span class="font-black text-indigo-600">{{ $idx + 1 }}.</span>
                                            <span class="font-bold text-slate-800 ml-1">{{ $item['nombre'] }}</span>
                                        </div>
                                        <span class="font-black text-indigo-700">{{ $item['acumulado_semanal']->propiedades ?? 0 }}</span>
                                    </div>
                                @empty
                                    <p class="text-2xs text-slate-400 italic">Sin datos aún</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

            @endif

    </div>
</x-dashboard-layout>
