<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipo extends Model
{
    use HasFactory;

    /**
     * Tabla asociada en la base de datos.
     *
     * @var string
     */
    protected $table = 'equipos';

    /**
     * Atributos asignables de forma masiva.
     *
     * @var list<string>
     */
    protected $fillable = [
        'capitan_id',
        'nombre',
        'delegado',
        'contacto',
        'escudo',
    ];

    /**
     * Torneos en los que participa este equipo (relación N:M).
     */
    public function torneos(): BelongsToMany
    {
        return $this->belongsToMany(Torneo::class, 'equipo_torneo')
            ->withTimestamps();
    }

    /**
     * Usuario cliente que registró o capitanea el equipo.
     */
    public function capitan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'capitan_id');
    }

    /**
     * Partidos disputados en condición de equipo local.
     */
    public function partidosLocal(): HasMany
    {
        return $this->hasMany(Partido::class, 'equipo_local_id');
    }

    /**
     * Partidos disputados en condición de equipo visitante.
     */
    public function partidosVisitante(): HasMany
    {
        return $this->hasMany(Partido::class, 'equipo_visitante_id');
    }
}