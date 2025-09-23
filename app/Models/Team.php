<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'category_id', 'logo', 'status', 'trainer_id'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function entrenadores()
    {
        return $this->belongsToMany(User::class, 'entrenador_equipo', 'equipo_id', 'entrenador_id')
                    ->using(\App\Models\EntrenadorEquipo::class)
                    ->withTimestamps()
                    ->withPivot('fecha_asignacion');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function trainings()
    {
        return $this->hasMany(Training::class);
    }

    public function competitions()
    {
        return $this->hasMany(Competition::class);
    }

    public function players()
    {
        return $this->users()->whereHas('role', function($query) {
            $query->where('name', 'deportista');
        });
    }
}