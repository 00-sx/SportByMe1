@extends('entrenador.layout')

@section('title', 'Detalle del Equipo')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>{{ $team->name }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Categoría:</strong> {{ $team->category->name ?? 'Sin categoría' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        <span class="badge bg-{{ $team->status ? 'success' : 'secondary' }}">
                            {{ $team->status ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                </div>
                
                @if($team->description)
                <div class="mb-3">
                    <strong>Descripción:</strong>
                    <p class="mt-2">{{ $team->description }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Jugadores del equipo -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user-friends me-2"></i>Jugadores del Equipo</h5>
            </div>
            <div class="card-body">
                @if($players->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Posición</th>
                                    <th>Número</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($players as $player)
                                <tr>
                                    <td>
                                        <strong>{{ $player->name }}</strong>
                                        <br><small class="text-muted">{{ $player->email }}</small>
                                    </td>
                                    <td>{{ $player->position ?? 'No definida' }}</td>
                                    <td>
                                        @if($player->jersey_number)
                                            <span class="badge bg-primary">#{{ $player->jersey_number }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $player->player_status === 'activo' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($player->player_status ?? 'inactivo') }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('entrenador.players.show', $player) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No hay jugadores asignados a este equipo.</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información del Equipo</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Total Jugadores:</strong><br>
                    {{ $players->count() }}
                </div>
                
                <div class="mb-3">
                    <strong>Jugadores Activos:</strong><br>
                    {{ $players->where('player_status', 'activo')->count() }}
                </div>
                
                <div class="mb-3">
                    <strong>Creado:</strong><br>
                    {{ $team->created_at->format('d/m/Y') }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('entrenador.teams.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver a Equipos
    </a>
</div>
@endsection