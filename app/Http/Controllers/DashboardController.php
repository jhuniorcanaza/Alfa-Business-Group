<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Oficina;
use App\Models\EquipoTrabajo;
use App\Models\ReporteDiario;
use App\Models\ConfiguracionKpi;
use App\Models\AsesorEquipo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    /**
     * Display the main entry dashboard based on user role.
     */
    public function index()
    {
        $user = Auth::user();

        // Security check for active status
        if (!$user->activo) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Su cuenta se encuentra inactiva. Contacte al Director.',
            ]);
        }

        if ($user->isDirector()) {
            return $this->directorDashboard($user);
        } elseif ($user->isTeamLeader()) {
            return $this->teamLeaderDashboard($user);
        } elseif ($user->isAsesor()) {
            return $this->asesorDashboard($user);
        }

        abort(403, 'Rol no autorizado.');
    }

    /**
     * Compile and display Asesor Dashboard (Index / Mi Dashboard).
     */
    protected function asesorDashboard(User $user)
    {
        $today = Carbon::today()->toDateString();
        $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
        $endOfWeek = Carbon::now()->endOfWeek()->toDateString();

        // 1. Today's report
        $todayReport = ReporteDiario::where('asesor_id', $user->id)
            ->where('fecha', $today)
            ->first();

        // 2. Weekly accumulated metrics
        $weeklyStats = ReporteDiario::where('asesor_id', $user->id)
            ->whereBetween('fecha', [$startOfWeek, $endOfWeek])
            ->selectRaw('
                SUM(visitas_realizadas) as visitas,
                SUM(captaciones_letrero) as letreros,
                SUM(captaciones_exclusiva) as exclusivas,
                SUM(cierres) as cierres,
                SUM(llamadas_realizadas) as llamadas,
                SUM(propiedades_sistema) as propiedades
            ')->first();

        // 3. Weekly Traffic Light calculation
        $kpi = ConfiguracionKpi::orderBy('id', 'desc')->first() ?? new ConfiguracionKpi([
            'meta_captaciones_semanal' => 10,
            'porcentaje_umbral_rojo' => 50.00,
            'porcentaje_umbral_amarillo' => 99.00
        ]);

        $totalCaptaciones = ($weeklyStats->letreros ?? 0) + ($weeklyStats->exclusivas ?? 0);
        $meta = $kpi->meta_captaciones_semanal;
        $porcentaje = $meta > 0 ? ($totalCaptaciones / $meta) * 100 : 0;

        if ($porcentaje >= 100) {
            $semaforo = ['color' => 'green', 'label' => 'Verde', 'bg' => 'bg-emerald-500', 'text' => 'text-emerald-400', 'border' => 'border-emerald-500/20'];
        } elseif ($porcentaje >= $kpi->porcentaje_umbral_rojo) {
            $semaforo = ['color' => 'yellow', 'label' => 'Amarillo', 'bg' => 'bg-amber-500', 'text' => 'text-amber-400', 'border' => 'border-amber-500/20'];
        } else {
            $semaforo = ['color' => 'red', 'label' => 'Rojo', 'bg' => 'bg-rose-600', 'text' => 'text-rose-400', 'border' => 'border-rose-500/20'];
        }

        // 4. Recent Reports (Last 5 days)
        $recentReports = ReporteDiario::where('asesor_id', $user->id)
            ->orderBy('fecha', 'desc')
            ->limit(5)
            ->get();

        // Add dynamically traffic light helper values to history
        foreach ($recentReports as $rep) {
            $repCaps = $rep->captaciones_letrero + $rep->captaciones_exclusiva;
            $repPercent = $meta > 0 ? ($repCaps / $meta) * 100 : 0;
            if ($repPercent >= 100) {
                $rep->semaforo = ['color' => 'VERDE', 'bg' => 'bg-emerald-500', 'text' => 'text-emerald-500'];
            } elseif ($repPercent >= $kpi->porcentaje_umbral_rojo) {
                $rep->semaforo = ['color' => 'AMARILLO', 'bg' => 'bg-amber-500', 'text' => 'text-amber-500'];
            } else {
                $rep->semaforo = ['color' => 'ROJO', 'bg' => 'bg-rose-600', 'text' => 'text-rose-600'];
            }
        }

        $teamId = $user->asesorEquipo?->equipo_id;
        $teamName = 'Sin Equipo';
        if ($teamId) {
            $team = EquipoTrabajo::find($teamId);
            $teamName = $team->oficina->nombre . ' - Líder: ' . $team->teamLider->nombre;
        }

        return view('dashboard.asesor.index', compact(
            'todayReport', 'weeklyStats', 'semaforo', 
            'totalCaptaciones', 'meta', 'porcentaje', 
            'recentReports', 'teamName'
        ));
    }

    /**
     * Compile and display Team Leader Dashboard (Monitoreo).
     */
    protected function teamLeaderDashboard(User $user)
    {
        $today = Carbon::today()->toDateString();
        $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
        $endOfWeek = Carbon::now()->endOfWeek()->toDateString();

        // Find the team led by this Team Leader
        $team = $user->equipoLiderado;

        if (!$team) {
            return view('dashboard.team_leader', ['error' => 'No tienes un equipo asignado actualmente. Contacte al Director.']);
        }

        $kpi = ConfiguracionKpi::orderBy('id', 'desc')->first() ?? new ConfiguracionKpi([
            'meta_captaciones_semanal' => 10,
            'porcentaje_umbral_rojo' => 50.00,
            'porcentaje_umbral_amarillo' => 99.00
        ]);

        // Get team advisors and their stats
        $advisors = DB::table('asesor_equipo')
            ->join('usuarios', 'asesor_equipo.asesor_id', '=', 'usuarios.id')
            ->where('asesor_equipo.equipo_id', $team->id)
            ->where('usuarios.activo', 1)
            ->select('usuarios.id', 'usuarios.nombre', 'usuarios.telefono')
            ->get();

        $monitoreo = [];
        $teamStats = [
            'visitas' => 0, 'letreros' => 0, 'exclusivas' => 0, 
            'cierres' => 0, 'llamadas' => 0, 'propiedades' => 0,
            'captaciones' => 0
        ];
        $missingCount = 0;

        foreach ($advisors as $adv) {
            // Today's report
            $todayRep = ReporteDiario::where('asesor_id', $adv->id)
                ->where('fecha', $today)
                ->first();

            // Weekly accumulated
            $weeklyRep = ReporteDiario::where('asesor_id', $adv->id)
                ->whereBetween('fecha', [$startOfWeek, $endOfWeek])
                ->selectRaw('
                    SUM(visitas_realizadas) as visitas,
                    SUM(captaciones_letrero) as letreros,
                    SUM(captaciones_exclusiva) as exclusivas,
                    SUM(cierres) as cierres,
                    SUM(llamadas_realizadas) as llamadas,
                    SUM(propiedades_sistema) as propiedades
                ')->first();

            // Calculate Traffic Light
            $totalCaps = ($weeklyRep->letreros ?? 0) + ($weeklyRep->exclusivas ?? 0);
            $meta = $kpi->meta_captaciones_semanal;
            $percent = $meta > 0 ? ($totalCaps / $meta) * 100 : 0;

            if ($percent >= 100) {
                $color = 'green';
                $badge = 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20';
            } elseif ($percent >= $kpi->porcentaje_umbral_rojo) {
                $color = 'yellow';
                $badge = 'bg-amber-500/10 text-amber-400 border border-amber-500/20';
            } else {
                $color = 'red';
                $badge = 'bg-rose-500/10 text-rose-400 border border-rose-500/20';
            }

            if (!$todayRep) {
                $missingCount++;
            }

            // Sum team totals
            $teamStats['visitas'] += $weeklyRep->visitas ?? 0;
            $teamStats['letreros'] += $weeklyRep->letreros ?? 0;
            $teamStats['exclusivas'] += $weeklyRep->exclusivas ?? 0;
            $teamStats['cierres'] += $weeklyRep->cierres ?? 0;
            $teamStats['llamadas'] += $weeklyRep->llamadas ?? 0;
            $teamStats['propiedades'] += $weeklyRep->propiedades ?? 0;
            $teamStats['captaciones'] += $totalCaps;

            $monitoreo[] = [
                'id' => $adv->id,
                'nombre' => $adv->nombre,
                'telefono' => $adv->telefono,
                'reporto_hoy' => $todayRep ? true : false,
                'detalles_hoy' => $todayRep,
                'acumulado_semanal' => $weeklyRep,
                'total_captaciones' => $totalCaps,
                'color_semaforo' => $color,
                'badge' => $badge
            ];
        }

        return view('dashboard.team_leader', compact(
            'team', 'monitoreo', 'teamStats', 
            'missingCount', 'kpi'
        ));
    }

    /**
     * Compile and display Director Dashboard.
     */
    protected function directorDashboard(User $user)
    {
        $filterType = request('filter_type', 'semana');
        $startDate = null;
        $endDate = null;

        if ($filterType === 'dia') {
            $startDate = Carbon::today()->toDateString();
            $endDate = Carbon::today()->toDateString();
        } elseif ($filterType === 'semana') {
            $startDate = Carbon::now()->startOfWeek()->toDateString();
            $endDate = Carbon::now()->endOfWeek()->toDateString();
        } elseif ($filterType === 'mes') {
            $startDate = Carbon::now()->startOfMonth()->toDateString();
            $endDate = Carbon::now()->endOfMonth()->toDateString();
        } elseif ($filterType === 'personalizado') {
            $startDate = request('fecha_inicio', Carbon::now()->startOfWeek()->toDateString());
            $endDate = request('fecha_fin', Carbon::now()->endOfWeek()->toDateString());
        } else {
            $startDate = Carbon::now()->startOfWeek()->toDateString();
            $endDate = Carbon::now()->endOfWeek()->toDateString();
        }

        // 1. Stats Counter
        $stats = [
            'oficinas' => Oficina::count(),
            'asesores' => User::where('rol', 'Asesor')->count(),
            'lideres' => User::where('rol', 'Team Líder')->count(),
            'reportes_hoy' => ReporteDiario::where('fecha', Carbon::today()->toDateString())->count()
        ];

        // 2. Active KPI Settings
        $kpi = ConfiguracionKpi::orderBy('id', 'desc')->first() ?? new ConfiguracionKpi([
            'meta_captaciones_semanal' => 10,
            'porcentaje_umbral_rojo' => 50.00,
            'porcentaje_umbral_amarillo' => 99.00
        ]);

        // 3. Office Comparison using chosen date range
        $offices = Oficina::with(['equipos.asesorEnlaces.asesor.dailyReports' => function($q) use ($startDate, $endDate) {
            $q->whereBetween('fecha', [$startDate, $endDate]);
        }])->get();

        $officeComparison = [];
        foreach ($offices as $office) {
            $visitas = 0; $captaciones = 0; $cierres = 0; $llamadas = 0; $propiedades = 0;
            $advisorCount = 0;

            foreach ($office->equipos as $team) {
                foreach ($team->asesorEnlaces as $link) {
                    $advisor = $link->asesor;
                    if ($advisor && $advisor->activo) {
                        $advisorCount++;
                        $reports = $advisor->dailyReports;
                        $visitas += $reports->sum('visitas_realizadas');
                        $captaciones += $reports->sum('captaciones_letrero') + $reports->sum('captaciones_exclusiva');
                        $cierres += $reports->sum('cierres');
                        $llamadas += $reports->sum('llamadas_realizadas');
                        $propiedades += $reports->sum('propiedades_sistema');
                    }
                }
            }

            $officeComparison[] = [
                'nombre' => $office->nombre,
                'asesores' => $advisorCount,
                'visitas' => $visitas,
                'captaciones' => $captaciones,
                'cierres' => $cierres,
                'llamadas' => $llamadas,
                'propiedades' => $propiedades
            ];
        }

        // 4. Global Advisors Rankings (Weekly) using chosen date range
        $rankings = DB::table('usuarios')
            ->leftJoin('reportes_diarios', function($join) use ($startDate, $endDate) {
                $join->on('usuarios.id', '=', 'reportes_diarios.asesor_id')
                    ->whereBetween('reportes_diarios.fecha', [$startDate, $endDate]);
            })
            ->where('usuarios.rol', 'Asesor')
            ->selectRaw('
                usuarios.id,
                usuarios.nombre,
                usuarios.activo,
                COALESCE(SUM(reportes_diarios.visitas_realizadas), 0) as visitas,
                COALESCE(SUM(reportes_diarios.captaciones_letrero + reportes_diarios.captaciones_exclusiva), 0) as captaciones,
                COALESCE(SUM(reportes_diarios.cierres), 0) as cierres,
                COALESCE(SUM(reportes_diarios.llamadas_realizadas), 0) as llamadas,
                COALESCE(SUM(reportes_diarios.propiedades_sistema), 0) as propiedades
            ')
            ->groupBy('usuarios.id', 'usuarios.nombre', 'usuarios.activo')
            ->orderByDesc('captaciones')
            ->get();

        // 5. User list (Advisors & Team Leaders)
        $users = User::orderBy('rol')->orderBy('nombre')->get();

        // Let's get offices list for select dropdowns in management
        $officesList = Oficina::orderBy('nombre')->get();

        // Let's get team leaders list
        $leadersList = User::where('rol', 'Team Líder')->where('activo', 1)->orderBy('nombre')->get();

        // Let's get team leaders assigned to offices
        $teamEquiposList = EquipoTrabajo::with(['teamLider', 'oficina'])->get();

        // Let's get advisors assigned to teams
        $asesorEquiposList = AsesorEquipo::with(['asesor', 'equipo.teamLider'])->get();

        // Let's compile unassigned advisors so we can assign them!
        $unassignedAdvisors = User::where('rol', 'Asesor')
            ->where('activo', 1)
            ->whereNotExists(function($q) {
                $q->select(DB::raw(1))
                  ->from('asesor_equipo')
                  ->whereRaw('asesor_equipo.asesor_id = usuarios.id');
            })
            ->orderBy('nombre')
            ->get();

        // Let's get ALL historical reports in the system for Tab 2
        $historicalReportsQuery = ReporteDiario::with(['asesor', 'equipo.oficina'])
            ->orderBy('fecha', 'desc');

        // Apply filters if set
        if (request()->filled('hist_asesor_id')) {
            $historicalReportsQuery->where('asesor_id', request('hist_asesor_id'));
        }
        if (request()->filled('hist_oficina_id')) {
            $historicalReportsQuery->whereHas('equipo', function($q) {
                $q->where('oficina_id', request('hist_oficina_id'));
            });
        }
        if (request()->filled('hist_fecha_inicio') && request()->filled('hist_fecha_fin')) {
            $historicalReportsQuery->whereBetween('fecha', [request('hist_fecha_inicio'), request('hist_fecha_fin')]);
        }

        $historicalReports = $historicalReportsQuery->limit(100)->get();

        // Let's calculate Traffic light helper for the historical reports
        foreach ($historicalReports as $rep) {
            $repCaps = $rep->captaciones_letrero + $rep->captaciones_exclusiva;
            $repPercent = $kpi->meta_captaciones_semanal > 0 ? ($repCaps / $kpi->meta_captaciones_semanal) * 100 : 0;
            if ($repPercent >= 100) {
                $rep->semaforo = ['color' => 'VERDE', 'badge' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20'];
            } elseif ($repPercent >= $kpi->porcentaje_umbral_rojo) {
                $rep->semaforo = ['color' => 'AMARILLO', 'badge' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20'];
            } else {
                $rep->semaforo = ['color' => 'ROJO', 'badge' => 'bg-rose-500/10 text-rose-400 border border-rose-500/20'];
            }
        }

        // 6. Advisor Profiling: identifies candidates to Team Leader based on sustained weekly performance (e.g. >8 captaciones or >3 cierres)
        $candidates = [];
        foreach ($rankings as $rank) {
            if ($rank->captaciones >= 8 || $rank->cierres >= 3) {
                $candidates[] = [
                    'id' => $rank->id,
                    'nombre' => $rank->nombre,
                    'captaciones' => $rank->captaciones,
                    'cierres' => $rank->cierres,
                    'visitas' => $rank->visitas,
                    'llamadas' => $rank->llamadas,
                    'reason' => ($rank->cierres >= 3 ? 'Desempeño estelar en cierres semanales (🏆 ' . $rank->cierres . ')' : 'Alto volumen de captaciones semanales (⭐ ' . $rank->captaciones . ')')
                ];
            }
        }

        return view('dashboard.director', compact(
            'stats', 'kpi', 'officeComparison', 'rankings', 'users', 
            'filterType', 'startDate', 'endDate', 'officesList', 'leadersList',
            'teamEquiposList', 'asesorEquiposList', 'unassignedAdvisors',
            'historicalReports', 'candidates'
        ));
    }

    /**
     * Display Asesor Daily Report Creation Form (Enviar Parte Diario).
     */
    public function createReport()
    {
        $user = Auth::user();
        if (!$user->isAsesor()) {
            abort(403, 'Acción no permitida.');
        }

        $today = Carbon::today()->toDateString();

        // 1. Today's report check
        $todayReport = ReporteDiario::where('asesor_id', $user->id)
            ->where('fecha', $today)
            ->first();

        $teamId = $user->asesorEquipo?->equipo_id;
        $teamName = 'Sin Equipo';
        if ($teamId) {
            $team = EquipoTrabajo::find($teamId);
            $teamName = $team->oficina->nombre . ' - Líder: ' . $team->teamLider->nombre;
        }

        return view('dashboard.asesor.create', compact('todayReport', 'teamName'));
    }

    /**
     * Display Asesor History (Mi Historial) with filters.
     */
    public function historial(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAsesor()) {
            abort(403, 'Acción no permitida.');
        }

        $filter = $request->query('filter', 'semana'); // Default is 'semana'
        $query = ReporteDiario::where('asesor_id', $user->id)->orderBy('fecha', 'desc');

        if ($filter === 'semana') {
            $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
            $endOfWeek = Carbon::now()->endOfWeek()->toDateString();
            $query->whereBetween('fecha', [$startOfWeek, $endOfWeek]);
        } elseif ($filter === 'mes') {
            $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
            $endOfMonth = Carbon::now()->endOfMonth()->toDateString();
            $query->whereBetween('fecha', [$startOfMonth, $endOfMonth]);
        }

        $history = $query->get();

        // Add traffic lights to historical items
        $kpi = ConfiguracionKpi::orderBy('id', 'desc')->first() ?? new ConfiguracionKpi([
            'meta_captaciones_semanal' => 10,
            'porcentaje_umbral_rojo' => 50.00,
            'porcentaje_umbral_amarillo' => 99.00
        ]);

        foreach ($history as $item) {
            $itemCaps = $item->captaciones_letrero + $item->captaciones_exclusiva;
            $itemPercent = $kpi->meta_captaciones_semanal > 0 ? ($itemCaps / $kpi->meta_captaciones_semanal) * 100 : 0;
            if ($itemPercent >= 100) {
                $item->semaforo = ['color' => 'VERDE', 'bg' => 'bg-emerald-500', 'text' => 'text-emerald-500'];
            } elseif ($itemPercent >= $kpi->porcentaje_umbral_rojo) {
                $item->semaforo = ['color' => 'AMARILLO', 'bg' => 'bg-amber-500', 'text' => 'text-amber-500'];
            } else {
                $item->semaforo = ['color' => 'ROJO', 'bg' => 'bg-rose-600', 'text' => 'text-rose-600'];
            }
        }

        $teamId = $user->asesorEquipo?->equipo_id;
        $teamName = 'Sin Equipo';
        if ($teamId) {
            $team = EquipoTrabajo::find($teamId);
            $teamName = $team->oficina->nombre . ' - Líder: ' . $team->teamLider->nombre;
        }

        return view('dashboard.asesor.historial', compact('history', 'filter', 'teamName'));
    }

    /**
     * Store Asesor Daily Report.
     */
    public function storeReport(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAsesor()) {
            abort(403, 'Acción no permitida.');
        }

        $today = Carbon::today()->toDateString();

        // 1. Check if report already exists for today
        $exists = ReporteDiario::where('asesor_id', $user->id)
            ->where('fecha', $today)
            ->exists();

        if ($exists) {
            return redirect()->route('dashboard.reporte')->withErrors([
                'report' => 'Ya has enviado tu reporte para hoy. No puedes enviar otro ni editar reportes de días pasados.',
            ]);
        }

        // 2. Custom validation: Visitas, llamadas, etc. must be numbers
        $validated = $request->validate([
            'visitas_realizadas' => 'required|integer|min:0',
            'llamadas_realizadas' => 'required|integer|min:0',
            'captaciones_letrero' => 'required|integer|min:0',
            'captaciones_exclusiva' => 'required|integer|min:0',
            'cierres' => 'required|integer|min:0',
            'propiedades_sistema' => 'required|integer|min:0',
        ], [
            'visitas_realizadas.required' => 'Visitas Realizadas es obligatorio.',
            'visitas_realizadas.integer' => 'Visitas Realizadas debe ser un número entero.',
            'llamadas_realizadas.required' => 'Llamadas Realizadas es obligatorio.',
            'llamadas_realizadas.integer' => 'Llamadas Realizadas debe ser un número entero.',
            'captaciones_letrero.required' => 'Captaciones con Letrero es obligatorio.',
            'captaciones_letrero.integer' => 'Captaciones con Letrero debe ser un número entero.',
            'captaciones_exclusiva.required' => 'Captaciones con Exclusiva es obligatorio.',
            'captaciones_exclusiva.integer' => 'Captaciones con Exclusiva debe ser un número entero.',
            'cierres.required' => 'Cierres Realizados es obligatorio.',
            'cierres.integer' => 'Cierres Realizados debe ser un número entero.',
            'propiedades_sistema.required' => 'Propiedades Subidas a AlphaX es obligatorio.',
            'propiedades_sistema.integer' => 'Propiedades Subidas a AlphaX debe ser un número entero.',
        ]);

        // 3. Custom validation: If llamadas_realizadas > 0, then numero_llamado is REQUIRED AND must match count
        $callsCount = (int) $validated['llamadas_realizadas'];
        $calledNumbers = $request->input('numero_llamado');

        if ($callsCount > 0) {
            if (empty(trim($calledNumbers))) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors([
                        'numero_llamado' => "❌ Registraste $callsCount llamadas pero no ingresaste ningún número. Ingresa exactamente $callsCount número(s) separado(s) por coma.",
                    ]);
            }

            // Count the numbers provided
            $numbers = explode(',', $calledNumbers);
            $numbersCount = count(array_filter(array_map('trim', $numbers)));

            if ($numbersCount !== $callsCount) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors([
                        'numero_llamado' => "❌ No coinciden: ingresaste $numbersCount número(s) pero registraste $callsCount llamadas. Deben ser exactamente iguales.",
                    ]);
            }
        }

        // Find the team of this advisor
        $team = $user->asesorEquipo;
        if (!$team) {
            return redirect()->route('dashboard.reporte')->withErrors([
                'report' => 'No estás asignado a ningún equipo activo. Contacta al Director.',
            ]);
        }

        // Create Report (Locked to today's date)
        $report = ReporteDiario::create([
            'asesor_id' => $user->id,
            'equipo_id' => $team->equipo_id,
            'fecha' => $today,
            'visitas_realizadas' => $validated['visitas_realizadas'],
            'captaciones_letrero' => $validated['captaciones_letrero'],
            'captaciones_exclusiva' => $validated['captaciones_exclusiva'],
            'cierres' => $validated['cierres'],
            'llamadas_realizadas' => $validated['llamadas_realizadas'],
            'propiedades_sistema' => $validated['propiedades_sistema'],
            'origen_reporte' => 'App'
        ]);

        // Store called numbers if entered
        if (!empty(trim($calledNumbers))) {
            $numbers = explode(',', $calledNumbers);
            foreach ($numbers as $num) {
                $trimmed = trim($num);
                if (!empty($trimmed)) {
                    DB::table('reporte_llamadas')->insert([
                        'reporte_diario_id' => $report->id,
                        'numero_telefono' => $trimmed,
                        'hora_registro' => Carbon::now()
                    ]);
                }
            }
        }

        return redirect()->route('dashboard')->with('success', '¡Tu parte diario ha sido registrado exitosamente para hoy!');
    }

    /**
     * Handle incoming POST requests to /dashboard based on role.
     */
    public function handlePost(Request $request)
    {
        $user = Auth::user();

        if ($user->isAsesor()) {
            return $this->storeReport($request);
        } elseif ($user->isDirector()) {
            $action = $request->input('director_action');
            if ($action === 'create_user') {
                return $this->createDirectorUser($request);
            } elseif ($action === 'update_user') {
                return $this->updateDirectorUser($request);
            } elseif ($action === 'toggle_user') {
                return $this->toggleDirectorUser($request);
            } elseif ($action === 'create_office') {
                return $this->createDirectorOffice($request);
            } elseif ($action === 'update_office') {
                return $this->updateDirectorOffice($request);
            } elseif ($action === 'assign_leader_office') {
                return $this->assignLeaderOffice($request);
            } elseif ($action === 'assign_asesor_team') {
                return $this->assignAsesorTeam($request);
            } elseif ($action === 'update_kpis') {
                return $this->updateKpis($request);
            }
            return redirect()->back()->withErrors(['error' => 'Acción de director no especificada o no válida.']);
        }

        abort(403, 'Acción no permitida.');
    }

    protected function createDirectorUser(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required|string|min:6',
            'telefono' => 'nullable|string|max:30',
            'rol' => 'required|in:Asesor,Team Líder,Director',
            'activo' => 'required|boolean',
        ]);

        User::create([
            'nombre' => $validated['nombre'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'telefono' => $validated['telefono'],
            'rol' => $validated['rol'],
            'activo' => $validated['activo'],
        ]);

        return redirect()->route('dashboard')->with('success', '¡Usuario creado exitosamente!');
    }

    protected function updateDirectorUser(Request $request)
    {
        $user_id = $request->input('user_id');
        $targetUser = User::findOrFail($user_id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios,email,' . $targetUser->id,
            'password' => 'nullable|string|min:6',
            'telefono' => 'nullable|string|max:30',
            'rol' => 'required|in:Asesor,Team Líder,Director',
            'activo' => 'required|boolean',
        ]);

        $data = [
            'nombre' => $validated['nombre'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'],
            'rol' => $validated['rol'],
            'activo' => $validated['activo'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $targetUser->update($data);

        return redirect()->route('dashboard')->with('success', '¡Usuario actualizado exitosamente!');
    }

    protected function toggleDirectorUser(Request $request)
    {
        $user_id = $request->input('user_id');
        $targetUser = User::findOrFail($user_id);
        $targetUser->update(['activo' => !$targetUser->activo]);

        $statusStr = $targetUser->activo ? 'activado' : 'desactivado';
        return redirect()->route('dashboard')->with('success', "¡Usuario {$targetUser->nombre} ha sido {$statusStr} exitosamente!");
    }

    protected function createDirectorOffice(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|unique:oficinas,nombre|max:255',
        ]);

        Oficina::create([
            'nombre' => $validated['nombre'],
        ]);

        return redirect()->route('dashboard')->with('success', '¡Oficina/Sucursal creada exitosamente!');
    }

    protected function updateDirectorOffice(Request $request)
    {
        $oficina_id = $request->input('oficina_id');
        $office = Oficina::findOrFail($oficina_id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:oficinas,nombre,' . $office->id,
        ]);

        $office->update([
            'nombre' => $validated['nombre'],
        ]);

        return redirect()->route('dashboard')->with('success', '¡Oficina/Sucursal actualizada exitosamente!');
    }

    protected function assignLeaderOffice(Request $request)
    {
        $validated = $request->validate([
            'team_lider_id' => 'required|exists:usuarios,id',
            'oficina_id' => 'required|exists:oficinas,id',
        ]);

        // Check if this leader already has a team. If so, update it. If not, create it.
        $team = EquipoTrabajo::where('team_lider_id', $validated['team_lider_id'])->first();

        if ($team) {
            $team->update(['oficina_id' => $validated['oficina_id']]);
        } else {
            EquipoTrabajo::create([
                'team_lider_id' => $validated['team_lider_id'],
                'oficina_id' => $validated['oficina_id'],
            ]);
        }

        return redirect()->route('dashboard')->with('success', '¡Team Líder asignado a la Oficina exitosamente!');
    }

    protected function assignAsesorTeam(Request $request)
    {
        $validated = $request->validate([
            'asesor_id' => 'required|exists:usuarios,id',
            'equipo_id' => 'required|exists:equipos_trabajo,id',
        ]);

        // Link advisor to the team
        $link = AsesorEquipo::where('asesor_id', $validated['asesor_id'])->first();

        if ($link) {
            $link->update(['equipo_id' => $validated['equipo_id']]);
        } else {
            AsesorEquipo::create([
                'asesor_id' => $validated['asesor_id'],
                'equipo_id' => $validated['equipo_id'],
            ]);
        }

        return redirect()->route('dashboard')->with('success', '¡Asesor asignado al equipo del Team Líder exitosamente!');
    }

    /**
     * Update TODAY's Asesor report (only today allowed, past days are locked).
     */
    public function updateTodayReport(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAsesor()) {
            abort(403, 'Acción no permitida.');
        }

        $today = Carbon::today()->toDateString();

        // Find strictly today's report — past reports are completely locked
        $report = ReporteDiario::where('asesor_id', $user->id)
            ->where('fecha', $today)
            ->first();

        if (!$report) {
            return redirect()->route('dashboard.reporte')->withErrors([
                'report' => 'No existe un reporte para hoy que puedas editar.',
            ]);
        }

        // Same validations as storeReport — integers only
        $validated = $request->validate([
            'visitas_realizadas'   => 'required|integer|min:0',
            'llamadas_realizadas'  => 'required|integer|min:0',
            'captaciones_letrero'  => 'required|integer|min:0',
            'captaciones_exclusiva'=> 'required|integer|min:0',
            'cierres'              => 'required|integer|min:0',
            'propiedades_sistema'  => 'required|integer|min:0',
        ], [
            'visitas_realizadas.required'    => 'Visitas Realizadas es obligatorio.',
            'visitas_realizadas.integer'    => 'Visitas Realizadas debe ser un número entero.',
            'llamadas_realizadas.required'   => 'Llamadas Realizadas es obligatorio.',
            'llamadas_realizadas.integer'   => 'Llamadas Realizadas debe ser un número entero.',
            'captaciones_letrero.required'  => 'Captaciones con Letrero es obligatorio.',
            'captaciones_letrero.integer'   => 'Captaciones con Letrero debe ser un número entero.',
            'captaciones_exclusiva.required'=> 'Captaciones con Exclusiva es obligatorio.',
            'captaciones_exclusiva.integer' => 'Captaciones con Exclusiva debe ser un número entero.',
            'cierres.required'              => 'Cierres Realizados es obligatorio.',
            'cierres.integer'               => 'Cierres Realizados debe ser un número entero.',
            'propiedades_sistema.required'  => 'Propiedades Subidas a AlphaX es obligatorio.',
            'propiedades_sistema.integer'   => 'Propiedades Subidas a AlphaX debe ser un número entero.',
        ]);

        // Phone numbers required if calls > 0
        $callsCount    = (int) $validated['llamadas_realizadas'];
        $calledNumbers = $request->input('numero_llamado');

        if ($callsCount > 0) {
            if (empty(trim($calledNumbers ?? ''))) {
                return redirect()->back()->withInput()->withErrors([
                    'numero_llamado' => "❌ Registraste $callsCount llamadas pero no ingresaste ningún número. Ingresa exactamente $callsCount número(s) separado(s) por coma.",
                ]);
            }

            // Count the numbers provided
            $numbers = explode(',', $calledNumbers);
            $numbersCount = count(array_filter(array_map('trim', $numbers)));

            if ($numbersCount !== $callsCount) {
                return redirect()->back()->withInput()->withErrors([
                    'numero_llamado' => "❌ No coinciden: ingresaste $numbersCount número(s) pero registraste $callsCount llamadas. Deben ser exactamente iguales.",
                ]);
            }
        }

        // Update the report
        $report->update([
            'visitas_realizadas'    => $validated['visitas_realizadas'],
            'captaciones_letrero'   => $validated['captaciones_letrero'],
            'captaciones_exclusiva' => $validated['captaciones_exclusiva'],
            'cierres'               => $validated['cierres'],
            'llamadas_realizadas'   => $validated['llamadas_realizadas'],
            'propiedades_sistema'   => $validated['propiedades_sistema'],
        ]);

        // Replace called phone numbers: delete old ones and re-insert
        DB::table('reporte_llamadas')->where('reporte_diario_id', $report->id)->delete();

        if (!empty(trim($calledNumbers ?? ''))) {
            foreach (explode(',', $calledNumbers) as $num) {
                $trimmed = trim($num);
                if (!empty($trimmed)) {
                    DB::table('reporte_llamadas')->insert([
                        'reporte_diario_id' => $report->id,
                        'numero_telefono'   => $trimmed,
                        'hora_registro'     => Carbon::now(),
                    ]);
                }
            }
        }

        return redirect()->route('dashboard')->with('success', '¡Tu parte diario de hoy ha sido actualizado correctamente!');
    }

    /**
     * Update KPI configurations (Director only).
     */
    protected function updateKpis(Request $request)
    {
        $validated = $request->validate([
            'meta_captaciones_semanal' => 'required|integer|min:1',
            'porcentaje_umbral_rojo' => 'required|numeric|min:1|max:99',
            'porcentaje_umbral_amarillo' => 'required|numeric|min:1|max:100',
        ]);

        ConfiguracionKpi::create([
            'meta_captaciones_semanal' => $validated['meta_captaciones_semanal'],
            'porcentaje_umbral_rojo' => $validated['porcentaje_umbral_rojo'],
            'porcentaje_umbral_amarillo' => $validated['porcentaje_umbral_amarillo'],
            'vigente_desde' => Carbon::now()->startOfWeek()->toDateString(),
        ]);

        cache()->forget('kpi_weekly_captaciones_target');

        return redirect()->route('dashboard')->with('success', '¡KPIs actualizados exitosamente!');
    }

    /**
     * Mostrar historial de un asesor (para Team Líder)
     */
    public function teamLeaderAsesorHistorial($asesorId)
    {
        $teamLeader = Auth::user();

        if (!$teamLeader->isTeamLeader()) {
            abort(403, 'Solo los Team Líderes pueden acceder a esta vista.');
        }

        $team = $teamLeader->equipoLiderado;
        if (!$team) {
            abort(403, 'No tienes equipo asignado.');
        }

        $asesor = User::findOrFail($asesorId);

        $asesorEnEquipo = DB::table('asesor_equipo')
            ->where('asesor_id', $asesor->id)
            ->where('equipo_id', $team->id)
            ->first();

        if (!$asesorEnEquipo) {
            abort(403, 'Este asesor no pertenece a tu equipo.');
        }

        $kpi = ConfiguracionKpi::orderBy('id', 'desc')->first() ?? new ConfiguracionKpi([
            'meta_captaciones_semanal' => 10,
            'porcentaje_umbral_rojo' => 50.00,
            'porcentaje_umbral_amarillo' => 99.00
        ]);

        $reportes = ReporteDiario::where('asesor_id', $asesor->id)
            ->orderBy('fecha', 'desc')
            ->paginate(20);

        foreach ($reportes as $reporte) {
            $totalCaps = $reporte->captaciones_letrero + $reporte->captaciones_exclusiva;
            $meta = $kpi->meta_captaciones_semanal;
            $percent = $meta > 0 ? ($totalCaps / $meta) * 100 : 0;

            if ($percent >= 100) {
                $reporte->semaforo = ['color' => 'VERDE', 'bg' => 'bg-emerald-500', 'badge' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20'];
            } elseif ($percent >= $kpi->porcentaje_umbral_rojo) {
                $reporte->semaforo = ['color' => 'AMARILLO', 'bg' => 'bg-amber-500', 'badge' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20'];
            } else {
                $reporte->semaforo = ['color' => 'ROJO', 'bg' => 'bg-rose-600', 'badge' => 'bg-rose-500/10 text-rose-400 border border-rose-500/20'];
            }

            $reporte->llamadas = $reporte->llamadasDetalle;
        }

        return view('dashboard.team_leader_historial', compact(
            'team', 'asesor', 'reportes', 'kpi'
        ));
    }
}
