@extends('admin.layout')
@section('title', 'Gestión de Jugadores')

@section('content')
<!-- Navegación del módulo -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.category-teams.index') }}">
            <i class="fas fa-home me-2"></i>Categorías y Equipos
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.category-teams.players') }}">
            <i class="fas fa-users me-2"></i>Jugadores
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.category-teams.competitions') }}">
            <i class="fas fa-calendar me-2"></i>Competencias
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.category-teams.reports') }}">
            <i class="fas fa-chart-bar me-2"></i>Reportes
        </a>
    </li>
</ul>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Jugadores</h2>
    <a href="{{ route('admin.category-teams.create-player') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nuevo Jugador
    </a>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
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
                <a href="{{ route('admin.category-teams.players') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Lista de jugadores -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-users me-2"></i>Jugadores</h5>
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
                        <th>Acciones</th>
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
                        <td>
                            <a href="{{ route('admin.category-teams.edit-player', $player) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.category-teams.destroy-player', $player) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar jugador?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay jugadores registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $players->appends(request()->query())->links() }}
    </div>
</div>
@endsection