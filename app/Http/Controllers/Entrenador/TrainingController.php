<?php

namespace App\Http\Controllers\Entrenador;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\Team;
use App\Models\Attendance;
use App\Models\Evaluation;
use App\Models\User;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $trainings = Training::whereHas('team.entrenadores', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->with(['team'])
            ->orderBy('date', 'desc')
            ->paginate(10);

        return view('entrenador.trainings.index', compact('trainings'));
    }

    public function create()
    {
        $user = auth()->user();
        $teams = $user->equiposAsignados;
        return view('entrenador.trainings.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'team_id' => 'required|exists:teams,id',
            'date' => 'required|date',
            'duration' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'objectives' => 'nullable|string',
        ]);

        Training::create([
            'title' => $request->title,
            'team_id' => $request->team_id,
            'trainer_id' => auth()->id(),
            'date' => $request->date,
            'duration' => $request->duration,
            'description' => $request->description,
            'objectives' => $request->objectives,
        ]);

        return redirect()->route('entrenador.trainings.index')
            ->with('success', 'Entrenamiento creado exitosamente.');
    }

    public function show(Training $training)
    {
        $this->authorize('view', $training);
        
        $attendances = Attendance::where('training_id', $training->id)
            ->with('user')
            ->get();
        
        $evaluations = Evaluation::where('training_id', $training->id)
            ->with('user')
            ->get();

        return view('entrenador.trainings.show', compact('training', 'attendances', 'evaluations'));
    }

    public function edit(Training $training)
    {
        $this->authorize('update', $training);
        $user = auth()->user();
        $teams = $user->equiposAsignados;
        return view('entrenador.trainings.edit', compact('training', 'teams'));
    }

    public function update(Request $request, Training $training)
    {
        $this->authorize('update', $training);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'team_id' => 'required|exists:teams,id',
            'date' => 'required|date',
            'duration' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'objectives' => 'nullable|string',
        ]);

        $training->update($request->only([
            'title', 'team_id', 'date', 'duration', 'description', 'objectives'
        ]));

        return redirect()->route('entrenador.trainings.index')
            ->with('success', 'Entrenamiento actualizado exitosamente.');
    }

    public function destroy(Training $training)
    {
        $this->authorize('delete', $training);
        $training->delete();

        return redirect()->route('entrenador.trainings.index')
            ->with('success', 'Entrenamiento eliminado exitosamente.');
    }

    public function storeAttendance(Request $request, Training $training)
    {
        $this->authorize('update', $training);
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:presente,ausente,tardanza',
            'notes' => 'nullable|string',
        ]);

        Attendance::updateOrCreate(
            ['training_id' => $training->id, 'user_id' => $request->user_id],
            ['status' => $request->status, 'notes' => $request->notes]
        );

        return back()->with('success', 'Asistencia registrada exitosamente.');
    }

    public function storeEvaluation(Request $request, Training $training)
    {
        $this->authorize('update', $training);
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'score' => 'required|numeric|min:0|max:10',
            'comments' => 'nullable|string',
        ]);

        Evaluation::updateOrCreate(
            ['training_id' => $training->id, 'user_id' => $request->user_id],
            ['score' => $request->score, 'comments' => $request->comments]
        );

        return back()->with('success', 'Evaluación registrada exitosamente.');
    }
}