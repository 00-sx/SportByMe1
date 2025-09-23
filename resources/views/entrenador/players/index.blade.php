@extends('entrenador.layout')

@section('title', 'Mis Jugadores')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-user-friends me-2"></i>Mis Jugadores</h5>
    </div>
    <div class="card-body">
        @if($players->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Equipo</th>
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
                            <td>{{ $player->team->name ?? 'Sin equipo' }}</td>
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
            
            <div class="d-flex justify-content-center">
                {{ $players->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-user-friends fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No tienes jugadores asignados</h5>
                <p class="text-muted">Los jugadores de tus equipos aparecerán aquí.</p>
            </div>
        @endif
    </div>
</div>
@endsection