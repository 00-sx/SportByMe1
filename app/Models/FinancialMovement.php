<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'type', 'category', 'concept', 'amount', 'movement_date', 
        'reference', 'description', 'status'
    ];

    protected $casts = [
        'movement_date' => 'date',
        'amount' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
