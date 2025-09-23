@extends('admin.layout')
@section('title', 'Gestión de Entrenamientos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Entrenamientos</h2>
    <a href="{{ route('admin.trainings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nuevo Entrenamiento
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <input type="text" class="form-control" name="title" placeholder="Título" value="{{ request('title') }}">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="category_id">
                    <option value="">Categoría</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="team_id">
                    <option value="">Equipo</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}" {{ request('team_id') == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="date" value="{{ request('date') }}">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="status">
                    <option value="">Estado</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="fas fa-search"></i>
                </button>
                <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-secondary">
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
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Equipo</th>
                        <th>Entrenador</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trainings as $training)
                    <tr>
                        <td>{{ $training->id }}</td>
                        <td>{{ $training->title }}</td>
                        <td><span class="badge bg-secondary">{{ $training->category->name ?? 'N/A' }}</span></td>
                        <td><span class="badge bg-info">{{ $training->team->name ?? 'N/A' }}</span></td>
                        <td><span class="badge bg-warning">{{ $training->trainer->name ?? 'Sin asignar' }}</span></td>
                        <td>{{ $training->date->format('d/m/Y') }}</td>
                        <td>{{ $training->time->format('H:i') }} ({{ $training->duration }}min)</td>
                        <td>
                            <span class="badge {{ $training->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $training->status ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.trainings.show', $training) }}" class="btn btn-sm btn-outline-info" title="Ver detalle">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.trainings.edit', $training) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.trainings.destroy', $training) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar entrenamiento?')" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">No hay entrenamientos registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $trainings->links() }}
    </div>
</div>
@endsection