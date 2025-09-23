@extends('entrenador.layout')

@section('title', 'Editar Entrenamiento')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Editar Entrenamiento</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('entrenador.trainings.update', $training) }}">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label">Título</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $training->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="team_id" class="form-label">Equipo</label>
                        <select class="form-select @error('team_id') is-invalid @enderror" 
                                id="team_id" name="team_id" required>
                            <option value="">Seleccionar equipo</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ old('team_id', $training->team_id) == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('team_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="date" class="form-label">Fecha y Hora</label>
                        <input type="datetime-local" class="form-control @error('date') is-invalid @enderror" 
                               id="date" name="date" value="{{ old('date', $training->date->format('Y-m-d\TH:i')) }}" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="duration" class="form-label">Duración (minutos)</label>
                        <input type="number" class="form-control @error('duration') is-invalid @enderror" 
                               id="duration" name="duration" value="{{ old('duration', $training->duration) }}" min="1" required>
                        @error('duration')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4">{{ old('description', $training->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="objectives" class="form-label">Objetivos</label>
                        <textarea class="form-control @error('objectives') is-invalid @enderror" 
                                  id="objectives" name="objectives" rows="4">{{ old('objectives', $training->objectives) }}</textarea>
                        @error('objectives')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="{{ route('entrenador.trainings.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Actualizar Entrenamiento
                </button>
            </div>
        </form>
    </div>
</div>
@endsection