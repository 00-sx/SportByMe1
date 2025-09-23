@extends('deportista.layout')

@section('title', 'Detalle del Entrenamiento')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-dumbbell me-2"></i>{{ $training->title }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Fecha:</strong> {{ $training->date->format('d/m/Y H:i') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Duración:</strong> {{ $training->duration }} minutos
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Entrenador:</strong> {{ $training->trainer->name ?? 'No asignado' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Equipo:</strong> {{ $training->team->name ?? 'No asignado' }}
                    </div>
                </div>
                
                @if($training->description)
                <div class="mb-3">
                    <strong>Descripción:</strong>
                    <p class="mt-2">{{ $training->description }}</p>
                </div>
                @endif
                
                @if($training->objectives)
                <div class="mb-3">
                    <strong>Objetivos:</strong>
                    <p class="mt-2">{{ $training->objectives }}</p>
                </div>
                @endif
                
                @if($training->notes)
                <div class="mb-3">
                    <strong>Notas:</strong>
                    <p class="mt-2">{{ $training->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Asistencia -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-check-circle me-2"></i>Mi Asistencia</h6>
            </div>
            <div class="card-body">
                @if($attendance)
                    <div class="text-center">
                        <span class="badge bg-{{ $attendance->status === 'presente' ? 'success' : ($attendance->status === 'ausente' ? 'danger' : 'warning') }} fs-6">
                            {{ ucfirst($attendance->status) }}
                        </span>
                        @if($attendance->notes)
                            <p class="mt-2 mb-0"><small>{{ $attendance->notes }}</small></p>
                        @endif
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Sin registro de asistencia</p>
                @endif
            </div>
        </div>
        
        <!-- Evaluación -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-star me-2"></i>Mi Evaluación</h6>
            </div>
            <div class="card-body">
                @if($evaluation)
                    <div class="text-center">
                        <h3 class="text-{{ $evaluation->score >= 8 ? 'success' : ($evaluation->score >= 6 ? 'warning' : 'danger') }}">
                            {{ $evaluation->score }}/10
                        </h3>
                        @if($evaluation->comments)
                            <p class="mt-2 mb-0"><small>{{ $evaluation->comments }}</small></p>
                        @endif
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Sin evaluación registrada</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('deportista.trainings.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver a Entrenamientos
    </a>
</div>
@endsection