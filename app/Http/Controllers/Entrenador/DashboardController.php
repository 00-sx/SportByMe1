<?php

namespace App\Http\Controllers\Entrenador;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Training;
use App\Models\Attendance;
use App\Models\Evaluation;
use App\Models\Team;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Equipos asignados
        $teamsCount = $user->equiposAsignados()->count();
        
        // Si es entrenador nuevo (sin equipos asignados), mostrar dashboard vacío
        if ($teamsCount === 0) {
            return view('entrenador.dashboard', [
                'trainingsCount' => 0,
                'upcomingTrainings' => 0,
                'teamsCount' => 0,
                'playersCount' => 0,
                'totalAttendances' => 0,
                'evaluationsCount' => 0,
                'upcomingTrainingsList' => collect(),
                'recentTrainings' => collect(),
                'myTeams' => collect()
            ]);
        }
        
        // Entrenamientos del entrenador
        $trainingsCount = Training::whereHas('team.entrenadores', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->count();
        $upcomingTrainings = Training::whereHas('team.entrenadores', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->where('date', '>=', now())
            ->count();
        
        // Deportistas de equipos asignados
        $playersCount = User::whereHas('team.entrenadores', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->where('role_id', function($query) {
            $query->select('id')->from('roles')->where('name', 'deportista');
        })->count();
        
        // Asistencias totales
        $totalAttendances = Attendance::whereHas('training.team.entrenadores', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->count();
        
        // Evaluaciones realizadas
        $evaluationsCount = Evaluation::whereHas('training.team.entrenadores', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->count();
        
        // Próximos entrenamientos
        $upcomingTrainingsList = Training::whereHas('team.entrenadores', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->where('date', '>=', now())
            ->with(['team'])
            ->orderBy('date')
            ->take(5)
            ->get();
        
        // Entrenamientos recientes
        $recentTrainings = Training::whereHas('team.entrenadores', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->with(['team'])
            ->latest()
            ->take(5)
            ->get();
        
        // Equipos asignados
        $myTeams = $user->equiposAsignados()
            ->with(['category'])
            ->get();

        return view('entrenador.dashboard', compact(
            'trainingsCount', 'upcomingTrainings', 'teamsCount', 'playersCount',
            'totalAttendances', 'evaluationsCount', 'upcomingTrainingsList',
            'recentTrainings', 'myTeams'
        ));
    }
}