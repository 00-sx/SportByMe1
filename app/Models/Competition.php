<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'type', 'team_id', 'opponent', 'date', 'location', 
        'matches_won', 'matches_lost', 'status'
    ];

    protected $casts = [
        'date' => 'date'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}