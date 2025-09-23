<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\MatchGame;
use App\Models\Team;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TournamentController extends Controller
{
    public function index(Request $request)
    {
        $query = Tournament::with(['category']);

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $tournaments = $query->paginate(10);
        $categories = Category::where('status', true)->get();

        return view('admin.tournaments.index', compact('tournaments', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('status', true)->get();
        return view('admin.tournaments.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:torneo,liga,copa',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'location' => 'required|string|max:255',
            'max_teams' => 'required|integer|min:2|max:32'
        ]);

        Tournament::create($request->all());
        return redirect()->route('admin.tournaments.index')->with('success', 'Torneo creado exitosamente.');
    }

    public function show(Tournament $tournament)
    {
        $tournament->load(['category', 'teams', 'matches.teamHome', 'matches.teamAway']);
        $standings = $this->getStandings($tournament);
        
        return view('admin.tournaments.show', compact('tournament', 'standings'));
    }

    public function edit(Tournament $tournament)
    {
        $categories = Category::where('status', true)->get();
        return view('admin.tournaments.edit', compact('tournament', 'categories'));
    }

    public function update(Request $request, Tournament $tournament)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:torneo,liga,copa',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'location' => 'required|string|max:255',
            'status' => 'required|in:activo,finalizado,suspendido',
            'max_teams' => 'required|integer|min:2|max:32'
        ]);

        $tournament->update($request->all());
        return redirect()->route('admin.tournaments.index')->with('success', 'Torneo actualizado exitosamente.');
    }

    public function destroy(Tournament $tournament)
    {
        $tournament->delete();
        return redirect()->route('admin.tournaments.index')->with('success', 'Torneo eliminado exitosamente.');
    }

    public function teams(Tournament $tournament)
    {
        $tournament->load(['teams', 'category']);
        $availableTeams = Team::where('category_id', $tournament->category_id)
                             ->where('status', true)
                             ->whereNotIn('id', $tournament->teams->pluck('id'))
                             ->get();
        
        return view('admin.tournaments.teams', compact('tournament', 'availableTeams'));
    }

    public function addTeam(Request $request, Tournament $tournament)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id'
        ]);

        if ($tournament->teams()->count() >= $tournament->max_teams) {
            return back()->withErrors(['msg' => 'El torneo ya tiene el máximo de equipos permitidos.']);
        }

        $tournament->teams()->attach($request->team_id);
        return back()->with('success', 'Equipo agregado al torneo.');
    }

    public function removeTeam(Tournament $tournament, Team $team)
    {
        $tournament->teams()->detach($team->id);
        return back()->with('success', 'Equipo removido del torneo.');
    }

    public function matches(Tournament $tournament)
    {
        $matches = MatchGame::where('tournament_id', $tournament->id)
                       ->with(['teamHome', 'teamAway'])
                       ->orderBy('match_date')
                       ->paginate(10);
        
        return view('admin.tournaments.matches', compact('tournament', 'matches'));
    }

    public function createMatch(Tournament $tournament)
    {
        $teams = $tournament->teams;
        return view('admin.tournaments.create-match', compact('tournament', 'teams'));
    }

    public function storeMatch(Request $request, Tournament $tournament)
    {
        $request->validate([
            'team_home_id' => 'required|exists:teams,id',
            'team_away_id' => 'required|exists:teams,id|different:team_home_id',
            'match_date' => 'required|date',
            'location' => 'required|string|max:255',
            'round' => 'nullable|string|max:255'
        ]);

        MatchGame::create([
            'tournament_id' => $tournament->id,
            'team_home_id' => $request->team_home_id,
            'team_away_id' => $request->team_away_id,
            'match_date' => $request->match_date,
            'location' => $request->location,
            'round' => $request->round
        ]);

        return redirect()->route('admin.tournaments.matches', $tournament)->with('success', 'Partido creado exitosamente.');
    }

    public function editMatch(Tournament $tournament, MatchGame $match)
    {
        $teams = $tournament->teams;
        return view('admin.tournaments.edit-match', compact('tournament', 'match', 'teams'));
    }

    public function updateMatch(Request $request, Tournament $tournament, MatchGame $match)
    {
        $request->validate([
            'team_home_id' => 'required|exists:teams,id',
            'team_away_id' => 'required|exists:teams,id|different:team_home_id',
            'match_date' => 'required|date',
            'location' => 'required|string|max:255',
            'goals_home' => 'nullable|integer|min:0',
            'goals_away' => 'nullable|integer|min:0',
            'status' => 'required|in:programado,jugado,suspendido',
            'round' => 'nullable|string|max:255'
        ]);

        $match->update($request->all());
        
        if ($request->status === 'jugado' && $request->filled(['goals_home', 'goals_away'])) {
            $this->updateStandings($tournament, $match);
        }

        return redirect()->route('admin.tournaments.matches', $tournament)->with('success', 'Partido actualizado exitosamente.');
    }

    public function reports()
    {
        $activeTournaments = Tournament::where('status', 'activo')->with('category')->get();
        $recentMatches = MatchGame::with(['tournament', 'teamHome', 'teamAway'])
                             ->where('status', 'jugado')
                             ->orderBy('match_date', 'desc')
                             ->limit(10)
                             ->get();
        
        return view('admin.tournaments.reports', compact('activeTournaments', 'recentMatches'));
    }

    private function getStandings(Tournament $tournament)
    {
        return DB::table('tournament_teams')
                 ->join('teams', 'tournament_teams.team_id', '=', 'teams.id')
                 ->where('tournament_teams.tournament_id', $tournament->id)
                 ->select('teams.name', 'tournament_teams.*')
                 ->orderBy('points', 'desc')
                 ->orderBy('goals_for', 'desc')
                 ->get();
    }

    private function updateStandings(Tournament $tournament, MatchGame $match)
    {
        $homeTeam = $tournament->teams()->where('team_id', $match->team_home_id)->first();
        $awayTeam = $tournament->teams()->where('team_id', $match->team_away_id)->first();

        if ($homeTeam && $awayTeam) {
            $homeStats = $homeTeam->pivot;
            $awayStats = $awayTeam->pivot;

            // Actualizar estadísticas
            $homeStats->matches_played++;
            $awayStats->matches_played++;
            $homeStats->goals_for += $match->goals_home;
            $homeStats->goals_against += $match->goals_away;
            $awayStats->goals_for += $match->goals_away;
            $awayStats->goals_against += $match->goals_home;

            if ($match->goals_home > $match->goals_away) {
                $homeStats->matches_won++;
                $homeStats->points += 3;
                $awayStats->matches_lost++;
            } elseif ($match->goals_home < $match->goals_away) {
                $awayStats->matches_won++;
                $awayStats->points += 3;
                $homeStats->matches_lost++;
            } else {
                $homeStats->matches_drawn++;
                $awayStats->matches_drawn++;
                $homeStats->points += 1;
                $awayStats->points += 1;
            }

            DB::table('tournament_teams')
              ->where('tournament_id', $tournament->id)
              ->where('team_id', $match->team_home_id)
              ->update((array) $homeStats);

            DB::table('tournament_teams')
              ->where('tournament_id', $tournament->id)
              ->where('team_id', $match->team_away_id)
              ->update((array) $awayStats);
        }
    }
}