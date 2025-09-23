<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class EntrenadorEquipo extends Pivot
{
    protected $table = 'entrenador_equipo';

    protected $casts = [
        'fecha_asignacion' => 'datetime',
    ];
}