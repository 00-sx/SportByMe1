@extends('deportista.layout')

@section('title', 'Mis Evaluaciones')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Historial de Evaluaciones</h5>
    </div>
    <div class="card-body">
        @if($evaluations->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Entrenamiento</th>
                            <th>Fecha</th>
                            <th>Puntuación</th>
                            <th>Comentarios</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($evaluations as $evaluation)
                        <tr>
                            <td>
                                <strong>{{ $evaluation->training->title ?? 'Entrenamiento' }}</strong>
                                @if($evaluation->training && $evaluation->training->date)
                                    <br><small class="text-muted">{{ $evaluation->training->date->format('d/m/Y') }}</small>
                                @endif
                            </td>
                            <td>{{ $evaluation->created_at->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $evaluation->score >= 8 ? 'success' : ($evaluation->score >= 6 ? 'warning' : 'danger') }} fs-6">
                                    {{ $evaluation->score }}/10
                                </span>
                            </td>
                            <td>
                                @if($evaluation->comments)
                                    {{ Str::limit($evaluation->comments, 50) }}
                                @else
                                    <span class="text-muted">Sin comentarios</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('deportista.evaluations.show', $evaluation) }}" 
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
                {{ $evaluations->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay evaluaciones registradas</h5>
                <p class="text-muted">Las evaluaciones aparecerán aquí después de los entrenamientos.</p>
            </div>
        @endif
    </div>
</div>
@endsection