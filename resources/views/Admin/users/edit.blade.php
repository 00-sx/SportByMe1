@extends('admin.layout')
@section('title', 'Editar Usuario')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Editar Usuario</h2>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role_id" class="form-label">Rol</label>
                <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required>
                    <option value="">Seleccionar rol</option>
                    @foreach($roles as $id => $name)
                        <option value="{{ $id }}" {{ old('role_id', $user->role_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @error('role_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Estado</label>
                <select class="form-select" id="status" name="status">
                    <option value="1" {{ old('status', $user->status) == 1 ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('status', $user->status) == 0 ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Nueva Contraseña (opcional)</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       id="password" name="password">
                <div class="form-text">Dejar en blanco para mantener la contraseña actual</div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmar Nueva Contraseña</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
            </div>

            <hr>
            <h5>Información Personal</h5>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="document" class="form-label">Documento</label>
                        <input type="text" class="form-control" name="document" value="{{ old('document', $user->document) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="birth_date" class="form-label">Fecha de Nacimiento</label>
                        <input type="date" class="form-control" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="phone" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" name="phone" value="{{ old('phone', $user->phone) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="profile_photo" class="form-label">Foto de Perfil</label>
                        <input type="file" class="form-control" name="profile_photo" accept="image/*">
                        @if($user->profile_photo)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $user->profile_photo) }}" width="50" height="50" class="rounded">
                                <small class="text-muted">Foto actual</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="address" class="form-label">Dirección</label>
                <textarea class="form-control" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
            </div>

            <hr>
            <h5>Asignación de Equipo</h5>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="team_id" class="form-label">Equipo</label>
                        <select class="form-select" name="team_id">
                            <option value="">Sin equipo</option>
                            @foreach($teams as $id => $name)
                                <option value="{{ $id }}" {{ old('team_id', $user->team_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categoría</label>
                        <select class="form-select" name="category_id">
                            <option value="">Sin categoría</option>
                            @foreach($categories as $id => $name)
                                <option value="{{ $id }}" {{ old('category_id', $user->category_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div id="playerFields" style="{{ $user->role->name == 'deportista' ? 'display: block;' : 'display: none;' }}">
                <hr>
                <h5>Información Deportiva</h5>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="position" class="form-label">Posición</label>
                            <input type="text" class="form-control" name="position" value="{{ old('position', $user->position) }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="jersey_number" class="form-label">Número de Camiseta</label>
                            <input type="number" class="form-control" name="jersey_number" min="1" max="99" value="{{ old('jersey_number', $user->jersey_number) }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="player_status" class="form-label">Estado del Jugador</label>
                            <select class="form-select" name="player_status">
                                <option value="activo" {{ old('player_status', $user->player_status) == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="lesionado" {{ old('player_status', $user->player_status) == 'lesionado' ? 'selected' : '' }}>Lesionado</option>
                                <option value="suspendido" {{ old('player_status', $user->player_status) == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Actualizar
            </button>
        </form>
    </div>
</div>

<script>
document.getElementById('role_id').addEventListener('change', function() {
    const playerFields = document.getElementById('playerFields');
    const selectedRole = this.options[this.selectedIndex].text.toLowerCase();
    
    if (selectedRole === 'deportista') {
        playerFields.style.display = 'block';
    } else {
        playerFields.style.display = 'none';
    }
});
</script>
@endsection