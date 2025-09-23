@extends('entrenador.layout')

@section('title', 'Mis Equipos')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Mis Equipos</h5>
    </div>
    <div class="card-body">
        @if($teams->count() > 0)
            <div class="row">
                @foreach($teams as $team)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $team->name }}</h5>
                            <p class="card-text">{{ $team->description ?? 'Sin descripción' }}</p>
                            
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-tag me-1"></i>
                                    {{ $team->category->name ?? 'Sin categoría' }}
                                </small>
                            </div>
                            
                            <div class="mb-3">
                                <span class="badge bg-{{ $team->status ? 'success' : 'secondary' }}">
                                    {{ $team->status ? 'Activo' : 'Inactivo' }}
                                </span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    Creado: {{ $team->created_at->format('d/m/Y') }}
                                </small>
                                <a href="{{ route('entrenador.teams.show', $team) }}" 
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
                {{ $teams->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No tienes equipos asignados</h5>
                <p class="text-muted">Los equipos que entrenes aparecerán aquí.</p>
            </div>
        @endif
    </div>
</div>
@endsection