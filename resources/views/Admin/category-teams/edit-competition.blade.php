@extends('admin.layout')
@section('title', 'Editar Competencia')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Editar Competencia</h2>
    <a href="{{ route('admin.category-teams.competitions') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.category-teams.update-competition', $competition) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $competition->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="type" class="form-label">Tipo</label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="">Seleccionar tipo</option>
                            <option value="torneo" {{ old('type', $competition->type) == 'torneo' ? 'selected' : '' }}>Torneo</option>
                            <option value="liga" {{ old('type', $competition->type) == 'liga' ? 'selected' : '' }}>Liga</option>
                            <option value="partido" {{ old('type', $competition->type) == 'partido' ? 'selected' : '' }}>Partido</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="team_id" class="form-label">Equipo</label>
                        <select class="form-select @error('team_id') is-invalid @enderror" id="team_id" name="team_id" required>
                            <option value="">Seleccionar equipo</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ old('team_id', $competition->team_id) == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('team_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="opponent" class="form-label">Rival</label>
                        <input type="text" class="form-control @error('opponent') is-invalid @enderror" 
                               id="opponent" name="opponent" value="{{ old('opponent', $competition->opponent) }}" required>
                        @error('opponent')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="date" class="form-label">Fecha</label>
                        <input type="date" class="form-control @error('date') is-invalid @enderror" 
                               id="date" name="date" value="{{ old('date', $competition->date->format('Y-m-d')) }}" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="location" class="form-label">Lugar</label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror" 
                               id="location" name="location" value="{{ old('location', $competition->location) }}" required>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="matches_won" class="form-label">Partidos Ganados</label>
                        <input type="number" class="form-control @error('matches_won') is-invalid @enderror" 
                               id="matches_won" name="matches_won" value="{{ old('matches_won', $competition->matches_won) }}" min="0">
                        @error('matches_won')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="matches_lost" class="form-label">Partidos Perdidos</label>
                        <input type="number" class="form-control @error('matches_lost') is-invalid @enderror" 
                               id="matches_lost" name="matches_lost" value="{{ old('matches_lost', $competition->matches_lost) }}" min="0">
                        @error('matches_lost')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Actualizar Competencia
                </button>
            </div>
        </form>
    </div>
</div>
@endsection