<?php

namespace App\Http\Controllers\Deportista;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\MatchGame;

class TournamentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $tournaments = Tournament::whereHas('teams', function($query) use ($user) {
            $query->where('teams.id', $user->team_id);
        })->with(['teams'])->paginate(10);

        return view('deportista.tournaments.index', compact('tournaments'));
    }

    public function show(Tournament $tournament)
    {
        $user = auth()->user();
        
        // Verificar que el deportista pertenece a un equipo del torneo
        $isParticipant = $tournament->teams()->where('teams.id', $user->team_id)->exists();
        if (!$isParticipant) {
            abort(403, 'No tienes acceso a este torneo.');
        }

        $matches = MatchGame::where('tournament_id', $tournament->id)
            ->where(function($query) use ($user) {
                $query->where('home_team_id', $user->team_id)
                      ->orWhere('away_team_id', $user->team_id);
            })
            ->with(['homeTeam', 'awayTeam'])
            ->orderBy('match_date')
            ->get();

        return view('deportista.tournaments.show', compact('tournament', 'matches'));
    }
}