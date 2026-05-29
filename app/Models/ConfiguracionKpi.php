<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracionKpi extends Model
{
    protected $table = 'configuracion_kpis';

    protected $fillable = [
        'meta_captaciones_semanal',
        'porcentaje_umbral_rojo',
        'porcentaje_umbral_amarillo',
        'vigente_desde',
    ];

    protected $casts = [
        'meta_captaciones_semanal' => 'integer',
        'porcentaje_umbral_rojo' => 'float',
        'porcentaje_umbral_amarillo' => 'float',
        'vigente_desde' => 'date',
    ];
}
