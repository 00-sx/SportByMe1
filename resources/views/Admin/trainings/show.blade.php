@extends('admin.layout')
@section('title', 'Detalle del Entrenamiento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $training->title }}</h2>
    <div>
        <a href="{{ route('admin.trainings.edit', $training) }}" class="btn btn-primary me-2">
            <i class="fas fa-edit me-1"></i>Editar
        </a>
        <a href="{{ route('admin.trainings.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6><i class="fas fa-info-circle me-2"></i>Información del Entrenamiento</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Fecha:</strong> {{ $training->date->format('d/m/Y') }}</p>
                        <p><strong>Hora:</strong> {{ $training->time->format('H:i') }}</p>
                        <p><strong>Duración:</strong> {{ $training->duration }} minutos</p>
                        <p><strong>Lugar:</strong> {{ $training->location ?? 'No especificado' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Categoría:</strong> {{ $training->category->name ?? 'Sin categoría' }}</p>
                        <p><strong>Equipo:</strong> {{ $training->team->name ?? 'Sin equipo' }}</p>
                        <p><strong>Entrenador:</strong> {{ $training->trainer->name ?? 'Sin asignar' }}</p>
                        <p><strong>Estado:</strong> 
                            <span class="badge {{ $training->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $training->status ? 'Activo' : 'Inactivo' }}
                            </span>
                        </p>
                    </div>
                </div>
                
                @if($training->description)
                <hr>
                <p><strong>Descripción:</strong></p>
                <p>{{ $training->description }}</p>
                @endif
                
                @if($training->objectives)
                <hr>
                <p><strong>Objetivos:</strong></p>
                <p>{{ $training->objectives }}</p>
                @endif
                
                @if($training->exercises)
                <hr>
                <p><strong>Ejercicios y Rutinas:</strong></p>
                <p>{{ $training->exercises }}</p>
                @endif
                
                @if($training->materials)
                <hr>
                <p><strong>Materiales Necesarios:</strong></p>
                <p>{{ $training->materials }}</p>
                @endif
            </div>
        </div>

        <!-- Asistencia -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <h6><i class="fas fa-users me-2"></i>Control de Asistencia</h6>
                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#attendanceModal">
                    <i class="fas fa-check me-1"></i>Registrar Asistencia
                </button>
            </div>
            <div class="card-body">
                @if($training->attendances->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Jugador</th>
                                <th>Estado</th>
                                <th>Justificación</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($training->attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->user->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $attendance->status == 'presente' ? 'success' : ($attendance->status == 'justificado' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($attendance->status) }}
                                    </span>
                                </td>
                                <td>{{ $attendance->justification ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted">No se ha registrado asistencia</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Evaluaciones -->
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h6><i class="fas fa-star me-2"></i>Evaluaciones</h6>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#evaluationModal">
                    <i class="fas fa-plus me-1"></i>Nueva
                </button>
            </div>
            <div class="card-body">
                @if($training->evaluations->count() > 0)
                @foreach($training->evaluations as $evaluation)
                <div class="mb-3 p-2 border rounded">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $evaluation->user->name }}</strong>
                        <span class="badge bg-{{ $evaluation->type == 'fisica' ? 'info' : 'warning' }}">
                            {{ ucfirst($evaluation->type) }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span>Puntuación: {{ $evaluation->score }}/10</span>
                    </div>
                    @if($evaluation->notes)
                    <small class="text-muted">{{ $evaluation->notes }}</small>
                    @endif
                </div>
                @endforeach
                @else
                <p class="text-muted">No hay evaluaciones registradas</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Asistencia -->
<div class="modal fade" id="attendanceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Asistencia</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.trainings.attendance.store', $training) }}" method="POST">
                @csrf
                <div class="modal-body">
                    @if($teamPlayers->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Jugador</th>
                                    <th>Estado</th>
                                    <th>Justificación</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($teamPlayers as $player)
                                @php
                                    $attendance = $training->attendances->where('user_id', $player->id)->first();
                                @endphp
                                <tr>
                                    <td>{{ $player->name }}</td>
                                    <td>
                                        <input type="hidden" name="attendances[{{ $loop->index }}][user_id]" value="{{ $player->id }}">
                                        <select name="attendances[{{ $loop->index }}][status]" class="form-select form-select-sm">
                                            <option value="ausente" {{ $attendance && $attendance->status == 'ausente' ? 'selected' : '' }}>Ausente</option>
                                            <option value="presente" {{ $attendance && $attendance->status == 'presente' ? 'selected' : '' }}>Presente</option>
                                            <option value="justificado" {{ $attendance && $attendance->status == 'justificado' ? 'selected' : '' }}>Justificado</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="attendances[{{ $loop->index }}][justification]" 
                                               class="form-control form-control-sm" 
                                               value="{{ $attendance ? $attendance->justification : '' }}"
                                               placeholder="Justificación (opcional)">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted">No hay jugadores asignados al equipo</p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Guardar Asistencia</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Evaluación -->
<div class="modal fade" id="evaluationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nueva Evaluación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.trainings.evaluation.store', $training) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Jugador</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">Seleccionar jugador</option>
                            @foreach($teamPlayers as $player)
                                <option value="{{ $player->id }}">{{ $player->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo de Evaluación</label>
                        <select name="type" class="form-select" required>
                            <option value="fisica">Física</option>
                            <option value="tecnica">Técnica</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Puntuación (1-10)</label>
                        <input type="number" name="score" class="form-control" min="1" max="10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notas</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection