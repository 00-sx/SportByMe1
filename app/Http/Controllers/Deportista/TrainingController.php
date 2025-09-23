<?php

namespace App\Http\Controllers\Deportista;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\Attendance;
use App\Models\Evaluation;

class TrainingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $trainings = Training::where('team_id', $user->team_id)
            ->with(['team', 'trainer'])
            ->orderBy('date', 'desc')
            ->paginate(10);

        return view('deportista.trainings.index', compact('trainings'));
    }

    public function show(Training $training)
    {
        $user = auth()->user();
        
        // Verificar que el entrenamiento pertenece al equipo del deportista
        if ($training->team_id !== $user->team_id) {
            abort(403, 'No tienes acceso a este entrenamiento.');
        }

        $attendance = Attendance::where('training_id', $training->id)
            ->where('user_id', $user->id)
            ->first();

        $evaluation = Evaluation::where('training_id', $training->id)
            ->where('user_id', $user->id)
            ->first();

        return view('deportista.trainings.show', compact('training', 'attendance', 'evaluation'));
    }
}