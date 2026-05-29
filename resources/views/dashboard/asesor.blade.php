<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight tracking-tight">
                {{ __('Mi Portal Operativo') }}
            </h2>
            <span class="text-xs font-bold bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-full border border-indigo-100 uppercase tracking-wider">
                Asesor Alfa
            </span>
        </div>
    </x-slot>

    <div class="py-6 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- 1. BIENVENIDA Y DETALLES DE EQUIPO -->
            <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 rounded-2xl p-6 shadow-xl text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 h-32 w-32 translate-x-8 -translate-y-8 rounded-full bg-indigo-500/10 blur-2xl"></div>
                <div class="relative z-10 space-y-2">
                    <p class="text-indigo-400 font-bold text-xs uppercase tracking-widest">Alfa Business Group — Santa Cruz</p>
                    <h1 class="text-2xl sm:text-3xl font-black">¡Hola, {{ Auth::user()->nombre }}! 👋</h1>
                    <p class="text-slate-300 text-sm font-medium">
                        Tu equipo asignado: <strong class="text-white">{{ $teamName }}</strong>
                    </p>
                </div>
            </div>

            <!-- 2. RESUMEN SEMANAL Y SEMÁFORO DE CAPTACIONES -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 h-24 w-24 translate-x-4 -translate-y-4 rounded-full bg-slate-50/50"></div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight flex items-center gap-2">
                            <svg class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
                            </svg>
                            Mi Avance Acumulado Semanal
                        </h3>
                        <p class="text-slate-400 text-xs font-semibold mt-0.5">Semana actual (Lunes a Domingo)</p>
                    </div>
                    
                    <!-- Indicador Animado del Semáforo -->
                    <div class="flex items-center gap-2">
                        <span class="text-2xs font-extrabold text-slate-500">Semáforo:</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-black uppercase {{ $semaforo['bg'] }}/10 {{ $semaforo['text'] }} {{ $semaforo['border'] }}">
                            <span class="h-2 w-2 rounded-full {{ $semaforo['bg'] }} animate-pulse"></span>
                            {{ $semaforo['label'] }}
                        </span>
                    </div>
                </div>

                <!-- Barra de Progreso Semanal -->
                <div class="mt-6">
                    <div class="flex justify-between items-baseline mb-2">
                        <span class="text-sm font-bold text-slate-600">Captaciones Totales</span>
                        <div class="text-right">
                            <span class="text-2xl font-black text-slate-900">{{ $totalCaptaciones }}</span>
                            <span class="text-slate-400 text-xs font-bold">/ {{ $meta }} captaciones</span>
                        </div>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-4 overflow-hidden border border-slate-100">
                        <div class="h-4 rounded-full {{ $semaforo['bg'] }} transition-all duration-500 shadow-sm" style="width: {{ min($porcentaje, 100) }}%"></div>
                    </div>
                    <div class="text-right text-xs font-bold text-slate-500 mt-1.5">
                        {{ number_format($porcentaje, 1) }}% de la meta lograda
                    </div>
                </div>

                <!-- Grilla de los 6 Indicadores Clave Semanales -->
                <div class="mt-6 pt-6 border-t border-slate-100">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Detalle del Acumulado Semanal:</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <!-- Visitas -->
                        <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl">
                            <span class="block text-3xs font-bold text-slate-400 uppercase tracking-wider">Visitas</span>
                            <span class="text-lg font-black text-slate-800">{{ $weeklyStats->visitas ?? 0 }}</span>
                        </div>
                        <!-- Llamadas -->
                        <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl">
                            <span class="block text-3xs font-bold text-slate-400 uppercase tracking-wider">Llamadas</span>
                            <span class="text-lg font-black text-slate-800">{{ $weeklyStats->llamadas ?? 0 }}</span>
                        </div>
                        <!-- Letreros -->
                        <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl">
                            <span class="block text-3xs font-bold text-slate-400 uppercase tracking-wider">Letreros</span>
                            <span class="text-lg font-black text-slate-800">{{ $weeklyStats->letreros ?? 0 }}</span>
                        </div>
                        <!-- Exclusivas -->
                        <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl">
                            <span class="block text-3xs font-bold text-slate-400 uppercase tracking-wider">Exclusivas</span>
                            <span class="text-lg font-black text-slate-800">{{ $weeklyStats->exclusivas ?? 0 }}</span>
                        </div>
                        <!-- Cierres -->
                        <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl">
                            <span class="block text-3xs font-bold text-slate-400 uppercase tracking-wider">Cierres</span>
                            <span class="text-lg font-black text-emerald-600">{{ $weeklyStats->cierres ?? 0 }}</span>
                        </div>
                        <!-- Propiedades AlphaX -->
                        <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl">
                            <span class="block text-3xs font-bold text-slate-400 uppercase tracking-wider">En AlphaX</span>
                            <span class="text-lg font-black text-slate-800">{{ $weeklyStats->propiedades ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. REPORTE DE HOY (ENVÍO O RESUMEN COMPLETADO) -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                @if($todayReport)
                    <!-- ESTADO REPORTE YA COMPLETADO HOY -->
                    <div class="text-center py-6 px-4 space-y-4">
                        <div class="inline-flex items-center justify-center bg-emerald-50 text-emerald-500 rounded-full p-4 border border-emerald-100 shadow-sm animate-pulse">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-extrabold text-slate-900">¡Tu Reporte de Hoy está Registrado!</h3>
                            <p class="text-slate-500 text-xs font-semibold mt-1">Buen trabajo. Has registrado la actividad diaria correspondiente al día de hoy.</p>
                        </div>
                        
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-w-lg mx-auto mt-6 pt-6 border-t border-slate-100">
                            <div class="p-3 bg-indigo-50/30 border border-indigo-100/30 rounded-xl">
                                <span class="block text-3xs font-extrabold text-slate-400 uppercase tracking-wider">Visitas</span>
                                <span class="text-lg font-black text-indigo-950">{{ $todayReport->visitas_realizadas }}</span>
                            </div>
                            <div class="p-3 bg-indigo-50/30 border border-indigo-100/30 rounded-xl">
                                <span class="block text-3xs font-extrabold text-slate-400 uppercase tracking-wider">Llamadas</span>
                                <span class="text-lg font-black text-indigo-950">{{ $todayReport->llamadas_realizadas }}</span>
                            </div>
                            <div class="p-3 bg-indigo-50/30 border border-indigo-100/30 rounded-xl">
                                <span class="block text-3xs font-extrabold text-slate-400 uppercase tracking-wider">Letreros</span>
                                <span class="text-lg font-black text-indigo-950">{{ $todayReport->captaciones_letrero }}</span>
                            </div>
                            <div class="p-3 bg-indigo-50/30 border border-indigo-100/30 rounded-xl">
                                <span class="block text-3xs font-extrabold text-slate-400 uppercase tracking-wider">Exclusivas</span>
                                <span class="text-lg font-black text-indigo-950">{{ $todayReport->captaciones_exclusiva }}</span>
                            </div>
                            <div class="p-3 bg-indigo-50/30 border border-indigo-100/30 rounded-xl">
                                <span class="block text-3xs font-extrabold text-slate-400 uppercase tracking-wider">Cierres</span>
                                <span class="text-lg font-black text-indigo-950">{{ $todayReport->cierres }}</span>
                            </div>
                            <div class="p-3 bg-indigo-50/30 border border-indigo-100/30 rounded-xl">
                                <span class="block text-3xs font-extrabold text-slate-400 uppercase tracking-wider">En AlphaX</span>
                                <span class="text-lg font-black text-indigo-950">{{ $todayReport->propiedades_sistema }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- FORMULARIO DE ENVÍO DE REPORTE DIARIO -->
                    <div class="space-y-5">
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-lg tracking-tight">Registrar Actividad del Día</h3>
                            <p class="text-xs text-slate-500 font-semibold mt-0.5">Introduce tus métricas operativas diarias. Todos los campos son requeridos.</p>
                        </div>

                        <form action="{{ route('dashboard') }}" method="POST" class="space-y-5">
                            @csrf
                            
                            <div class="p-3 rounded-xl bg-indigo-50/50 border border-indigo-100/50 text-indigo-700 text-xs font-semibold flex items-center gap-2">
                                <svg class="h-5 w-5 text-indigo-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Reporte correspondiente al día de hoy: <strong>{{ \Carbon\Carbon::today()->translatedFormat('l, d \d\e F') }}</strong></span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- 1. Visitas -->
                                <div class="space-y-1.5">
                                    <label for="visitas_realizadas" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">1. Visitas Realizadas</label>
                                    <input type="number" name="visitas_realizadas" id="visitas_realizadas" min="0" required class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-11" placeholder="Ej. 2">
                                </div>

                                <!-- 2. Llamadas -->
                                <div class="space-y-1.5">
                                    <label for="llamadas_realizadas" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">2. Llamadas Realizadas</label>
                                    <input type="number" name="llamadas_realizadas" id="llamadas_realizadas" min="0" required class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-11" placeholder="Ej. 15">
                                </div>

                                <!-- 3. Letreros -->
                                <div class="space-y-1.5">
                                    <label for="captaciones_letrero" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">3. Captaciones con Letrero</label>
                                    <input type="number" name="captaciones_letrero" id="captaciones_letrero" min="0" required class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-11" placeholder="Ej. 1">
                                </div>

                                <!-- 4. Exclusivas -->
                                <div class="space-y-1.5">
                                    <label for="captaciones_exclusiva" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">4. Captaciones con Exclusiva</label>
                                    <input type="number" name="captaciones_exclusiva" id="captaciones_exclusiva" min="0" required class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-11" placeholder="Ej. 0">
                                </div>

                                <!-- 5. Cierres -->
                                <div class="space-y-1.5">
                                    <label for="cierres" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">5. Cierres Realizados</label>
                                    <input type="number" name="cierres" id="cierres" min="0" required class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-11" placeholder="Ej. 0">
                                </div>

                                <!-- 6. Subidas a AlphaX -->
                                <div class="space-y-1.5">
                                    <label for="propiedades_sistema" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">6. Subidas a AlphaX</label>
                                    <input type="number" name="propiedades_sistema" id="propiedades_sistema" min="0" required class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-11" placeholder="Ej. 3">
                                </div>
                            </div>

                            <!-- Teléfonos Llamados (Traceabilidad) -->
                            <div class="space-y-1.5 pt-2">
                                <label for="numero_llamado" class="block text-xs font-bold text-slate-700 uppercase tracking-wide">Números de Teléfono Llamados (Separados por coma)</label>
                                <input type="text" name="numero_llamado" id="numero_llamado" class="block w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-11" placeholder="Ej. 78012345, 78154321">
                                <span class="block text-3xs font-semibold text-slate-400">Introduce los números de teléfono a los que marcaste hoy para mantener total transparencia en tus registros.</span>
                            </div>

                            <!-- Botón Principal -->
                            <button type="submit" class="w-full mt-4 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-base py-3.5 px-4 rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer h-12">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                <span>Registrar Reporte de Hoy</span>
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- 4. HISTORIAL DE REPORTES DIARIOS -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight flex items-center gap-2">
                        <svg class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Historial de Reportes Anteriores (Últimos 30 días)
                    </h3>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-2xs font-extrabold text-slate-400 uppercase tracking-wider">
                                <th class="p-3">Fecha</th>
                                <th class="p-3">Visitas</th>
                                <th class="p-3">Llamadas</th>
                                <th class="p-3">Letreros</th>
                                <th class="p-3">Exclusivas</th>
                                <th class="p-3">Cierres</th>
                                <th class="p-3">AlphaX</th>
                                <th class="p-3">Canal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                            @forelse($history as $item)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="p-3 text-slate-900 font-bold">{{ $item->fecha->translatedFormat('d \d\e M, Y') }}</td>
                                    <td class="p-3">{{ $item->visitas_realizadas }}</td>
                                    <td class="p-3">{{ $item->llamadas_realizadas }}</td>
                                    <td class="p-3">{{ $item->captaciones_letrero }}</td>
                                    <td class="p-3">{{ $item->captaciones_exclusiva }}</td>
                                    <td class="p-3 font-bold {{ $item->cierres > 0 ? 'text-emerald-600 bg-emerald-50/30' : '' }}">{{ $item->cierres }}</td>
                                    <td class="p-3">{{ $item->propiedades_sistema }}</td>
                                    <td class="p-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-3xs font-black uppercase {{ $item->origen_reporte === 'App' ? 'bg-indigo-50 text-indigo-600 border border-indigo-100/30' : 'bg-emerald-50 text-emerald-600 border border-emerald-100/30' }}">
                                            {{ $item->origen_reporte }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-6 text-center text-slate-400">No has registrado ningún reporte aún.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
