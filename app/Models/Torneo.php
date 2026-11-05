<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Torneo extends Model
{
    use HasFactory;

    protected $table = 'torneos';

    protected $fillable = [
        'usuario_id',
        'nombre',
        'deporte',
        'formato',
        'max_equipos',
        'estado',
    ];

    public function organizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function equipos(): BelongsToMany
    {
        return $this->belongsToMany(Equipo::class, 'equipo_torneo')->withTimestamps();
    }

    public function partidos(): HasMany
    {
        return $this->hasMany(Partido::class, 'torneo_id');
    }
}