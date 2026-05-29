<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReporteDiario extends Model
{
    protected $table = 'reportes_diarios';

    protected $fillable = [
        'asesor_id',
        'equipo_id',
        'fecha',
        'visitas_realizadas',
        'captaciones_letrero',
        'captaciones_exclusiva',
        'cierres',
        'llamadas_realizadas',
        'propiedades_sistema',
        'origen_reporte',
    ];

    protected $casts = [
        'fecha' => 'date',
        'visitas_realizadas' => 'integer',
        'captaciones_letrero' => 'integer',
        'captaciones_exclusiva' => 'integer',
        'cierres' => 'integer',
        'llamadas_realizadas' => 'integer',
        'propiedades_sistema' => 'integer',
    ];

    /**
     * Get the Advisor who submitted this report.
     */
    public function asesor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asesor_id');
    }

    /**
     * Get the Team associated with this report.
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(EquipoTrabajo::class, 'equipo_id');
    }

    /**
     * Get the detailed calls/numbers logged in this report.
     */
    public function llamadasDetalle(): HasMany
    {
        return $this->hasMany(ReporteLlamada::class, 'reporte_diario_id');
    }
}
