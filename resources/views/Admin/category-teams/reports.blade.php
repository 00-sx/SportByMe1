@extends('admin.layout')
@section('title', 'Reportes')

@section('content')
<!-- Navegación del módulo -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.category-teams.index') }}">
            <i class="fas fa-home me-2"></i>Categorías y Equipos
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.category-teams.players') }}">
            <i class="fas fa-users me-2"></i>Jugadores
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.category-teams.competitions') }}">
            <i class="fas fa-calendar me-2"></i>Competencias
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.category-teams.reports') }}">
            <i class="fas fa-chart-bar me-2"></i>Reportes
        </a>
    </li>
</ul>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Reportes y Estadísticas</h2>
</div>

<!-- Filtros multicriterio -->
<div class="card mb-4">
    <div class="card-header">
        <h5><i class="fas fa-filter me-2"></i>Filtros</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select class="form-select" name="category_id">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="team_id">
                    <option value="">Todos los equipos</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}" {{ request('team_id') == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="player_status">
                    <option value="">Todos los estados</option>
                    <option value="activo" {{ request('player_status') == 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="lesionado" {{ request('player_status') == 'lesionado' ? 'selected' : '' }}>Lesionado</option>
                    <option value="suspendido" {{ request('player_status') == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="fas fa-search"></i> Filtrar
                </button>
                <a href="{{ route('admin.category-teams.reports') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <!-- Estadísticas de Equipos -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-line me-2"></i>Estadísticas de Equipos</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Equipo</th>
                                <th>Categoría</th>
                                <th>Partidos Ganados</th>
                                <th>Partidos Perdidos</th>
                                <th>Entrenamientos</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teams as $team)
                            <tr>
                                <td>{{ $team->name }}</td>
                                <td><span class="badge bg-info">{{ $team->category->name }}</span></td>
                                <td class="text-success">{{ $teamStats[$team->id]['matches_won'] ?? 0 }}</td>
                                <td class="text-danger">{{ $teamStats[$team->id]['matches_lost'] ?? 0 }}</td>
                                <td>{{ $teamStats[$team->id]['trainings_count'] ?? 0 }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumen -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-tags me-2"></i>Resumen</h5>
            </div>
            <div class="card-body">
                @foreach($categories as $category)
                <div class="mb-3">
                    <h6>{{ $category->name }}</h6>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <small class="text-muted">Equipos</small>
                                <div class="fw-bold">{{ $category->teams->count() }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <small class="text-muted">Jugadores</small>
                                <div class="fw-bold">{{ $players->where('category_id', $category->id)->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Listado de Jugadores -->
<div class="card mt-4">
    <div class="card-header">
        <h5><i class="fas fa-users me-2"></i>Listado de Jugadores</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Equipo</th>
                        <th>Categoría</th>
                        <th>Posición</th>
                        <th>Número</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($players as $player)
                    <tr>
                        <td>{{ $player->name }}</td>
                        <td>
                            @if($player->team)
                                <span class="badge bg-secondary">{{ $player->team->name }}</span>
                            @else
                                <span class="text-muted">Sin equipo</span>
                            @endif
                        </td>
                        <td>
                            @if($player->category)
                                <span class="badge bg-info">{{ $player->category->name }}</span>
                            @else
                                <span class="text-muted">Sin categoría</span>
                            @endif
                        </td>
                        <td>{{ $player->position ?? 'N/A' }}</td>
                        <td>{{ $player->jersey_number ?? 'N/A' }}</td>
                        <td>
                            @php
                                $statusClass = match($player->player_status) {
                                    'activo' => 'bg-success',
                                    'lesionado' => 'bg-warning',
                                    'suspendido' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">
                                {{ ucfirst($player->player_status ?? 'activo') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No hay jugadores para mostrar</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection