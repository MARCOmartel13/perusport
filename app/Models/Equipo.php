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

    protected $table = 'equipos';

    protected $fillable = ['capitan_id', 'nombre', 'logo'];

    public function capitan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'capitan_id');
    }

    public function torneos(): BelongsToMany
    {
        return $this->belongsToMany(Torneo::class, 'equipo_torneo')->withTimestamps();
    }

    public function partidosLocal(): HasMany
    {
        return $this->hasMany(Partido::class, 'equipo_local_id');
    }

    public function partidosVisitante(): HasMany
    {
        return $this->hasMany(Partido::class, 'equipo_visitante_id');
    }
}