<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReporteLlamada extends Model
{
    protected $table = 'reporte_llamadas';

    public $timestamps = false; // The schema doesn't have updated_at, only hora_registro as timestamp

    protected $fillable = [
        'reporte_diario_id',
        'numero_telefono',
        'hora_registro',
    ];

    /**
     * Get the associated daily report.
     */
    public function reporteDiario(): BelongsTo
    {
        return $this->belongsTo(ReporteDiario::class, 'reporte_diario_id');
    }
}
