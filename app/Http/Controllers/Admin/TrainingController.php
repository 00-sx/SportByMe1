<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Evaluation;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $query = Training::with(['category', 'team']);

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('team_id')) {
            $query->where('team_id', $request->team_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $trainings = $query->orderBy('date', 'desc')->paginate(10);
        $categories = \App\Models\Category::where('status', true)->get();
        $teams = \App\Models\Team::where('status', true)->get();
        return view('admin.trainings.index', compact('trainings', 'categories', 'teams'));
    }

    public function create()
    {
        $categories = \App\Models\Category::where('status', true)->get();
        $teams = \App\Models\Team::where('status', true)->get();
        $trainers = User::whereHas('role', function($q) {
            $q->where('name', 'entrenador');
        })->get();
        return view('admin.trainings.create', compact('categories', 'teams', 'trainers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'time' => 'required',
            'duration' => 'required|integer|min:1',
            'location' => 'nullable|string|max:255',
            'objectives' => 'nullable|string',
            'exercises' => 'nullable|string',
            'materials' => 'nullable|string',
            'trainer_id' => 'nullable|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'team_id' => 'nullable|exists:teams,id',
            'status' => 'boolean'
        ]);

        Training::create($request->all());
        return redirect()->route('admin.trainings.index')->with('success', 'Entrenamiento creado exitosamente.');
    }

    public function edit(Training $training)
    {
        $categories = \App\Models\Category::where('status', true)->get();
        $teams = \App\Models\Team::where('status', true)->get();
        $trainers = User::whereHas('role', function($q) {
            $q->where('name', 'entrenador');
        })->get();
        return view('admin.trainings.edit', compact('training', 'categories', 'teams', 'trainers'));
    }

    public function update(Request $request, Training $training)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'time' => 'required',
            'duration' => 'required|integer|min:1',
            'location' => 'nullable|string|max:255',
            'objectives' => 'nullable|string',
            'exercises' => 'nullable|string',
            'materials' => 'nullable|string',
            'trainer_id' => 'nullable|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'team_id' => 'nullable|exists:teams,id',
            'status' => 'boolean'
        ]);

        $training->update($request->all());
        return redirect()->route('admin.trainings.index')->with('success', 'Entrenamiento actualizado exitosamente.');
    }

    public function destroy(Training $training)
    {
        $training->delete();
        return redirect()->route('admin.trainings.index')->with('success', 'Entrenamiento eliminado exitosamente.');
    }

    public function show(Training $training)
    {
        $training->load(['category', 'team', 'trainer', 'attendances.user', 'evaluations.user']);
        $teamPlayers = $training->team ? $training->team->users()->whereHas('role', function($q) {
            $q->where('name', 'deportista');
        })->get() : collect();
        
        return view('admin.trainings.show', compact('training', 'teamPlayers'));
    }

    public function storeAttendance(Request $request, Training $training)
    {
        $request->validate([
            'attendances' => 'required|array',
            'attendances.*.user_id' => 'required|exists:users,id',
            'attendances.*.status' => 'required|in:presente,ausente,justificado',
            'attendances.*.justification' => 'nullable|string',
        ]);

        foreach ($request->attendances as $attendanceData) {
            Attendance::updateOrCreate(
                ['training_id' => $training->id, 'user_id' => $attendanceData['user_id']],
                ['status' => $attendanceData['status'], 'justification' => $attendanceData['justification'] ?? null]
            );
        }

        return redirect()->route('admin.trainings.show', $training)->with('success', 'Asistencia registrada exitosamente.');
    }

    public function storeEvaluation(Request $request, Training $training)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:fisica,tecnica',
            'score' => 'required|integer|min:1|max:10',
            'notes' => 'nullable|string',
        ]);

        Evaluation::create([
            'training_id' => $training->id,
            'user_id' => $request->user_id,
            'type' => $request->type,
            'score' => $request->score,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.trainings.show', $training)->with('success', 'Evaluación registrada exitosamente.');
    }
}