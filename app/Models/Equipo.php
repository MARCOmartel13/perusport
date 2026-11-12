<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $fillable = ['nombre', 'logo', 'capitan_id'];

    public function torneos()
    {
        return $this->belongsToMany(Torneo::class, 'equipo_torneo')->withTimestamps();
    }

    public function capitan()
    {
        return $this->belongsTo(User::class, 'capitan_id');
    }
}