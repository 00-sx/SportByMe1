@extends('entrenador.layout')

@section('title', 'Mis Entrenamientos')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-dumbbell me-2"></i>Mis Entrenamientos</h5>
        <a href="{{ route('entrenador.trainings.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Nuevo Entrenamiento
        </a>
    </div>
    <div class="card-body">
        @if($trainings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Equipo</th>
                            <th>Fecha</th>
                            <th>Duración</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trainings as $training)
                        <tr>
                            <td>
                                <strong>{{ $training->title }}</strong>
                                @if($training->description)
                                    <br><small class="text-muted">{{ Str::limit($training->description, 50) }}</small>
                                @endif
                            </td>
                            <td>{{ $training->team->name ?? 'Sin equipo' }}</td>
                            <td>
                                {{ $training->date->format('d/m/Y') }}<br>
                                <small class="text-muted">{{ $training->date->format('H:i') }}</small>
                            </td>
                            <td>{{ $training->duration }} min</td>
                            <td>
                                @if($training->date->isFuture())
                                    <span class="badge bg-primary">Programado</span>
                                @elseif($training->date->isToday())
                                    <span class="badge bg-warning">Hoy</span>
                                @else
                                    <span class="badge bg-success">Completado</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('entrenador.trainings.show', $training) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('entrenador.trainings.edit', $training) }}" 
                                       class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('entrenador.trainings.destroy', $training) }}" 
                                          class="d-inline" onsubmit="return confirm('¿Estás seguro?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center">
                {{ $trainings->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-dumbbell fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay entrenamientos registrados</h5>
                <p class="text-muted">Crea tu primer entrenamiento para comenzar.</p>
                <a href="{{ route('entrenador.trainings.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Crear Entrenamiento
                </a>
            </div>
        @endif
    </div>
</div>
@endsection