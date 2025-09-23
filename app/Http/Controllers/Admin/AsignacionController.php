<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Team;
use Illuminate\Http\Request;

class AsignacionController extends Controller
{
    public function index()
    {
        $entrenadores = User::whereHas('role', function($query) {
            $query->where('name', 'entrenador');
        })->with(['equiposAsignados.category'])->get();

        $equipos = Team::with(['category', 'entrenadores'])->get();
        
        return view('admin.asignaciones.index', compact('entrenadores', 'equipos'));
    }

    public function asignarEquipo(Request $request)
    {
        $request->validate([
            'entrenador_id' => 'required|exists:users,id',
            'equipo_id' => 'required|exists:teams,id',
        ]);

        $entrenador = User::findOrFail($request->entrenador_id);
        $equipo = Team::findOrFail($request->equipo_id);

        // Verificar que el usuario sea entrenador
        if ($entrenador->role->name !== 'entrenador') {
            return back()->with('error', 'El usuario seleccionado no es un entrenador.');
        }

        // Asignar equipo si no está ya asignado
        if (!$entrenador->equiposAsignados()->where('teams.id', $equipo->id)->exists()) {
            $entrenador->equiposAsignados()->attach($equipo->id, [
                'fecha_asignacion' => now()
            ]);
            return back()->with('success', 'Equipo asignado exitosamente al entrenador.');
        }

        return back()->with('error', 'El equipo ya está asignado a este entrenador.');
    }

    public function desasignarEquipo(Request $request)
    {
        $request->validate([
            'entrenador_id' => 'required|exists:users,id',
            'equipo_id' => 'required|exists:teams,id',
        ]);

        $entrenador = User::findOrFail($request->entrenador_id);
        $entrenador->equiposAsignados()->detach($request->equipo_id);

        return back()->with('success', 'Equipo desasignado exitosamente.');
    }

    public function equiposEntrenador($entrenadorId)
    {
        $entrenador = User::with(['equiposAsignados.category', 'equiposAsignados.users' => function($query) {
            $query->whereHas('role', function($q) {
                $q->where('name', 'deportista');
            });
        }])->findOrFail($entrenadorId);

        if ($entrenador->role->name !== 'entrenador') {
            abort(404, 'Usuario no es entrenador');
        }

        return response()->json([
            'entrenador' => $entrenador->name,
            'equipos' => $entrenador->equiposAsignados->map(function($equipo) {
                return [
                    'id' => $equipo->id,
                    'nombre' => $equipo->name,
                    'categoria' => $equipo->category->name ?? 'Sin categoría',
                    'fecha_asignacion' => $equipo->pivot->fecha_asignacion,
                    'jugadores' => $equipo->users->map(function($jugador) {
                        return [
                            'id' => $jugador->id,
                            'nombre' => $jugador->name,
                            'email' => $jugador->email,
                            'posicion' => $jugador->position,
                            'numero' => $jugador->jersey_number,
                            'estado' => $jugador->player_status
                        ];
                    })
                ];
            })
        ]);
    }
}