<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'type', 'category_id', 'start_date', 'end_date', 
        'location', 'status', 'max_teams'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function matches()
    {
        return $this->hasMany(MatchGame::class);
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'tournament_teams');
    }
}