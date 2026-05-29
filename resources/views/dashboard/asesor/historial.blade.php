<x-dashboard-layout title="Alfa Business - Mi Historial" :teamName="$teamName">

        <!-- Header -->
        <header class="mb-8">
            <h1 class="text-3xl font-black text-slate-900">Mi Historial</h1>
            <p class="text-sm font-semibold text-slate-400 mt-1">Todos tus reportes diarios enviados</p>
        </header>

        <!-- Filtros de Período -->
        <div class="flex items-center gap-2 mb-6">
            <a
                href="{{ route('dashboard.historial', ['filter' => 'semana']) }}"
                class="px-4 py-2 rounded-xl text-sm font-extrabold transition-all {{ $filter === 'semana' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-500 border border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}"
            >
                Esta Semana
            </a>
            <a
                href="{{ route('dashboard.historial', ['filter' => 'mes']) }}"
                class="px-4 py-2 rounded-xl text-sm font-extrabold transition-all {{ $filter === 'mes' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-500 border border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}"
            >
                Este Mes
            </a>
            <a
                href="{{ route('dashboard.historial', ['filter' => 'todo']) }}"
                class="px-4 py-2 rounded-xl text-sm font-extrabold transition-all {{ $filter === 'todo' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-500 border border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}"
            >
                Todo
            </a>
        </div>

        <!-- Lista de reportes -->
        <div class="space-y-3">
            @forelse($history as $item)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                    <!-- Cabecera del ítem (siempre visible) -->
                    <button
                        type="button"
                        class="w-full flex items-center justify-between p-5 hover:bg-slate-50/50 transition-all cursor-pointer group"
                        onclick="toggleDetail('detail-{{ $item->id }}')"
                    >
                        <div class="flex items-center gap-4 text-left">
                            <!-- Dot del semáforo -->
                            <span class="h-3 w-3 rounded-full flex-shrink-0 {{ $item->semaforo['bg'] }}"></span>
                            <div>
                                <h4 class="font-extrabold text-slate-900 text-sm">
                                    {{ \Carbon\Carbon::parse($item->fecha)->translatedFormat('l, d \d\e F \d\e Y') }}
                                </h4>
                                <p class="text-xs text-slate-400 font-semibold mt-0.5">
                                    {{ $teamName }} &bull;
                                    {{ $item->captaciones_letrero + $item->captaciones_exclusiva }} captación(es) &bull;
                                    {{ $item->visitas_realizadas }} visita(s)
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 flex-shrink-0">
                            <!-- Badge semáforo -->
                            <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-black tracking-widest uppercase
                                {{ $item->semaforo['color'] === 'VERDE'
                                    ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                    : ($item->semaforo['color'] === 'AMARILLO'
                                        ? 'bg-amber-50 text-amber-700 border border-amber-200'
                                        : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                                {{ $item->semaforo['color'] }}
                            </span>
                            <!-- Chevron -->
                            <svg class="h-4 w-4 text-slate-400 transition-transform group-focus:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </button>

                    <!-- Detalle expandible (oculto por defecto) -->
                    <div id="detail-{{ $item->id }}" class="hidden border-t border-slate-50 px-5 pb-5 pt-4">
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center">
                                <span class="block text-xs font-bold text-slate-400 uppercase">Visitas</span>
                                <span class="text-xl font-black text-slate-800">{{ $item->visitas_realizadas }}</span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center">
                                <span class="block text-xs font-bold text-slate-400 uppercase">Llamadas</span>
                                <span class="text-xl font-black text-slate-800">{{ $item->llamadas_realizadas }}</span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center">
                                <span class="block text-xs font-bold text-slate-400 uppercase">Letreros</span>
                                <span class="text-xl font-black text-slate-800">{{ $item->captaciones_letrero }}</span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center">
                                <span class="block text-xs font-bold text-slate-400 uppercase">Exclusivas</span>
                                <span class="text-xl font-black text-slate-800">{{ $item->captaciones_exclusiva }}</span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center">
                                <span class="block text-xs font-bold text-slate-400 uppercase">Cierres</span>
                                <span class="text-xl font-black text-emerald-600">{{ $item->cierres }}</span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-center">
                                <span class="block text-xs font-bold text-slate-400 uppercase">AlphaX</span>
                                <span class="text-xl font-black text-slate-800">{{ $item->propiedades_sistema }}</span>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center gap-2 text-xs font-semibold text-slate-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Enviado por: <strong class="text-slate-600">{{ $item->origen_reporte }}</strong>
                            &bull; Solo lectura — los reportes pasados no se pueden editar.
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-10 text-center">
                    <div class="inline-flex items-center justify-center h-14 w-14 rounded-full bg-slate-100 text-slate-400 mb-4">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 class="font-extrabold text-slate-700 text-base">No hay reportes en este período</h3>
                    <p class="text-sm text-slate-400 font-semibold mt-1">Prueba cambiando el filtro o envía tu primer parte diario.</p>
                    <a href="{{ route('dashboard.reporte') }}" class="inline-flex items-center gap-2 mt-4 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm px-5 py-2.5 rounded-xl transition-all">
                        Enviar Parte Diario
                    </a>
                </div>
            @endforelse
        </div>
</x-dashboard-layout>

    <script>
        // Toggle detail
        function toggleDetail(id) {
            const el = document.getElementById(id);
            if (el) el.classList.toggle('hidden');
        }
    </script>
