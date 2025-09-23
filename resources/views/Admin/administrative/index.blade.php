@extends('admin.layout')
@section('title', 'Gestión Administrativa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Registros Administrativos</h2>
    <div>
        <a href="{{ route('admin.administrative.export', request()->query()) }}" class="btn btn-outline-success me-2">
            <i class="fas fa-file-excel me-2"></i>Exportar
        </a>
        <a href="{{ route('admin.administrative.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nuevo Registro
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <input type="text" class="form-control" name="user_name" placeholder="Nombre usuario" value="{{ request('user_name') }}">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="user_document" placeholder="Documento" value="{{ request('user_document') }}">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="user_role">
                    <option value="">Todos los roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ request('user_role') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="type">
                    <option value="">Todos los tipos</option>
                    <option value="personal" {{ request('type') == 'personal' ? 'selected' : '' }}>Personal</option>
                    <option value="proveedor" {{ request('type') == 'proveedor' ? 'selected' : '' }}>Proveedor</option>
                    <option value="contrato" {{ request('type') == 'contrato' ? 'selected' : '' }}>Contrato</option>
                    <option value="otro" {{ request('type') == 'otro' ? 'selected' : '' }}>Otro</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="status">
                    <option value="">Todos los estados</option>
                    <option value="activo" {{ request('status') == 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('status') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="fas fa-search"></i>
                </button>
                <a href="{{ route('admin.administrative.index') }}" class="btn btn-outline-secondary">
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
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Tipo</th>
                        <th>Documento</th>
                        <th>Estado</th>
                        <th>Monto</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->user->name ?? $record->name }}</td>
                        <td><span class="badge bg-secondary">{{ $record->user->role->name ?? 'N/A' }}</span></td>
                        <td><span class="badge bg-info">{{ ucfirst($record->type) }}</span></td>
                        <td>{{ $record->user->document ?? $record->document ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ $record->status == 'activo' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>
                        <td>{{ $record->amount ? '$' . number_format($record->amount, 2) : 'N/A' }}</td>
                        <td>
                            <a href="{{ route('admin.administrative.show', $record) }}" class="btn btn-sm btn-outline-info" title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.administrative.edit', $record) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.administrative.destroy', $record) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar registro?')" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay registros administrativos</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $records->links() }}
    </div>
</div>
@endsection