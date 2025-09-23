@extends('admin.layout')
@section('title', 'Editar Jugador')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Editar Jugador</h2>
    <a href="{{ route('admin.category-teams.players') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.category-teams.update-player', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="player_status" class="form-label">Estado</label>
                        <select class="form-select @error('player_status') is-invalid @enderror" id="player_status" name="player_status" required>
                            <option value="">Seleccionar estado</option>
                            <option value="activo" {{ old('player_status', $user->player_status) == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="lesionado" {{ old('player_status', $user->player_status) == 'lesionado' ? 'selected' : '' }}>Lesionado</option>
                            <option value="suspendido" {{ old('player_status', $user->player_status) == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                        </select>
                        @error('player_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="team_id" class="form-label">Equipo</label>
                        <select class="form-select @error('team_id') is-invalid @enderror" id="team_id" name="team_id" required>
                            <option value="">Seleccionar equipo</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ old('team_id', $user->team_id) == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('team_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categoría</label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">Seleccionar categoría</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $user->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="position" class="form-label">Posición</label>
                        <input type="text" class="form-control @error('position') is-invalid @enderror" 
                               id="position" name="position" value="{{ old('position', $user->position) }}">
                        @error('position')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="jersey_number" class="form-label">Número</label>
                        <input type="number" class="form-control @error('jersey_number') is-invalid @enderror" 
                               id="jersey_number" name="jersey_number" value="{{ old('jersey_number', $user->jersey_number) }}" min="1" max="99">
                        @error('jersey_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Actualizar Jugador
                </button>
            </div>
        </form>
    </div>
</div>
@endsection