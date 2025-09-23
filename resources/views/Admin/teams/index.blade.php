@extends('admin.layout')
@section('title', 'Gestión de Equipos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Equipos</h2>
    <a href="{{ route('admin.teams.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nuevo Equipo
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Entrenador</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teams as $team)
                    <tr>
                        <td>{{ $team->id }}</td>
                        <td>{{ $team->name }}</td>
                        <td><span class="badge bg-secondary">{{ $team->category->name }}</span></td>
                        <td>{{ $team->trainer->name ?? 'Sin asignar' }}</td>
                        <td>{{ Str::limit($team->description, 50) }}</td>
                        <td>
                            <span class="badge {{ $team->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $team->status ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.teams.edit', $team) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.teams.destroy', $team) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar equipo?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay equipos registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $teams->links() }}
    </div>
</div>
@endsection