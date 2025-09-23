@extends('admin.layout')
@section('title', 'Nuevo Usuario')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Nuevo Usuario</h2>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role_id" class="form-label">Rol</label>
                <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required>
                    <option value="">Seleccionar rol</option>
                    @foreach($roles as $id => $name)
                        <option value="{{ $id }}" {{ old('role_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @error('role_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Estado</label>
                <select class="form-select" id="status" name="status">
                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       id="password" name="password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>

            <hr>
            <h5>Información Personal</h5>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="document" class="form-label">Documento</label>
                        <input type="text" class="form-control" name="document" value="{{ old('document') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="birth_date" class="form-label">Fecha de Nacimiento</label>
                        <input type="date" class="form-control" name="birth_date" value="{{ old('birth_date') }}">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="phone" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" name="phone" value="{{ old('phone') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="profile_photo" class="form-label">Foto de Perfil</label>
                        <input type="file" class="form-control" name="profile_photo" accept="image/*">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="address" class="form-label">Dirección</label>
                <textarea class="form-control" name="address" rows="2">{{ old('address') }}</textarea>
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
                                <option value="{{ $id }}" {{ old('team_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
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
                                <option value="{{ $id }}" {{ old('category_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div id="playerFields" style="display: none;">
                <hr>
                <h5>Información Deportiva</h5>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="position" class="form-label">Posición</label>
                            <input type="text" class="form-control" name="position" value="{{ old('position') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="jersey_number" class="form-label">Número de Camiseta</label>
                            <input type="number" class="form-control" name="jersey_number" min="1" max="99" value="{{ old('jersey_number') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="player_status" class="form-label">Estado del Jugador</label>
                            <select class="form-select" name="player_status">
                                <option value="activo" {{ old('player_status', 'activo') == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="lesionado" {{ old('player_status') == 'lesionado' ? 'selected' : '' }}>Lesionado</option>
                                <option value="suspendido" {{ old('player_status') == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Crear Usuario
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

// Verificar al cargar la página
window.addEventListener('load', function() {
    const roleSelect = document.getElementById('role_id');
    if (roleSelect.value) {
        roleSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection