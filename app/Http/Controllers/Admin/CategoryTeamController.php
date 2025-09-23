<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Team;
use App\Models\User;
use App\Models\Competition;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryTeamController extends Controller
{
    public function index(Request $request)
    {
        $categoriesQuery = Category::withCount('teams');
        $teamsQuery = Team::with('category');

        if ($request->filled('category_name')) {
            $categoriesQuery->where('name', 'like', '%' . $request->category_name . '%');
        }

        if ($request->filled('category_status')) {
            $categoriesQuery->where('status', $request->category_status);
        }

        if ($request->filled('team_name')) {
            $teamsQuery->where('name', 'like', '%' . $request->team_name . '%');
        }

        if ($request->filled('team_category')) {
            $teamsQuery->where('category_id', $request->team_category);
        }

        if ($request->filled('team_status')) {
            $teamsQuery->where('status', $request->team_status);
        }

        $categories = $categoriesQuery->paginate(5, ['*'], 'categories_page');
        $teams = $teamsQuery->paginate(5, ['*'], 'teams_page');
        $allCategories = Category::where('status', true)->get();

        return view('admin.category-teams.index', compact('categories', 'teams', 'allCategories'));
    }

    // Categorías
    public function createCategory()
    {
        return view('admin.category-teams.create-category');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'boolean'
        ]);

        Category::create($request->all());
        return redirect()->route('admin.category-teams.index')->with('success', 'Categoría creada exitosamente.');
    }

    public function editCategory(Category $category)
    {
        return view('admin.category-teams.edit-category', compact('category'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'boolean'
        ]);

        $category->update($request->all());
        return redirect()->route('admin.category-teams.index')->with('success', 'Categoría actualizada exitosamente.');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.category-teams.index')->with('success', 'Categoría eliminada exitosamente.');
    }

    // Equipos
    public function createTeam()
    {
        $categories = Category::where('status', true)->get();
        return view('admin.category-teams.create-team', compact('categories'));
    }

    public function storeTeam(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'logo' => 'nullable|string',
            'status' => 'boolean'
        ]);

        Team::create($request->all());
        return redirect()->route('admin.category-teams.index')->with('success', 'Equipo creado exitosamente.');
    }

    public function editTeam(Team $team)
    {
        $categories = Category::where('status', true)->get();
        return view('admin.category-teams.edit-team', compact('team', 'categories'));
    }

    public function updateTeam(Request $request, Team $team)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'logo' => 'nullable|string',
            'status' => 'boolean'
        ]);

        $team->update($request->all());
        return redirect()->route('admin.category-teams.index')->with('success', 'Equipo actualizado exitosamente.');
    }

    public function destroyTeam(Team $team)
    {
        $team->delete();
        return redirect()->route('admin.category-teams.index')->with('success', 'Equipo eliminado exitosamente.');
    }

    // CRUD Jugadores
    public function players(Request $request)
    {
        $query = User::whereHas('role', function($q) {
            $q->where('name', 'deportista');
        })->with(['team', 'category']);

        if ($request->filled('team_id')) {
            $query->where('team_id', $request->team_id);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('player_status')) {
            $query->where('player_status', $request->player_status);
        }

        $players = $query->paginate(10);
        $teams = Team::where('status', true)->get();
        $categories = Category::where('status', true)->get();

        return view('admin.category-teams.players', compact('players', 'teams', 'categories'));
    }

    public function createPlayer()
    {
        $teams = Team::where('status', true)->get();
        $categories = Category::where('status', true)->get();
        return view('admin.category-teams.create-player', compact('teams', 'categories'));
    }

    public function storePlayer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'team_id' => 'required|exists:teams,id',
            'category_id' => 'required|exists:categories,id',
            'position' => 'nullable|string|max:255',
            'jersey_number' => 'nullable|integer|min:1|max:99',
            'player_status' => 'required|in:activo,lesionado,suspendido'
        ]);

        $playerRole = DB::table('roles')->where('name', 'deportista')->first();
        
        if (!$playerRole) {
            return back()->withErrors(['msg' => 'El rol "deportista" no existe en la tabla roles.']);
        }
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => $playerRole->id,
            'team_id' => $request->team_id,
            'category_id' => $request->category_id,
            'position' => $request->position,
            'jersey_number' => $request->jersey_number,
            'player_status' => $request->player_status,
            'status' => true
        ]);

        return redirect()->route('admin.category-teams.players')->with('success', 'Jugador creado exitosamente.');
    }

    public function editPlayer(User $user)
    {
        $teams = Team::where('status', true)->get();
        $categories = Category::where('status', true)->get();
        return view('admin.category-teams.edit-player', compact('user', 'teams', 'categories'));
    }

    public function updatePlayer(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'team_id' => 'required|exists:teams,id',
            'category_id' => 'required|exists:categories,id',
            'position' => 'nullable|string|max:255',
            'jersey_number' => 'nullable|integer|min:1|max:99',
            'player_status' => 'required|in:activo,lesionado,suspendido'
        ]);

        $user->update($request->only([
            'name', 'email', 'team_id', 'category_id', 'position', 'jersey_number', 'player_status'
        ]));

        return redirect()->route('admin.category-teams.players')->with('success', 'Jugador actualizado exitosamente.');
    }

    public function destroyPlayer(User $user)
    {
        $user->delete();
        return redirect()->route('admin.category-teams.players')->with('success', 'Jugador eliminado exitosamente.');
    }

    // Calendario de Competencias
    public function competitions(Request $request)
    {
        $query = Competition::with('team');

        if ($request->filled('team_id')) {
            $query->where('team_id', $request->team_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $competitions = $query->orderBy('date', 'desc')->paginate(10);
        $teams = Team::where('status', true)->get();

        return view('admin.category-teams.competitions', compact('competitions', 'teams'));
    }

    public function createCompetition()
    {
        $teams = Team::where('status', true)->get();
        return view('admin.category-teams.create-competition', compact('teams'));
    }

    public function storeCompetition(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:torneo,liga,partido',
            'team_id' => 'required|exists:teams,id',
            'opponent' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255'
        ]);

        Competition::create($request->all());
        return redirect()->route('admin.category-teams.competitions')->with('success', 'Competencia creada exitosamente.');
    }

    public function editCompetition(Competition $competition)
    {
        $teams = Team::where('status', true)->get();
        return view('admin.category-teams.edit-competition', compact('competition', 'teams'));
    }

    public function updateCompetition(Request $request, Competition $competition)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:torneo,liga,partido',
            'team_id' => 'required|exists:teams,id',
            'opponent' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'matches_won' => 'nullable|integer|min:0',
            'matches_lost' => 'nullable|integer|min:0'
        ]);

        $competition->update($request->all());
        return redirect()->route('admin.category-teams.competitions')->with('success', 'Competencia actualizada exitosamente.');
    }

    public function destroyCompetition(Competition $competition)
    {
        $competition->delete();
        return redirect()->route('admin.category-teams.competitions')->with('success', 'Competencia eliminada exitosamente.');
    }

    // Reportes
    public function reports(Request $request)
    {
        $teams = Team::with('category')->where('status', true)->get();
        $categories = Category::where('status', true)->get();
        
        // Jugadores filtrados
        $playersQuery = User::whereHas('role', function($q) {
            $q->where('name', 'deportista');
        })->with(['team', 'category']);
        
        if ($request->filled('category_id')) {
            $playersQuery->where('category_id', $request->category_id);
        }
        if ($request->filled('team_id')) {
            $playersQuery->where('team_id', $request->team_id);
        }
        if ($request->filled('player_status')) {
            $playersQuery->where('player_status', $request->player_status);
        }
        
        $players = $playersQuery->get();
        
        // Estadísticas de equipos
        $teamStats = [];
        foreach ($teams as $team) {
            $competitions = Competition::where('team_id', $team->id)->get();
            $trainings = Training::where('team_id', $team->id)->count();
            
            $teamStats[$team->id] = [
                'matches_won' => $competitions->sum('matches_won'),
                'matches_lost' => $competitions->sum('matches_lost'),
                'trainings_count' => $trainings
            ];
        }
        
        return view('admin.category-teams.reports', compact(
            'teams', 'categories', 'players', 'teamStats'
        ));
    }
}