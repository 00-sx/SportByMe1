<?php

namespace App\Http\Controllers\Entrenador;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;

class TeamController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $teams = $user->equiposAsignados()
            ->with(['category'])
            ->paginate(10);

        return view('entrenador.teams.index', compact('teams'));
    }

    public function show(Team $team)
    {
        $user = auth()->user();
        if (!$user->equiposAsignados()->where('teams.id', $team->id)->exists()) {
            abort(403, 'No tienes acceso a este equipo.');
        }

        $players = User::where('team_id', $team->id)
            ->where('role_id', function($query) {
                $query->select('id')->from('roles')->where('name', 'deportista');
            })
            ->with(['payments', 'attendances', 'evaluations'])
            ->get();

        return view('entrenador.teams.show', compact('team', 'players'));
    }
}