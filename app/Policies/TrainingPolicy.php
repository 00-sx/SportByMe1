<?php

namespace App\Policies;

use App\Models\Training;
use App\Models\User;

class TrainingPolicy
{
    public function view(User $user, Training $training)
    {
        return $training->team && $training->team->entrenadores()->where('users.id', $user->id)->exists();
    }

    public function update(User $user, Training $training)
    {
        return $training->team && $training->team->entrenadores()->where('users.id', $user->id)->exists();
    }

    public function delete(User $user, Training $training)
    {
        return $training->team && $training->team->entrenadores()->where('users.id', $user->id)->exists();
    }
}