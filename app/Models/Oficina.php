<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Oficina extends Model
{
    protected $table = 'oficinas';

    protected $fillable = [
        'nombre',
    ];

    /**
     * Get the teams working in this office.
     */
    public function equipos(): HasMany
    {
        return $this->hasMany(EquipoTrabajo::class, 'oficina_id');
    }
}
