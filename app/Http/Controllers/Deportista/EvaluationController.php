<?php

namespace App\Http\Controllers\Deportista;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;

class EvaluationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $evaluations = Evaluation::where('user_id', $user->id)
            ->with(['training'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('deportista.evaluations.index', compact('evaluations'));
    }

    public function show(Evaluation $evaluation)
    {
        $user = auth()->user();
        
        // Verificar que la evaluación pertenece al deportista
        if ($evaluation->user_id !== $user->id) {
            abort(403, 'No tienes acceso a esta evaluación.');
        }

        return view('deportista.evaluations.show', compact('evaluation'));
    }
}