@extends('entrenador.layout')

@section('title', 'Detalle del Entrenamiento')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-dumbbell me-2"></i>{{ $training->title }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Fecha:</strong> {{ $training->date->format('d/m/Y H:i') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Duración:</strong> {{ $training->duration }} minutos
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Equipo:</strong> {{ $training->team->name ?? 'No asignado' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        @if($training->date->isFuture())
                            <span class="badge bg-primary">Programado</span>
                        @elseif($training->date->isToday())
                            <span class="badge bg-warning">Hoy</span>
                        @else
                            <span class="badge bg-success">Completado</span>
                        @endif
                    </div>
                </div>
                
                @if($training->description)
                <div class="mb-3">
                    <strong>Descripción:</strong>
                    <p class="mt-2">{{ $training->description }}</p>
                </div>
                @endif
                
                @if($training->objectives)
                <div class="mb-3">
                    <strong>Objetivos:</strong>
                    <p class="mt-2">{{ $training->objectives }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Asistencias -->
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Asistencias</h5>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#attendanceModal">
                    <i class="fas fa-plus me-1"></i>Registrar Asistencia
                </button>
            </div>
            <div class="card-body">
                @if($attendances->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Jugador</th>
                                    <th>Estado</th>
                                    <th>Notas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendances as $attendance)
                                <tr>
                                    <td>{{ $attendance->user->name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $attendance->status === 'presente' ? 'success' : ($attendance->status === 'ausente' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($attendance->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $attendance->notes ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No hay asistencias registradas.</p>
                @endif
            </div>
        </div>
        
        <!-- Evaluaciones -->
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-star me-2"></i>Evaluaciones</h5>
                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#evaluationModal">
                    <i class="fas fa-plus me-1"></i>Registrar Evaluación
                </button>
            </div>
            <div class="card-body">
                @if($evaluations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Jugador</th>
                                    <th>Puntuación</th>
                                    <th>Comentarios</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($evaluations as $evaluation)
                                <tr>
                                    <td>{{ $evaluation->user->name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $evaluation->score >= 8 ? 'success' : ($evaluation->score >= 6 ? 'warning' : 'danger') }}">
                                            {{ $evaluation->score }}/10
                                        </span>
                                    </td>
                                    <td>{{ $evaluation->comments ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No hay evaluaciones registradas.</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Creado:</strong><br>
                    {{ $training->created_at->format('d/m/Y H:i') }}
                </div>
                
                <div class="mb-3">
                    <strong>Asistencias:</strong><br>
                    {{ $attendances->count() }} registradas
                </div>
                
                <div class="mb-3">
                    <strong>Evaluaciones:</strong><br>
                    {{ $evaluations->count() }} registradas
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('entrenador.trainings.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver a Entrenamientos
    </a>
    <a href="{{ route('entrenador.trainings.edit', $training) }}" class="btn btn-warning">
        <i class="fas fa-edit me-1"></i>Editar
    </a>
</div>

<!-- Modal Asistencia -->
<div class="modal fade" id="attendanceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('entrenador.trainings.attendance.store', $training) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Asistencia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Jugador</label>
                        <select class="form-select" id="user_id" name="user_id" required>
                            <option value="">Seleccionar jugador</option>
                            @if($training->team)
                                @foreach($training->team->players as $player)
                                    <option value="{{ $player->id }}">{{ $player->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Estado</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="presente">Presente</option>
                            <option value="ausente">Ausente</option>
                            <option value="tardanza">Tardanza</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Evaluación -->
<div class="modal fade" id="evaluationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('entrenador.trainings.evaluation.store', $training) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Evaluación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="eval_user_id" class="form-label">Jugador</label>
                        <select class="form-select" id="eval_user_id" name="user_id" required>
                            <option value="">Seleccionar jugador</option>
                            @if($training->team)
                                @foreach($training->team->players as $player)
                                    <option value="{{ $player->id }}">{{ $player->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="score" class="form-label">Puntuación (0-10)</label>
                        <input type="number" class="form-control" id="score" name="score" min="0" max="10" step="0.1" required>
                    </div>
                    <div class="mb-3">
                        <label for="comments" class="form-label">Comentarios</label>
                        <textarea class="form-control" id="comments" name="comments" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection