@extends('admin.layout')
@section('title', 'Equipos del Entrenador')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Equipos de {{ $entrenador->name }}</h2>
        <p class="text-muted">Gestión de equipos asignados al entrenador</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver a Usuarios
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Asignar Nuevo Equipo</h5>
            </div>
            <div class="card-body">
                @if($equiposDisponibles->count() > 0)
                    <form method="POST" action="{{ route('admin.users.entrenadores.asignar-equipo', $entrenador->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="equipo_id" class="form-label">Seleccionar Equipo</label>
                            <select class="form-select @error('equipo_id') is-invalid @enderror" 
                                    id="equipo_id" name="equipo_id" required>
                                <option value="">Seleccionar equipo</option>
                                @foreach($equiposDisponibles as $equipo)
                                    <option value="{{ $equipo->id }}">
                                        {{ $equipo->name }} ({{ $equipo->category->name ?? 'Sin categoría' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('equipo_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Asignar Equipo
                        </button>
                    </form>
                @else
                    <p class="text-muted">No hay equipos disponibles para asignar.</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Equipos Asignados</h5>
            </div>
            <div class="card-body">
                @if($entrenador->equiposAsignados->count() > 0)
                    @foreach($entrenador->equiposAsignados as $equipo)
                        <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                            <div>
                                <h6 class="mb-1">{{ $equipo->name }}</h6>
                                <small class="text-muted">{{ $equipo->category->name ?? 'Sin categoría' }}</small>
                                <br><small class="text-muted">Asignado: {{ $equipo->pivot->fecha_asignacion->format('d/m/Y') }}</small>
                            </div>
                            <form method="POST" action="{{ route('admin.users.entrenadores.quitar-equipo', [$entrenador->id, $equipo->id]) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                        onclick="return confirm('¿Desasignar equipo {{ $equipo->name }}?')"
                                        title="Desasignar equipo">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">No hay equipos asignados</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if($entrenador->equiposAsignados->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Jugadores por Equipo</h5>
            </div>
            <div class="card-body">
                @foreach($entrenador->equiposAsignados as $equipo)
                    <div class="mb-4">
                        <h6 class="text-primary">{{ $equipo->name }}</h6>
                        @if($equipo->users->where('role.name', 'deportista')->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Posición</th>
                                            <th>Número</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($equipo->users->where('role.name', 'deportista') as $jugador)
                                        <tr>
                                            <td>{{ $jugador->name }}</td>
                                            <td>{{ $jugador->position ?? 'N/A' }}</td>
                                            <td>{{ $jugador->jersey_number ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $jugador->player_status == 'activo' ? 'success' : ($jugador->player_status == 'lesionado' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($jugador->player_status ?? 'N/A') }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">No hay jugadores asignados a este equipo.</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif
@endsection