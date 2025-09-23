@extends('deportista.layout')

@section('title', 'Mis Torneos')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Torneos en los que Participo</h5>
    </div>
    <div class="card-body">
        @if($tournaments->count() > 0)
            <div class="row">
                @foreach($tournaments as $tournament)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $tournament->name }}</h5>
                            <p class="card-text">{{ $tournament->description ?? 'Sin descripción' }}</p>
                            
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $tournament->start_date->format('d/m/Y') }} - 
                                    {{ $tournament->end_date->format('d/m/Y') }}
                                </small>
                            </div>
                            
                            <div class="mb-3">
                                <span class="badge bg-{{ $tournament->status === 'activo' ? 'success' : ($tournament->status === 'programado' ? 'primary' : 'secondary') }}">
                                    {{ ucfirst($tournament->status) }}
                                </span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    {{ $tournament->teams->count() }} equipos participando
                                </small>
                                <a href="{{ route('deportista.tournaments.show', $tournament) }}" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>Ver Detalles
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="d-flex justify-content-center">
                {{ $tournaments->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No participas en ningún torneo</h5>
                <p class="text-muted">Los torneos en los que participe tu equipo aparecerán aquí.</p>
            </div>
        @endif
    </div>
</div>
@endsection