@extends('entrenador.layout')

@section('title', 'Dashboard Entrenador')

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
                        <h6 class="card-title">Equipos</h6>
                        <h3 class="mb-0">{{ $teamsCount }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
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
                        <h6 class="card-title">Jugadores</h6>
                        <h3 class="mb-0">{{ $playersCount }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-friends fa-2x"></i>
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
                        <h6 class="card-title">Próximos</h6>
                        <h3 class="mb-0">{{ $upcomingTrainings }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-alt fa-2x"></i>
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
                                <small class="text-muted">{{ $training->team->name ?? 'Sin equipo' }} - {{ $training->date->format('d/m/Y H:i') }}</small>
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

    <!-- Mis equipos -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Mis Equipos</h5>
            </div>
            <div class="card-body">
                @if($myTeams->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($myTeams as $team)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $team->name }}</h6>
                                <small class="text-muted">{{ $team->category->name ?? 'Sin categoría' }}</small>
                            </div>
                            <span class="badge bg-{{ $team->status ? 'success' : 'secondary' }} rounded-pill">
                                {{ $team->status ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No tienes equipos asignados.</p>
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
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Resumen de Actividad</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <h4 class="text-primary">{{ $trainingsCount }}</h4>
                        <p class="text-muted mb-0">Total Entrenamientos</p>
                    </div>
                    <div class="col-md-3 text-center">
                        <h4 class="text-success">{{ $totalAttendances }}</h4>
                        <p class="text-muted mb-0">Asistencias Registradas</p>
                    </div>
                    <div class="col-md-3 text-center">
                        <h4 class="text-info">{{ $evaluationsCount }}</h4>
                        <p class="text-muted mb-0">Evaluaciones Realizadas</p>
                    </div>
                    <div class="col-md-3 text-center">
                        <h4 class="text-warning">{{ $playersCount }}</h4>
                        <p class="text-muted mb-0">Jugadores a Cargo</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection