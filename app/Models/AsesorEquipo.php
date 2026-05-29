<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AsesorEquipo extends Model
{
    protected $table = 'asesor_equipo';

    protected $fillable = [
        'asesor_id',
        'equipo_id',
    ];

    /**
     * Get the Advisor user.
     */
    public function asesor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asesor_id');
    }

    /**
     * Get the Team.
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(EquipoTrabajo::class, 'equipo_id');
    }
}
