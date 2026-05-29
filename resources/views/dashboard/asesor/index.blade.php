<x-dashboard-layout title="Alfa Business - Portal del Asesor" :teamName="$teamName">

        <!-- Header -->
        <header class="mb-8">
            <h1 class="text-3xl font-black text-slate-900">Bienvenido, {{ Auth::user()->nombre }}</h1>
            <p class="text-sm font-semibold text-slate-400 mt-1">Resumen de tu actividad semanal</p>
        </header>

        <!-- Dynamic Weekly Performance Card (Figma Style) -->
        <section class="mb-8 bg-white rounded-2xl p-6 border border-slate-100 shadow-2xs flex flex-col sm:flex-row items-center gap-6 relative overflow-hidden">
            <!-- Left Side - Circle graphic -->
            <div class="relative flex items-center justify-center flex-shrink-0">
                <div class="h-20 w-20 rounded-full border-4 border-slate-100 flex items-center justify-center relative bg-slate-50/50">
                    <div class="absolute inset-0 rounded-full border-4 {{ $semaforo['border'] }} border-t-transparent animate-spin-slow"></div>
                    <span class="text-lg font-black {{ $semaforo['text'] }}">{{ number_format($porcentaje, 0) }}%</span>
                </div>
            </div>

            <!-- Right Side - Progress details -->
            <div class="flex-1 space-y-3 w-full">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-sm uppercase tracking-wider">Tu Rendimiento Semanal</h3>
                    <p class="text-2xs font-semibold text-slate-400 mt-0.5">Estado actual vs. objetivo de captaciones</p>
                </div>

                <div class="space-y-1.5">
                    <div class="flex justify-between items-baseline text-xs">
                        <span class="font-bold text-slate-700">{{ $totalCaptaciones }} de {{ $meta }} captaciones semanales</span>
                    </div>
                    <!-- Custom progress bar -->
                    <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                        <div class="h-full {{ $semaforo['bg'] }} rounded-full transition-all duration-500 shadow-xs" style="width: {{ min($porcentaje, 100) }}%"></div>
                    </div>
                </div>

                <p class="text-2xs font-bold text-slate-500">
                    @if($porcentaje >= 100)
                        🎉 ¡Excelente trabajo! Has logrado superar tu meta semanal. ¡Sigue así!
                    @elseif($porcentaje >= 50)
                        👍 Progreso aceptable. Te falta poco para coronar tu objetivo.
                    @else
                        ⚠️ Necesitas acelerar el paso para cumplir tu meta.
                    @endif
                </p>
            </div>
        </section>

        <!-- Grid of 4 Core KPIs Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <!-- Captaciones -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs flex flex-col justify-between h-32 relative overflow-hidden">
                <span class="text-2xs font-bold text-slate-400 uppercase tracking-wider block">Captaciones</span>
                <div class="flex items-center gap-2 mt-2">
                    <svg class="h-5 w-5 text-indigo-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="text-2xl font-black text-slate-800">{{ $totalCaptaciones }}</span>
                </div>
                <span class="text-3xs font-extrabold text-slate-400 tracking-wide mt-1 block">Esta semana</span>
            </div>

            <!-- Visitas -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs flex flex-col justify-between h-32 relative overflow-hidden">
                <span class="text-2xs font-bold text-slate-400 uppercase tracking-wider block">Visitas</span>
                <div class="flex items-center gap-2 mt-2">
                    <svg class="h-5 w-5 text-indigo-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    <span class="text-2xl font-black text-slate-800">{{ $weeklyStats->visitas ?? 0 }}</span>
                </div>
                <span class="text-3xs font-extrabold text-slate-400 tracking-wide mt-1 block">Esta semana</span>
            </div>

            <!-- Llamadas -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs flex flex-col justify-between h-32 relative overflow-hidden">
                <span class="text-2xs font-bold text-slate-400 uppercase tracking-wider block">Llamadas</span>
                <div class="flex items-center gap-2 mt-2">
                    <svg class="h-5 w-5 text-indigo-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span class="text-2xl font-black text-slate-800">{{ $weeklyStats->llamadas ?? 0 }}</span>
                </div>
                <span class="text-3xs font-extrabold text-slate-400 tracking-wide mt-1 block">Esta semana</span>
            </div>

            <!-- Cierres / Citas Agendadas -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs flex flex-col justify-between h-32 relative overflow-hidden">
                <span class="text-2xs font-bold text-slate-400 uppercase tracking-wider block">Cierres</span>
                <div class="flex items-center gap-2 mt-2">
                    <svg class="h-5 w-5 text-indigo-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-2xl font-black text-emerald-600">{{ $weeklyStats->cierres ?? 0 }}</span>
                </div>
                <span class="text-3xs font-extrabold text-slate-400 tracking-wide mt-1 block">Esta semana</span>
            </div>
        </section>

        <!-- Today's Report Status Alert (Figma style) -->
        <section class="mb-8">
            <h2 class="text-base font-extrabold text-slate-800 uppercase tracking-wider mb-3">Reporte de Hoy</h2>
            
            @if($todayReport)
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-2xs flex items-center gap-4">
                    <div class="h-10 w-10 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center flex-shrink-0">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-slate-900 text-sm">¡Tu parte diario de hoy ya fue enviado!</h4>
                        <p class="text-2xs text-slate-500 font-semibold mt-0.5">
                            Registraste: {{ $todayReport->visitas_realizadas }} visitas, {{ $todayReport->llamadas_realizadas }} llamadas, {{ $todayReport->cierres }} cierres.
                        </p>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-2xs flex items-start sm:items-center gap-4">
                    <div class="h-10 w-10 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center flex-shrink-0 mt-1 sm:mt-0">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="flex-1 space-y-1">
                        <h4 class="font-extrabold text-slate-950 text-sm">Aún no has enviado tu parte diario de hoy</h4>
                        <p class="text-2xs text-slate-400 font-semibold leading-relaxed">
                            Recuerda completar tu reporte antes de finalizar el día para mantener tus KPIs actualizados.
                        </p>
                    </div>
                    <a href="{{ route('dashboard.reporte') }}" class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs px-4 py-2.5 rounded-xl shadow-xs transition-all flex-shrink-0 h-10 cursor-pointer">
                        Enviar Parte Diario
                    </a>
                </div>
            @endif
        </section>

        <!-- Recent activities logs timeline -->
        <section>
            <h2 class="text-base font-extrabold text-slate-800 uppercase tracking-wider mb-3">Últimos Reportes</h2>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-2xs divide-y divide-slate-50 overflow-hidden">
                @forelse($recentReports as $rep)
                    <div class="p-5 flex items-center justify-between hover:bg-slate-50/50 transition-all">
                        <div class="flex items-center gap-4">
                            <!-- Colored Dot Indicator -->
                            <span class="h-3 w-3 rounded-full flex-shrink-0" style="background-color: {{ $rep->semaforo['color'] === 'VERDE' ? '#10B981' : ($rep->semaforo['color'] === 'AMARILLO' ? '#F59E0B' : '#EF4444') }}"></span>
                            <div>
                                <h4 class="font-extrabold text-slate-900 text-sm">
                                    {{ \Carbon\Carbon::parse($rep->fecha)->translatedFormat('d/m/Y') }}
                                </h4>
                                <p class="text-2xs text-slate-400 font-bold mt-0.5">
                                    {{ $rep->captaciones_letrero + $rep->captaciones_exclusiva }} captación(es) • {{ $rep->visitas_realizadas }} visita(s)
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-4">
                            <!-- Details string -->
                            <div class="text-right hidden sm:block">
                                <span class="text-xs font-extrabold text-slate-600">{{ $rep->llamadas_realizadas }} llamadas</span>
                                <span class="block text-3xs font-semibold text-slate-400">{{ $rep->cierres }} cierres</span>
                            </div>

                            <!-- Semaphore Badge -->
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-3xs font-black tracking-wider {{ $rep->semaforo['bg'] }}/10 {{ $rep->semaforo['text'] }} uppercase">
                                {{ $rep->semaforo['color'] }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400 font-semibold text-sm">
                        No has enviado ningún reporte de actividad diario todavía.
                    </div>
                @endforelse
            </div>
        </section>
</x-dashboard-layout>
