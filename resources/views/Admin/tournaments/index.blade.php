@extends('admin.layout')
@section('title', 'Gestión de Competiciones y Torneos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Competiciones y Torneos</h2>
    <a href="{{ route('admin.tournaments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nuevo Torneo
    </a>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" class="form-control" name="name" placeholder="Nombre" value="{{ request('name') }}">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="status">
                    <option value="">Estado</option>
                    <option value="activo" {{ request('status') == 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="finalizado" {{ request('status') == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                    <option value="suspendido" {{ request('status') == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="type">
                    <option value="">Tipo</option>
                    <option value="torneo" {{ request('type') == 'torneo' ? 'selected' : '' }}>Torneo</option>
                    <option value="liga" {{ request('type') == 'liga' ? 'selected' : '' }}>Liga</option>
                    <option value="copa" {{ request('type') == 'copa' ? 'selected' : '' }}>Copa</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="category_id">
                    <option value="">Categoría</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="fas fa-search"></i> Filtrar
                </button>
                <a href="{{ route('admin.tournaments.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Lista de torneos -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-trophy me-2"></i>Torneos y Competiciones</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Categoría</th>
                        <th>Fechas</th>
                        <th>Estado</th>
                        <th>Equipos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tournaments as $tournament)
                    <tr>
                        <td>{{ $tournament->name }}</td>
                        <td>
                            @php
                                $typeClass = match($tournament->type) {
                                    'torneo' => 'bg-primary',
                                    'liga' => 'bg-success',
                                    'copa' => 'bg-warning',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $typeClass }}">{{ ucfirst($tournament->type) }}</span>
                        </td>
                        <td><span class="badge bg-info">{{ $tournament->category->name }}</span></td>
                        <td>{{ $tournament->start_date->format('d/m/Y') }} - {{ $tournament->end_date->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $statusClass = match($tournament->status) {
                                    'activo' => 'bg-success',
                                    'finalizado' => 'bg-secondary',
                                    'suspendido' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($tournament->status) }}</span>
                        </td>
                        <td>{{ $tournament->teams->count() }}/{{ $tournament->max_teams }}</td>
                        <td>
                            <a href="{{ route('admin.tournaments.show', $tournament) }}" class="btn btn-sm btn-outline-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.tournaments.edit', $tournament) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.tournaments.destroy', $tournament) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar torneo?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay torneos registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $tournaments->appends(request()->query())->links() }}
    </div>
</div>
@endsection