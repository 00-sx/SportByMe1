@extends('admin.layout')
@section('title', 'Calendario de Competencias')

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
        <a class="nav-link active" href="{{ route('admin.category-teams.competitions') }}">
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
    <h2>Calendario de Competencias</h2>
    <a href="{{ route('admin.category-teams.create-competition') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nueva Competencia
    </a>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <select class="form-select" name="team_id">
                    <option value="">Todos los equipos</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}" {{ request('team_id') == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="type">
                    <option value="">Todos los tipos</option>
                    <option value="torneo" {{ request('type') == 'torneo' ? 'selected' : '' }}>Torneo</option>
                    <option value="liga" {{ request('type') == 'liga' ? 'selected' : '' }}>Liga</option>
                    <option value="partido" {{ request('type') == 'partido' ? 'selected' : '' }}>Partido</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="fas fa-search"></i> Filtrar
                </button>
                <a href="{{ route('admin.category-teams.competitions') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Lista de competencias -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-calendar me-2"></i>Competencias</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Equipo</th>
                        <th>Rival</th>
                        <th>Fecha</th>
                        <th>Lugar</th>
                        <th>P. Ganados</th>
                        <th>P. Perdidos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($competitions as $competition)
                    <tr>
                        <td>{{ $competition->name }}</td>
                        <td>
                            @php
                                $typeClass = match($competition->type) {
                                    'torneo' => 'bg-primary',
                                    'liga' => 'bg-success',
                                    'partido' => 'bg-info',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $typeClass }}">{{ ucfirst($competition->type) }}</span>
                        </td>
                        <td>{{ $competition->team->name }}</td>
                        <td>{{ $competition->opponent }}</td>
                        <td>{{ $competition->date->format('d/m/Y') }}</td>
                        <td>{{ $competition->location }}</td>
                        <td><span class="badge bg-success">{{ $competition->matches_won }}</span></td>
                        <td><span class="badge bg-danger">{{ $competition->matches_lost }}</span></td>
                        <td>
                            <a href="{{ route('admin.category-teams.edit-competition', $competition) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.category-teams.destroy-competition', $competition) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar competencia?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">No hay competencias programadas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $competitions->appends(request()->query())->links() }}
    </div>
</div>
@endsection