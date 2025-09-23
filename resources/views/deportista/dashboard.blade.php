@extends('deportista.layout')

@section('title', 'Dashboard Deportista')

@section('content')
<div class="row">
    <!-- Estadísticas principales -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Entrenamientos</h6>
                        <h3 class="mb-0">{{ $trainingsCount }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-dumbbell fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Asistencia</h6>
                        <h3 class="mb-0">{{ $attendanceRate }}%</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Evaluaciones</h6>
                        <h3 class="mb-0">{{ $evaluationsCount }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Pagos Pendientes</h6>
                        <h3 class="mb-0">{{ $pendingPayments }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-credit-card fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Próximos entrenamientos -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Próximos Entrenamientos</h5>
            </div>
            <div class="card-body">
                @if($upcomingTrainingsList->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($upcomingTrainingsList as $training)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $training->title }}</h6>
                                <small class="text-muted">{{ $training->date->format('d/m/Y H:i') }}</small>
                            </div>
                            <span class="badge bg-primary rounded-pill">{{ $training->duration }} min</span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No hay entrenamientos programados.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Últimas evaluaciones -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-star me-2"></i>Últimas Evaluaciones</h5>
            </div>
            <div class="card-body">
                @if($recentEvaluations->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentEvaluations as $evaluation)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $evaluation->training->title ?? 'Entrenamiento' }}</h6>
                                <small class="text-muted">{{ $evaluation->created_at->format('d/m/Y') }}</small>
                            </div>
                            <span class="badge bg-{{ $evaluation->score >= 8 ? 'success' : ($evaluation->score >= 6 ? 'warning' : 'danger') }} rounded-pill">
                                {{ $evaluation->score }}/10
                            </span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No hay evaluaciones registradas.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Estadísticas adicionales -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Resumen de Rendimiento</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <h4 class="text-primary">{{ $totalAttendances }}</h4>
                        <p class="text-muted mb-0">Total Asistencias</p>
                    </div>
                    <div class="col-md-3 text-center">
                        <h4 class="text-success">{{ number_format($averageScore, 1) }}/10</h4>
                        <p class="text-muted mb-0">Promedio Evaluaciones</p>
                    </div>
                    <div class="col-md-3 text-center">
                        <h4 class="text-info">${{ number_format($totalPaid, 0) }}</h4>
                        <p class="text-muted mb-0">Total Pagado</p>
                    </div>
                    <div class="col-md-3 text-center">
                        <h4 class="text-warning">{{ $upcomingTrainings }}</h4>
                        <p class="text-muted mb-0">Entrenamientos Próximos</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection