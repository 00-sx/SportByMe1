@extends('entrenador.layout')

@section('title', 'Detalle del Jugador')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>{{ $player->name }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Email:</strong> {{ $player->email }}
                    </div>
                    <div class="col-md-6">
                        <strong>Teléfono:</strong> {{ $player->phone ?? 'No especificado' }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Equipo:</strong> {{ $player->team->name ?? 'Sin equipo' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Posición:</strong> {{ $player->position ?? 'No definida' }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Número:</strong> 
                        @if($player->jersey_number)
                            <span class="badge bg-primary">#{{ $player->jersey_number }}</span>
                        @else
                            No asignado
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        <span class="badge bg-{{ $player->player_status === 'activo' ? 'success' : 'secondary' }}">
                            {{ ucfirst($player->player_status ?? 'inactivo') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Historial de asistencias -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Últimas Asistencias</h5>
            </div>
            <div class="card-body">
                @if($attendances->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Entrenamiento</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendances as $attendance)
                                <tr>
                                    <td>{{ $attendance->training->title ?? 'Entrenamiento' }}</td>
                                    <td>{{ $attendance->training->date->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $attendance->status === 'presente' ? 'success' : ($attendance->status === 'ausente' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($attendance->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No hay registros de asistencia.</p>
                @endif
            </div>
        </div>
        
        <!-- Historial de evaluaciones -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-star me-2"></i>Últimas Evaluaciones</h5>
            </div>
            <div class="card-body">
                @if($evaluations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Entrenamiento</th>
                                    <th>Fecha</th>
                                    <th>Puntuación</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($evaluations as $evaluation)
                                <tr>
                                    <td>{{ $evaluation->training->title ?? 'Entrenamiento' }}</td>
                                    <td>{{ $evaluation->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $evaluation->score >= 8 ? 'success' : ($evaluation->score >= 6 ? 'warning' : 'danger') }}">
                                            {{ $evaluation->score }}/10
                                        </span>
                                    </td>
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
                <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Estadísticas</h6>
            </div>
            <div class="card-body">
                <div class="mb-3 text-center">
                    <h4 class="text-primary">{{ $attendanceRate }}%</h4>
                    <p class="text-muted mb-0">Asistencia</p>
                </div>
                
                <div class="mb-3 text-center">
                    <h4 class="text-success">{{ number_format($averageScore, 1) }}/10</h4>
                    <p class="text-muted mb-0">Promedio Evaluaciones</p>
                </div>
                
                <div class="mb-3 text-center">
                    <h4 class="text-info">{{ $attendances->count() }}</h4>
                    <p class="text-muted mb-0">Total Asistencias</p>
                </div>
                
                <div class="text-center">
                    <h4 class="text-warning">{{ $evaluations->count() }}</h4>
                    <p class="text-muted mb-0">Total Evaluaciones</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('entrenador.players.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver a Jugadores
    </a>
</div>
@endsection