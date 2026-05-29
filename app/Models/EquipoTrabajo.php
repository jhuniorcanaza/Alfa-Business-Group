<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EquipoTrabajo extends Model
{
    protected $table = 'equipos_trabajo';

    protected $fillable = [
        'team_lider_id',
        'oficina_id',
    ];

    /**
     * Get the Team Leader of this team.
     */
    public function teamLider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'team_lider_id');
    }

    /**
     * Get the Office of this team.
     */
    public function oficina(): BelongsTo
    {
        return $this->belongsTo(Oficina::class, 'oficina_id');
    }

    /**
     * Get the advisor links belonging to this team.
     */
    public function asesorEnlaces(): HasMany
    {
        return $this->hasMany(AsesorEquipo::class, 'equipo_id');
    }
}
