<?php

namespace App\Http\Controllers\Entrenador;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Team;
use App\Models\Attendance;
use App\Models\Evaluation;

class PlayerController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $players = User::whereHas('team.entrenadores', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->where('role_id', function($query) {
            $query->select('id')->from('roles')->where('name', 'deportista');
        })->with(['team', 'category'])->paginate(10);

        return view('entrenador.players.index', compact('players'));
    }

    public function show(User $player)
    {
        $user = auth()->user();
        if (!$player->team || !$player->team->entrenadores()->where('users.id', $user->id)->exists()) {
            abort(403, 'No tienes acceso a este deportista.');
        }

        $attendances = Attendance::where('user_id', $player->id)
            ->whereHas('training', function($query) {
                $query->where('trainer_id', auth()->id());
            })
            ->with('training')
            ->latest()
            ->take(10)
            ->get();

        $evaluations = Evaluation::where('user_id', $player->id)
            ->whereHas('training', function($query) {
                $query->where('trainer_id', auth()->id());
            })
            ->with('training')
            ->latest()
            ->take(10)
            ->get();

        $attendanceRate = $this->getAttendanceRate($player->id);
        $averageScore = $evaluations->avg('score') ?? 0;

        return view('entrenador.players.show', compact(
            'player', 'attendances', 'evaluations', 'attendanceRate', 'averageScore'
        ));
    }

    private function getAttendanceRate($playerId)
    {
        $totalAttendances = Attendance::where('user_id', $playerId)
            ->whereHas('training', function($query) {
                $query->where('trainer_id', auth()->id());
            })->count();

        if ($totalAttendances == 0) return 0;

        $presentAttendances = Attendance::where('user_id', $playerId)
            ->where('status', 'presente')
            ->whereHas('training', function($query) {
                $query->where('trainer_id', auth()->id());
            })->count();

        return round(($presentAttendances / $totalAttendances) * 100, 1);
    }
}