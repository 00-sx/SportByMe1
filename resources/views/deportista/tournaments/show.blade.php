@extends('deportista.layout')

@section('title', 'Detalle del Torneo')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>{{ $tournament->name }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Fecha de Inicio:</strong> {{ $tournament->start_date->format('d/m/Y') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Fecha de Fin:</strong> {{ $tournament->end_date->format('d/m/Y') }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        <span class="badge bg-{{ $tournament->status === 'activo' ? 'success' : ($tournament->status === 'programado' ? 'primary' : 'secondary') }}">
                            {{ ucfirst($tournament->status) }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <strong>Equipos Participantes:</strong> {{ $tournament->teams->count() }}
                    </div>
                </div>
                
                @if($tournament->description)
                <div class="mb-3">
                    <strong>Descripción:</strong>
                    <p class="mt-2">{{ $tournament->description }}</p>
                </div>
                @endif
                
                @if($tournament->rules)
                <div class="mb-3">
                    <strong>Reglas:</strong>
                    <p class="mt-2">{{ $tournament->rules }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Partidos del equipo -->
        @if($matches->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-futbol me-2"></i>Partidos de Mi Equipo</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Equipo Local</th>
                                <th>Resultado</th>
                                <th>Equipo Visitante</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matches as $match)
                            <tr>
                                <td>
                                    {{ $match->match_date->format('d/m/Y') }}<br>
                                    <small class="text-muted">{{ $match->match_date->format('H:i') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $match->homeTeam->name }}</strong>
                                </td>
                                <td class="text-center">
                                    @if($match->home_score !== null && $match->away_score !== null)
                                        <span class="badge bg-primary">
                                            {{ $match->home_score }} - {{ $match->away_score }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $match->awayTeam->name }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $match->status === 'finalizado' ? 'success' : ($match->status === 'en_curso' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst(str_replace('_', ' ', $match->status)) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-users me-2"></i>Equipos Participantes</h6>
            </div>
            <div class="card-body">
                @if($tournament->teams->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($tournament->teams as $team)
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            {{ $team->name }}
                            @if($team->id === auth()->user()->team_id)
                                <span class="badge bg-primary">Mi Equipo</span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No hay equipos registrados</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('deportista.tournaments.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver a Torneos
    </a>
</div>
@endsection