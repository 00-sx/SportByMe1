@extends('deportista.layout')

@section('title', 'Detalle de Evaluación')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-star me-2"></i>Evaluación de Rendimiento</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Entrenamiento:</strong> {{ $evaluation->training->title ?? 'No especificado' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Fecha de Evaluación:</strong> {{ $evaluation->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
                
                @if($evaluation->training)
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Fecha del Entrenamiento:</strong> {{ $evaluation->training->date->format('d/m/Y') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Entrenador:</strong> {{ $evaluation->training->trainer->name ?? 'No asignado' }}
                    </div>
                </div>
                @endif
                
                <div class="text-center mb-4">
                    <h2 class="text-{{ $evaluation->score >= 8 ? 'success' : ($evaluation->score >= 6 ? 'warning' : 'danger') }}">
                        {{ $evaluation->score }}/10
                    </h2>
                    <p class="text-muted">Puntuación obtenida</p>
                </div>
                
                @if($evaluation->comments)
                <div class="mb-3">
                    <strong>Comentarios del Entrenador:</strong>
                    <div class="mt-2 p-3 bg-light rounded">
                        {{ $evaluation->comments }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Análisis de Rendimiento</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Nivel de Rendimiento:</strong><br>
                    @if($evaluation->score >= 9)
                        <span class="badge bg-success">Excelente</span>
                    @elseif($evaluation->score >= 8)
                        <span class="badge bg-success">Muy Bueno</span>
                    @elseif($evaluation->score >= 7)
                        <span class="badge bg-info">Bueno</span>
                    @elseif($evaluation->score >= 6)
                        <span class="badge bg-warning">Regular</span>
                    @else
                        <span class="badge bg-danger">Necesita Mejorar</span>
                    @endif
                </div>
                
                <div class="progress mb-3">
                    <div class="progress-bar bg-{{ $evaluation->score >= 8 ? 'success' : ($evaluation->score >= 6 ? 'warning' : 'danger') }}" 
                         role="progressbar" 
                         style="width: {{ $evaluation->score * 10 }}%">
                        {{ $evaluation->score * 10 }}%
                    </div>
                </div>
                
                <small class="text-muted">
                    Esta evaluación refleja tu rendimiento en el entrenamiento específico.
                </small>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('deportista.evaluations.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver a Evaluaciones
    </a>
</div>
@endsection