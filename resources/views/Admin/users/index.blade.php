@extends('admin.layout')
@section('title', 'Gestión de Usuarios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Usuarios y Roles</h2>
    <div>
        <a href="{{ route('admin.users.export', request()->query()) }}" class="btn btn-outline-success me-2">
            <i class="fas fa-file-excel me-2"></i>Exportar
        </a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary me-2">
            <i class="fas fa-plus me-2"></i>Nuevo Usuario
        </a>
        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#rolesModal">
            <i class="fas fa-user-tag me-2"></i>Gestionar Roles
        </button>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" class="form-control" name="name" placeholder="Buscar por nombre" value="{{ request('name') }}">
            </div>
            <div class="col-md-3">
                <input type="email" class="form-control" name="email" placeholder="Buscar por email" value="{{ request('email') }}">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="role_id">
                    <option value="">Todos los roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="status">
                    <option value="">Todos los estados</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="team_id">
                    <option value="">Todos los equipos</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}" {{ request('team_id') == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="category_id">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="player_status">
                    <option value="">Estado jugador</option>
                    <option value="activo" {{ request('player_status') == 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="lesionado" {{ request('player_status') == 'lesionado' ? 'selected' : '' }}>Lesionado</option>
                    <option value="suspendido" {{ request('player_status') == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="created_from" placeholder="Desde" value="{{ request('created_from') }}">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="created_to" placeholder="Hasta" value="{{ request('created_to') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="fas fa-search"></i> Filtrar
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Equipo/Equipos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge bg-secondary">{{ $user->role->name ?? 'Sin rol' }}</span></td>
                        <td>
                            @if($user->role && $user->role->name === 'entrenador')
                                @if($user->equiposAsignados->count() > 0)
                                    @foreach($user->equiposAsignados as $equipo)
                                        <span class="badge bg-success me-1">{{ $equipo->name }}</span>
                                    @endforeach
                                @else
                                    <span class="badge bg-secondary">Sin equipos</span>
                                @endif
                            @else
                                <span class="badge bg-info">{{ $user->team->name ?? 'Sin equipo' }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $user->status ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-info" title="Ver perfil">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($user->role && $user->role->name === 'entrenador')
                                <a href="{{ route('admin.users.entrenadores.equipos', $user->id) }}" class="btn btn-sm btn-outline-success" title="Gestionar equipos">
                                    <i class="fas fa-users"></i>
                                </a>
                            @endif
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar usuario?')" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay usuarios registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</div>

<!-- Modal para gestión de roles -->
<div class="modal fade" id="rolesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Gestión de Roles</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6>Roles del Sistema</h6>
                    <button type="button" class="btn btn-sm btn-primary" onclick="showCreateRoleForm()">
                        <i class="fas fa-plus me-1"></i>Nuevo Rol
                    </button>
                </div>
                
                <div id="createRoleForm" style="display: none;" class="mb-3">
                    <form action="{{ route('admin.roles.store') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="text" class="form-control" name="name" placeholder="Nombre del rol" required>
                            <button type="submit" class="btn btn-success">Crear</button>
                            <button type="button" class="btn btn-secondary" onclick="hideCreateRoleForm()">Cancelar</button>
                        </div>
                    </form>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Rol</th>
                                <th>Usuarios</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                            <tr>
                                <td>{{ $role->name }}</td>
                                <td><span class="badge bg-info">{{ $role->users_count }}</span></td>
                                <td>
                                    @if($role->name !== 'admin')
                                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar rol?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showCreateRoleForm() {
    document.getElementById('createRoleForm').style.display = 'block';
}
function hideCreateRoleForm() {
    document.getElementById('createRoleForm').style.display = 'none';
}
</script>
@endsection