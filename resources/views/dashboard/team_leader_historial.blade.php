<x-dashboard-layout title="Alfa Business - Historial de {{ $asesor->nombre }}" :team="$team">
    <div class="space-y-6">
        <!-- Back navigation button -->
        <div class="flex items-center gap-3 mb-2">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h2 class="font-black text-2xl text-slate-900 tracking-tight">Historial de {{ $asesor->nombre }}</h2>
                <p class="text-xs font-semibold text-slate-400 mt-0.5">Equipo: <strong class="text-slate-600">{{ $team->oficina->nombre }}</strong></p>
            </div>
        </div>

            <!-- INFO CARD -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex items-center justify-between">
                <div class="space-y-1">
                    <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">Información del Asesor</p>
                    <h3 class="text-2xl font-black text-slate-900">{{ $asesor->nombre }}</h3>
                    <p class="text-sm text-slate-500 mt-2">
                        📱 {{ $asesor->telefono ?? 'Sin teléfono registrado' }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-2xs font-bold text-slate-400 uppercase tracking-widest">Rol</p>
                    <p class="text-lg font-black text-indigo-600 mt-1">Asesor</p>
                </div>
            </div>

            <!-- LISTA DE REPORTES -->
            <div class="space-y-4">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-base uppercase tracking-tight flex items-center gap-2 mb-4">
                        <svg class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Reportes Diarios (Últimos 20)
                    </h3>
                </div>

                @forelse($reportes as $reporte)
                    <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-shadow space-y-4">
                        <!-- ENCABEZADO -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div>
                                    <p class="text-sm font-black text-slate-900">
                                        📅 {{ \Carbon\Carbon::parse($reporte->fecha)->format('d/m/Y') }}
                                    </p>
                                    <p class="text-xs font-semibold text-slate-400 mt-1">
                                        Registrado: {{ $reporte->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-black uppercase {{ $reporte->semaforo['badge'] }}">
                                    {{ $reporte->semaforo['color'] }}
                                </span>
                                <p class="text-2xs font-semibold text-slate-400 mt-2">
                                    Origen: <strong class="text-slate-600">{{ str_replace('_', ' ', $reporte->origen_reporte) }}</strong>
                                </p>
                            </div>
                        </div>

                        <!-- GRID DE INDICADORES -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                            <!-- Visitas -->
                            <div class="p-3 bg-sky-50/50 rounded-lg border border-sky-100/50">
                                <p class="text-2xs font-bold text-sky-600 uppercase tracking-widest">Visitas</p>
                                <p class="text-xl font-black text-sky-900 mt-1">{{ $reporte->visitas_realizadas }}</p>
                            </div>

                            <!-- Llamadas -->
                            <div class="p-3 bg-violet-50/50 rounded-lg border border-violet-100/50">
                                <p class="text-2xs font-bold text-violet-600 uppercase tracking-widest">Llamadas</p>
                                <p class="text-xl font-black text-violet-900 mt-1">{{ $reporte->llamadas_realizadas }}</p>
                            </div>

                            <!-- Cierres -->
                            <div class="p-3 bg-emerald-50/50 rounded-lg border border-emerald-100/50">
                                <p class="text-2xs font-bold text-emerald-600 uppercase tracking-widest">Cierres</p>
                                <p class="text-xl font-black text-emerald-900 mt-1">{{ $reporte->cierres }}</p>
                            </div>

                            <!-- Letrero -->
                            <div class="p-3 bg-orange-50/50 rounded-lg border border-orange-100/50">
                                <p class="text-2xs font-bold text-orange-600 uppercase tracking-widest">Letrero</p>
                                <p class="text-xl font-black text-orange-900 mt-1">{{ $reporte->captaciones_letrero }}</p>
                            </div>

                            <!-- Exclusiva -->
                            <div class="p-3 bg-pink-50/50 rounded-lg border border-pink-100/50">
                                <p class="text-2xs font-bold text-pink-600 uppercase tracking-widest">Exclusiva</p>
                                <p class="text-xl font-black text-pink-900 mt-1">{{ $reporte->captaciones_exclusiva }}</p>
                            </div>

                            <!-- AlphaX -->
                            <div class="p-3 bg-indigo-50/50 rounded-lg border border-indigo-100/50">
                                <p class="text-2xs font-bold text-indigo-600 uppercase tracking-widest">AlphaX</p>
                                <p class="text-xl font-black text-indigo-900 mt-1">{{ $reporte->propiedades_sistema }}</p>
                            </div>
                        </div>

                        <!-- NÚMEROS TELEFÓNICOS (si hay) -->
                        @if($reporte->llamadas && count($reporte->llamadas) > 0)
                            <div class="pt-4 border-t border-slate-100">
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">📞 Números Contactados ({{ count($reporte->llamadas) }})</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($reporte->llamadas as $llamada)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-200 transition-colors cursor-default">
                                            {{ $llamada->numero_telefono }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white rounded-2xl p-12 border border-slate-100 shadow-sm text-center">
                        <svg class="h-12 w-12 mx-auto text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h4 class="text-lg font-extrabold text-slate-800 mb-1">Sin reportes</h4>
                        <p class="text-sm text-slate-500">Este asesor no ha enviado reportes aún.</p>
                    </div>
                @endforelse

                <!-- PAGINACIÓN -->
                @if($reportes->hasPages())
                    <div class="mt-6 flex justify-center">
                        {{ $reportes->links() }}
                    </div>
                @endif
            </div>

    </div>
</x-dashboard-layout>
