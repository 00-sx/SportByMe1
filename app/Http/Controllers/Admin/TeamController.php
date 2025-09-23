<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with(['category', 'trainer'])->paginate(10);
        return view('admin.teams.index', compact('teams'));
    }

    public function create()
    {
        $categories = Category::where('status', true)->pluck('name', 'id');
        $trainers = User::whereHas('role', function($query) {
            $query->where('name', 'entrenador');
        })->pluck('name', 'id');
        return view('admin.teams.create', compact('categories', 'trainers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'trainer_id' => 'nullable|exists:users,id',
            'logo' => 'nullable|string',
            'status' => 'boolean'
        ]);

        Team::create($request->all());
        return redirect()->route('admin.teams.index')->with('success', 'Equipo creado exitosamente.');
    }

    public function edit(Team $team)
    {
        $categories = Category::where('status', true)->pluck('name', 'id');
        $trainers = User::whereHas('role', function($query) {
            $query->where('name', 'entrenador');
        })->pluck('name', 'id');
        return view('admin.teams.edit', compact('team', 'categories', 'trainers'));
    }

    public function update(Request $request, Team $team)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'trainer_id' => 'nullable|exists:users,id',
            'logo' => 'nullable|string',
            'status' => 'boolean'
        ]);

        $team->update($request->all());
        return redirect()->route('admin.teams.index')->with('success', 'Equipo actualizado exitosamente.');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('admin.teams.index')->with('success', 'Equipo eliminado exitosamente.');
    }
}