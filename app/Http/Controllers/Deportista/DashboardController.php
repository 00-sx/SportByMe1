<?php

namespace App\Http\Controllers\Deportista;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Training;
use App\Models\Attendance;
use App\Models\Evaluation;
use App\Models\Payment;
use App\Models\Tournament;
use App\Models\MatchGame;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Si es usuario nuevo (sin equipo asignado), mostrar dashboard vacío
        if (!$user->team_id) {
            return view('deportista.dashboard', [
                'trainingsCount' => 0,
                'upcomingTrainings' => 0,
                'attendanceRate' => 0,
                'totalAttendances' => 0,
                'evaluationsCount' => 0,
                'averageScore' => 0,
                'pendingPayments' => 0,
                'totalPaid' => 0,
                'upcomingTrainingsList' => collect(),
                'recentEvaluations' => collect(),
                'recentAttendances' => collect()
            ]);
        }
        
        // Estadísticas del deportista
        $trainingsCount = Training::where('team_id', $user->team_id)->count();
        $upcomingTrainings = Training::where('team_id', $user->team_id)
            ->where('date', '>=', now())
            ->count();
        
        // Asistencias del deportista
        $attendanceRate = $this->getAttendanceRate($user->id);
        $totalAttendances = Attendance::where('user_id', $user->id)->count();
        
        // Evaluaciones del deportista
        $evaluationsCount = Evaluation::where('user_id', $user->id)->count();
        $averageScore = Evaluation::where('user_id', $user->id)->avg('score') ?? 0;
        
        // Pagos del deportista
        $pendingPayments = Payment::where('user_id', $user->id)
            ->where('status', 'pendiente')
            ->count();
        $totalPaid = Payment::where('user_id', $user->id)
            ->where('status', 'pagado')
            ->sum('amount');
        
        // Próximos entrenamientos
        $upcomingTrainingsList = Training::where('team_id', $user->team_id)
            ->where('date', '>=', now())
            ->orderBy('date')
            ->take(5)
            ->get();
        
        // Últimas evaluaciones
        $recentEvaluations = Evaluation::where('user_id', $user->id)
            ->with('training')
            ->latest()
            ->take(5)
            ->get();
        
        // Historial de asistencias recientes
        $recentAttendances = Attendance::where('user_id', $user->id)
            ->with('training')
            ->latest()
            ->take(5)
            ->get();

        return view('deportista.dashboard', compact(
            'trainingsCount', 'upcomingTrainings', 'attendanceRate', 'totalAttendances',
            'evaluationsCount', 'averageScore', 'pendingPayments', 'totalPaid',
            'upcomingTrainingsList', 'recentEvaluations', 'recentAttendances'
        ));
    }

    private function getAttendanceRate($userId)
    {
        $totalAttendances = Attendance::where('user_id', $userId)->count();
        if ($totalAttendances == 0) return 0;
        
        $presentAttendances = Attendance::where('user_id', $userId)
            ->where('status', 'presente')
            ->count();
        return round(($presentAttendances / $totalAttendances) * 100, 1);
    }
}