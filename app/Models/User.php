<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'usuarios';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'email',
        'password',
        'telefono',
        'rol',
        'activo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /**
     * Accessor for 'name' to keep compatibility with Laravel Breeze views.
     */
    public function getNameAttribute()
    {
        return $this->nombre;
    }

    /**
     * Mutator for 'name' to keep compatibility with Laravel Breeze forms.
     */
    public function setNameAttribute($value)
    {
        $this->nombre = $value;
    }

    /**
     * Check if the user is an Advisor (Asesor).
     */
    public function isAsesor(): bool
    {
        return $this->rol === 'Asesor';
    }

    /**
     * Check if the user is a Team Leader (Team Líder).
     */
    public function isTeamLeader(): bool
    {
        return $this->rol === 'Team Líder';
    }

    /**
     * Check if the user is a Director (Director).
     */
    public function isDirector(): bool
    {
        return $this->rol === 'Director';
    }

    /**
     * Get the daily reports submitted by the Advisor.
     */
    public function dailyReports(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ReporteDiario::class, 'asesor_id');
    }

    /**
     * Get the team link for the Advisor.
     */
    public function asesorEquipo(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(AsesorEquipo::class, 'asesor_id');
    }

    /**
     * Get the team managed by this Team Leader.
     */
    public function equipoLiderado(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(EquipoTrabajo::class, 'team_lider_id');
    }
}
