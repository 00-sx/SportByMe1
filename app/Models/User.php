<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'status',
        'first_login',
        'document',
        'birth_date',
        'address',
        'phone',
        'profile_photo',
        'position',
        'jersey_number',
        'player_status',
        'team_id',
        'category_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con la tabla roles
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function trainingsAsTrainer()
    {
        return $this->hasMany(Training::class, 'trainer_id');
    }

    public function administrativeRecords()
    {
        return $this->hasMany(AdministrativeRecord::class);
    }

    public function financialMovements()
    {
        return $this->hasMany(FinancialMovement::class);
    }

    public function equiposAsignados()
    {
        return $this->belongsToMany(Team::class, 'entrenador_equipo', 'entrenador_id', 'equipo_id')
                    ->using(\App\Models\EntrenadorEquipo::class)
                    ->withTimestamps()
                    ->withPivot('fecha_asignacion');
    }
}
