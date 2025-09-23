@extends('admin.layout')
@section('title', 'Detalle del Torneo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $tournament->name }}</h2>
    <div>
        <a href="{{ route('admin.tournaments.teams', $tournament) }}" class="btn btn-info me-2">
            <i class="fas fa-users me-2"></i>Equipos
        </a>
        <a href="{{ route('admin.tournaments.matches', $tournament) }}" class="btn btn-success me-2">
            <i class="fas fa-futbol me-2"></i>Partidos
        </a>
        <a href="{{ route('admin.tournaments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>
</div>

<div class="row">
    <!-- Información del torneo -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-info-circle me-2"></i>Información</h5>
            </div>
            <div class="card-body">
                <p><strong>Tipo:</strong> <span class="badge bg-primary">{{ ucfirst($tournament->type) }}</span></p>
                <p><strong>Categoría:</strong> <span class="badge bg-info">{{ $tournament->category->name }}</span></p>
                <p><strong>Estado:</strong> 
                    @php
                        $statusClass = match($tournament->status) {
                            'activo' => 'bg-success',
                            'finalizado' => 'bg-secondary',
                            'suspendido' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ ucfirst($tournament->status) }}</span>
                </p>
                <p><strong>Fechas:</strong> {{ $tournament->start_date->format('d/m/Y') }} - {{ $tournament->end_date->format('d/m/Y') }}</p>
                <p><strong>Lugar:</strong> {{ $tournament->location }}</p>
                <p><strong>Equipos:</strong> {{ $tournament->teams->count() }}/{{ $tournament->max_teams }}</p>
                @if($tournament->description)
                    <p><strong>Descripción:</strong> {{ $tournament->description }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabla de posiciones -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-list-ol me-2"></i>Tabla de Posiciones</h5>
            </div>
            <div class="card-body">
                @if($standings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Pos</th>
                                    <th>Equipo</th>
                                    <th>PJ</th>
                                    <th>PG</th>
                                    <th>PE</th>
                                    <th>PP</th>
                                    <th>GF</th>
                                    <th>GC</th>
                                    <th>DG</th>
                                    <th>Pts</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($standings as $index => $standing)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $standing->name }}</td>
                                    <td>{{ $standing->matches_played }}</td>
                                    <td>{{ $standing->matches_won }}</td>
                                    <td>{{ $standing->matches_drawn }}</td>
                                    <td>{{ $standing->matches_lost }}</td>
                                    <td>{{ $standing->goals_for }}</td>
                                    <td>{{ $standing->goals_against }}</td>
                                    <td>{{ $standing->goals_for - $standing->goals_against }}</td>
                                    <td><strong>{{ $standing->points }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted">No hay equipos registrados en este torneo.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Últimos partidos -->
<div class="card mt-4">
    <div class="card-header">
        <h5><i class="fas fa-clock me-2"></i>Últimos Partidos</h5>
    </div>
    <div class="card-body">
        @if($tournament->matches->where('status', 'jugado')->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Local</th>
                            <th>Resultado</th>
                            <th>Visitante</th>
                            <th>Lugar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tournament->matches->where('status', 'jugado')->sortByDesc('match_date')->take(5) as $match)
                        <tr>
                            <td>{{ $match->match_date->format('d/m/Y H:i') }}</td>
                            <td>{{ $match->teamHome->name }}</td>
                            <td class="text-center">
                                <strong>{{ $match->goals_home }} - {{ $match->goals_away }}</strong>
                            </td>
                            <td>{{ $match->teamAway->name }}</td>
                            <td>{{ $match->location }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-muted">No hay partidos jugados aún.</p>
        @endif
    </div>
</div>
@endsection