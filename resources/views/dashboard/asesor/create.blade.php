<x-dashboard-layout title="Alfa Business - Enviar Parte Diario" :teamName="$teamName">

        <!-- Header Desktop -->
        <header class="hidden md:block mb-8">
            <h1 class="text-3xl lg:text-4xl font-black text-slate-900">Enviar Parte Diario</h1>
            <p class="text-sm font-semibold text-slate-400 mt-2">
                Registra tu actividad operativa del día de hoy:
                <strong class="text-slate-600">{{ \Carbon\Carbon::today()->translatedFormat('l, d \d\e F \d\e Y') }}</strong>
            </p>
        </header>

        @if($todayReport)
            <!-- YA ENVIÓ HOY — FORMULARIO PRE-LLENADO PARA EDITAR -->

            {{-- Errores de validación al editar --}}
            @if($errors->any() && !($errors->count() === 1 && $errors->has('numero_llamado')))
                <div class="mb-6 p-3 md:p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-xs md:text-sm font-semibold space-y-1">
                    <p class="font-extrabold text-rose-800 flex items-center gap-1.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 2a10 10 0 100 20A10 10 0 0012 2z" />
                        </svg>
                        Por favor corrige los siguientes errores:
                    </p>
                    <ul class="list-disc list-inside space-y-0.5 pl-1">
                        @foreach($errors->all() as $error)
                            @if(!Str::contains($error, 'required'))
                                <li>{{ $error }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Aviso de modo edición -->
            <div class="mb-5 p-3 md:p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-start gap-3">
                <svg class="h-5 w-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <div>
                    <p class="text-xs md:text-sm font-extrabold text-amber-800">Estás editando tu parte de hoy</p>
                    <p class="text-2xs md:text-xs font-semibold text-amber-600 mt-0.5">Solo puedes modificar el reporte del día de hoy. Los reportes de días anteriores no se pueden editar.</p>
                </div>
            </div>

            <div class="bg-white rounded-xl md:rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 lg:p-8">
                <form action="{{ route('dashboard.reporte.update') }}" method="POST" id="editReporteForm" novalidate>
                    @csrf
                    @method('PUT')

                    <!-- Indicador de fecha -->
                    <div class="mb-6 p-2 md:p-3 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 text-2xs md:text-xs font-semibold flex items-center gap-2">
                        <svg class="h-4 md:h-5 w-4 md:w-5 text-indigo-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Editando: <strong>{{ \Carbon\Carbon::today()->translatedFormat('d \d\e F') }}</strong></span>
                    </div>

                    <!-- Sección 1: Actividad de Campo -->
                    <div class="mb-6 md:mb-8">
                        <h3 class="text-2xs md:text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-3 md:mb-4 flex items-center gap-2">
                            <span class="h-px flex-1 bg-slate-100"></span>
                            <span>Actividad de Campo</span>
                            <span class="h-px flex-1 bg-slate-100"></span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">

                            <!-- Visitas -->
                            <div class="space-y-1">
                                <label for="edit_visitas_realizadas" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Visitas Realizadas <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="visitas_realizadas" id="edit_visitas_realizadas"
                                    min="0" step="1" required
                                    value="{{ old('visitas_realizadas', $todayReport->visitas_realizadas) }}"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('visitas_realizadas') border-rose-400 bg-rose-50 @enderror">
                                @error('visitas_realizadas')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>

                            <!-- Letreros -->
                            <div class="space-y-1">
                                <label for="edit_captaciones_letrero" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Captaciones con Letrero <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="captaciones_letrero" id="edit_captaciones_letrero"
                                    min="0" step="1" required
                                    value="{{ old('captaciones_letrero', $todayReport->captaciones_letrero) }}"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('captaciones_letrero') border-rose-400 bg-rose-50 @enderror">
                                @error('captaciones_letrero')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>

                            <!-- Exclusivas -->
                            <div class="space-y-1">
                                <label for="edit_captaciones_exclusiva" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Captaciones con Exclusiva <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="captaciones_exclusiva" id="edit_captaciones_exclusiva"
                                    min="0" step="1" required
                                    value="{{ old('captaciones_exclusiva', $todayReport->captaciones_exclusiva) }}"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('captaciones_exclusiva') border-rose-400 bg-rose-50 @enderror">
                                @error('captaciones_exclusiva')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>

                            <!-- Cierres -->
                            <div class="space-y-1">
                                <label for="edit_cierres" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Cierres Realizados <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="cierres" id="edit_cierres"
                                    min="0" step="1" required
                                    value="{{ old('cierres', $todayReport->cierres) }}"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('cierres') border-rose-400 bg-rose-50 @enderror">
                                @error('cierres')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>

                            <!-- AlphaX -->
                            <div class="space-y-1 md:col-span-2">
                                <label for="edit_propiedades_sistema" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Propiedades Subidas a AlphaX <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="propiedades_sistema" id="edit_propiedades_sistema"
                                    min="0" step="1" required
                                    value="{{ old('propiedades_sistema', $todayReport->propiedades_sistema) }}"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('propiedades_sistema') border-rose-400 bg-rose-50 @enderror">
                                @error('propiedades_sistema')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <!-- Sección 2: Llamadas -->
                    <div class="mb-6 md:mb-8">
                        <h3 class="text-2xs md:text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-3 md:mb-4 flex items-center gap-2">
                            <span class="h-px flex-1 bg-slate-100"></span>
                            <span>Registro de Llamadas</span>
                            <span class="h-px flex-1 bg-slate-100"></span>
                        </h3>
                        <div class="space-y-3 md:space-y-4">
                            <!-- Llamadas -->
                            <div class="space-y-1">
                                <label for="edit_llamadas_realizadas" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Llamadas Realizadas <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="llamadas_realizadas" id="edit_llamadas_realizadas"
                                    min="0" step="1" required
                                    value="{{ old('llamadas_realizadas', $todayReport->llamadas_realizadas) }}"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, ''); togglePhoneField(this.value)"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('llamadas_realizadas') border-rose-400 bg-rose-50 @enderror">
                                @error('llamadas_realizadas')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>

                            <!-- Números llamados -->
                            <div id="phoneSection" class="{{ (old('llamadas_realizadas', $todayReport->llamadas_realizadas) > 0 || $errors->has('numero_llamado')) ? '' : 'hidden' }} space-y-1 transition-all duration-300">
                                <label for="edit_numero_llamado" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Números de Teléfono Llamados <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <textarea name="numero_llamado" id="edit_numero_llamado" rows="3"
                                        placeholder="Ej. 78012345, 78154321"
                                        oninput="validatePhoneCount()"
                                        class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm px-3 py-2 @error('numero_llamado') border-rose-400 bg-rose-50 @enderror">{{ old('numero_llamado', '') }}</textarea>
                                    <div id="phoneCounter" class="mt-2 text-2xs md:text-xs font-semibold text-slate-500 p-2 bg-slate-50 rounded-lg border border-slate-100"></div>
                                </div>
                                <p class="text-2xs md:text-xs text-slate-400 font-semibold">Separados por coma. <strong>Debe coincidir exactamente con el número de llamadas.</strong></p>
                                @error('numero_llamado')
                                    <p class="text-2xs md:text-xs text-rose-500 font-bold flex items-center gap-1 mt-0.5">
                                        <svg class="h-3 w-3 md:h-4 md:w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 2a10 10 0 100 20A10 10 0 0012 2z"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- 0 llamadas notice -->
                            <div id="noCallsNotice" class="{{ old('llamadas_realizadas', $todayReport->llamadas_realizadas) == 0 ? '' : 'hidden' }} p-2.5 md:p-3 rounded-lg md:rounded-xl bg-slate-50 border border-slate-100 text-2xs md:text-xs font-semibold text-slate-500 transition-all duration-300">
                                ✅ 0 llamadas — no es necesario ingresar números de teléfono.
                            </div>
                        </div>
                    </div>

                    <!-- Botones Guardar / Cancelar -->
                    <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col-reverse md:flex-row gap-2 md:gap-3">
                        <a href="{{ route('dashboard') }}"
                            class="flex-1 bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-700 font-extrabold text-sm md:text-base py-3 md:py-3.5 px-4 md:px-6 rounded-lg md:rounded-xl transition-all flex items-center justify-center gap-2 cursor-pointer text-center">
                            <svg class="h-4 md:h-5 w-4 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Cancelar</span>
                        </a>
                        <button type="submit"
                            class="flex-1 bg-amber-500 hover:bg-amber-600 active:scale-95 text-white font-extrabold text-sm md:text-base py-3 md:py-3.5 px-4 md:px-6 rounded-lg md:rounded-xl shadow-lg hover:shadow-amber-200 transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="h-4 md:h-5 w-4 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span>Guardar Cambios</span>
                        </button>
                    </div>
                </form>
            </div>

        @else
            <!-- FORMULARIO DE ENVÍO -->

            {{-- Errores de validación --}}
            @if($errors->any() && !($errors->count() === 1 && $errors->has('numero_llamado')))
                <div class="mb-6 p-3 md:p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-xs md:text-sm font-semibold space-y-1">
                    <p class="font-extrabold text-rose-800 flex items-center gap-1.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 2a10 10 0 100 20A10 10 0 0012 2z" />
                        </svg>
                        Por favor corrige los siguientes errores:
                    </p>
                    <ul class="list-disc list-inside space-y-0.5 pl-1">
                        @foreach($errors->all() as $error)
                            @if(!Str::contains($error, 'required'))
                                <li>{{ $error }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-xl md:rounded-2xl border border-slate-100 shadow-sm p-4 md:p-6 lg:p-8">
                <form action="{{ route('dashboard.store') }}" method="POST" id="reporteForm" novalidate>
                    @csrf

                    <!-- Indicador de fecha (mobile) -->
                    <div class="md:hidden mb-4 p-2 rounded-lg bg-indigo-50 border border-indigo-100 text-indigo-700 text-2xs font-semibold flex items-center gap-2">
                        <svg class="h-4 w-4 text-indigo-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ \Carbon\Carbon::today()->translatedFormat('d/m/Y') }}</span>
                    </div>

                    <!-- Sección 1: Actividad de Campo -->
                    <div class="mb-6 md:mb-8">
                        <h3 class="text-2xs md:text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-3 md:mb-4 flex items-center gap-2">
                            <span class="h-px flex-1 bg-slate-100"></span>
                            <span>Actividad de Campo</span>
                            <span class="h-px flex-1 bg-slate-100"></span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">

                            <!-- Visitas Realizadas -->
                            <div class="space-y-1">
                                <label for="visitas_realizadas" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Visitas Realizadas <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="visitas_realizadas" id="visitas_realizadas" min="0" step="1" required
                                    value="{{ old('visitas_realizadas', '') }}" placeholder="Ej. 3" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('visitas_realizadas') border-rose-400 bg-rose-50 @enderror">
                                @error('visitas_realizadas')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>

                            <!-- Captaciones con Letrero -->
                            <div class="space-y-1">
                                <label for="captaciones_letrero" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Captaciones con Letrero <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="captaciones_letrero" id="captaciones_letrero" min="0" step="1" required
                                    value="{{ old('captaciones_letrero', '') }}" placeholder="Ej. 1" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('captaciones_letrero') border-rose-400 bg-rose-50 @enderror">
                                @error('captaciones_letrero')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>

                            <!-- Captaciones con Exclusiva -->
                            <div class="space-y-1">
                                <label for="captaciones_exclusiva" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Captaciones con Exclusiva <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="captaciones_exclusiva" id="captaciones_exclusiva" min="0" step="1" required
                                    value="{{ old('captaciones_exclusiva', '') }}" placeholder="Ej. 0" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('captaciones_exclusiva') border-rose-400 bg-rose-50 @enderror">
                                @error('captaciones_exclusiva')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>

                            <!-- Cierres -->
                            <div class="space-y-1">
                                <label for="cierres" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Cierres Realizados <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="cierres" id="cierres" min="0" step="1" required
                                    value="{{ old('cierres', '') }}" placeholder="Ej. 0" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('cierres') border-rose-400 bg-rose-50 @enderror">
                                @error('cierres')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>

                            <!-- Subidas a AlphaX -->
                            <div class="space-y-1 md:col-span-2">
                                <label for="propiedades_sistema" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Propiedades Subidas a AlphaX <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="propiedades_sistema" id="propiedades_sistema" min="0" step="1" required
                                    value="{{ old('propiedades_sistema', '') }}" placeholder="Ej. 2" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('propiedades_sistema') border-rose-400 bg-rose-50 @enderror">
                                @error('propiedades_sistema')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <!-- Sección 2: Llamadas -->
                    <div class="mb-6 md:mb-8">
                        <h3 class="text-2xs md:text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-3 md:mb-4 flex items-center gap-2">
                            <span class="h-px flex-1 bg-slate-100"></span>
                            <span>Registro de Llamadas</span>
                            <span class="h-px flex-1 bg-slate-100"></span>
                        </h3>
                        <div class="space-y-3 md:space-y-4">

                            <!-- Llamadas Realizadas -->
                            <div class="space-y-1">
                                <label for="llamadas_realizadas" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Llamadas Realizadas <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" name="llamadas_realizadas" id="llamadas_realizadas" min="0" step="1" required
                                    value="{{ old('llamadas_realizadas', '') }}" placeholder="Ej. 12" oninput="this.value = this.value.replace(/[^0-9]/g, ''); togglePhoneField(this.value)"
                                    class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm h-10 md:h-11 px-3 @error('llamadas_realizadas') border-rose-400 bg-rose-50 @enderror">
                                @error('llamadas_realizadas')<p class="text-2xs md:text-xs text-rose-500 font-semibold mt-0.5">{{ $message }}</p>@enderror
                            </div>

                            <!-- Números Llamados (dinámico) -->
                            <div id="phoneSection" class="{{ old('llamadas_realizadas', 0) > 0 || $errors->has('numero_llamado') ? '' : 'hidden' }} space-y-1 transition-all duration-300">
                                <label for="numero_llamado" class="block text-2xs md:text-xs font-extrabold text-slate-700 uppercase tracking-wide">
                                    Números de Teléfono Llamados <span class="text-rose-500" id="phoneRequired">*</span>
                                </label>
                                <div class="relative">
                                    <textarea name="numero_llamado" id="numero_llamado" rows="3" placeholder="Ej. 78012345, 78154321, 77654321"
                                        oninput="validatePhoneCount()"
                                        class="block w-full border-slate-200 rounded-lg md:rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm px-3 py-2 @error('numero_llamado') border-rose-400 bg-rose-50 @enderror">{{ old('numero_llamado', '') }}</textarea>
                                    <div id="phoneCounter" class="mt-2 text-2xs md:text-xs font-semibold text-slate-500 p-2 bg-slate-50 rounded-lg border border-slate-100"></div>
                                </div>
                                <p class="text-2xs md:text-xs text-slate-400 font-semibold">Separados por coma. <strong>Debe coincidir exactamente con el número de llamadas.</strong></p>
                                @error('numero_llamado')
                                    <p class="text-2xs md:text-xs text-rose-500 font-bold flex items-center gap-1 mt-0.5">
                                        <svg class="h-3 w-3 md:h-4 md:w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 2a10 10 0 100 20A10 10 0 0012 2z"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Aviso si llamadas = 0 -->
                            <div id="noCallsNotice" class="{{ old('llamadas_realizadas', -1) == 0 ? '' : 'hidden' }} p-2.5 md:p-3 rounded-lg md:rounded-xl bg-slate-50 border border-slate-100 text-2xs md:text-xs font-semibold text-slate-500 transition-all duration-300">
                                ✅ Registraste 0 llamadas — no es necesario ingresar números de teléfono.
                            </div>
                        </div>
                    </div>

                    <!-- Botón Enviar -->
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-extrabold text-sm md:text-base py-3 md:py-3.5 px-4 md:px-6 rounded-lg md:rounded-xl shadow-lg hover:shadow-indigo-200 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="h-4 md:h-5 w-4 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        <span>Registrar Mi Parte</span>
                    </button>
                </form>
            </div>
        @endif
</x-dashboard-layout>

    <script>

        // Show/hide phone field depending on calls count
        function togglePhoneField(value) {
            const section = document.getElementById('phoneSection');
            const notice = document.getElementById('noCallsNotice');
            const count = parseInt(value) || 0;

            if (count > 0) {
                section.classList.remove('hidden');
                notice.classList.add('hidden');
                validatePhoneCount();
            } else if (value !== '') {
                section.classList.add('hidden');
                notice.classList.remove('hidden');
            } else {
                section.classList.add('hidden');
                notice.classList.add('hidden');
            }
        }

        // Validate phone count matches calls count in real-time
        function validatePhoneCount() {
            const llamadasInput = document.getElementById('llamadas_realizadas') || document.getElementById('edit_llamadas_realizadas');
            const numeroInput = document.getElementById('numero_llamado') || document.getElementById('edit_numero_llamado');
            const counter = document.getElementById('phoneCounter');

            if (!llamadasInput || !numeroInput || !counter) return;

            const callsCount = parseInt(llamadasInput.value) || 0;
            const phoneText = numeroInput.value.trim();

            if (callsCount === 0) {
                counter.innerHTML = '✅ Sin llamadas - no requiere números';
                counter.className = 'mt-2 text-2xs md:text-xs font-semibold text-emerald-600 p-2 bg-emerald-50/30 rounded-lg border border-emerald-100/50';
                return;
            }

            let phoneCount = 0;
            if (phoneText) {
                const numbers = phoneText.split(',').map(n => n.trim()).filter(n => n.length > 0);
                phoneCount = numbers.length;
            }

            if (phoneCount === callsCount) {
                counter.innerHTML = `✅ Correcto: ${phoneCount} número(s) para ${callsCount} llamada(s)`;
                counter.className = 'mt-2 text-2xs md:text-xs font-semibold text-emerald-600 p-2 bg-emerald-50/30 rounded-lg border border-emerald-100/50';
            } else if (phoneCount < callsCount) {
                counter.innerHTML = `❌ Faltan números: tienes ${phoneCount} pero registraste ${callsCount} llamadas`;
                counter.className = 'mt-2 text-2xs md:text-xs font-semibold text-rose-600 p-2 bg-rose-50/30 rounded-lg border border-rose-100/50';
            } else {
                counter.innerHTML = `⚠️ Números excedentes: tienes ${phoneCount} pero registraste ${callsCount} llamadas`;
                counter.className = 'mt-2 text-2xs md:text-xs font-semibold text-amber-600 p-2 bg-amber-50/30 rounded-lg border border-amber-100/50';
            }
        }

        // Init on page load if old value exists
        document.addEventListener('DOMContentLoaded', function () {
            const llamadasInput = document.getElementById('llamadas_realizadas') || document.getElementById('edit_llamadas_realizadas');
            if (llamadasInput && llamadasInput.value !== '') {
                togglePhoneField(llamadasInput.value);
            }
        });
    </script>
