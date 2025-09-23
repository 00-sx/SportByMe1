@extends('admin.layout')
@section('title', 'Gestión de Categorías y Equipos')

@section('content')
<!-- Navegación del módulo -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.category-teams.index') }}">
            <i class="fas fa-home me-2"></i>Categorías y Equipos
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.category-teams.players') }}">
            <i class="fas fa-users me-2"></i>Jugadores
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.category-teams.competitions') }}">
            <i class="fas fa-calendar me-2"></i>Competencias
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.category-teams.reports') }}">
            <i class="fas fa-chart-bar me-2"></i>Reportes
        </a>
    </li>
</ul>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Categorías y Equipos</h2>
    <div>
        <a href="{{ route('admin.category-teams.create-category') }}" class="btn btn-primary me-2">
            <i class="fas fa-plus me-2"></i>Nueva Categoría
        </a>
        <a href="{{ route('admin.category-teams.create-team') }}" class="btn btn-success">
            <i class="fas fa-plus me-2"></i>Nuevo Equipo
        </a>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <input type="text" class="form-control" name="category_name" placeholder="Categoría" value="{{ request('category_name') }}">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="category_status">
                    <option value="">Estado Categoría</option>
                    <option value="1" {{ request('category_status') == '1' ? 'selected' : '' }}>Activa</option>
                    <option value="0" {{ request('category_status') == '0' ? 'selected' : '' }}>Inactiva</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="team_name" placeholder="Equipo" value="{{ request('team_name') }}">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="team_category">
                    <option value="">Categoría del Equipo</option>
                    @foreach($allCategories as $cat)
                        <option value="{{ $cat->id }}" {{ request('team_category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="team_status">
                    <option value="">Estado Equipo</option>
                    <option value="1" {{ request('team_status') == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ request('team_status') == '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="fas fa-search"></i> Filtrar
                </button>
                <a href="{{ route('admin.category-teams.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <!-- Categorías -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-tags me-2"></i>Categorías</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Equipos</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td><span class="badge bg-info">{{ $category->teams_count }}</span></td>
                                <td>
                                    <span class="badge {{ $category->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $category->status ? 'Activa' : 'Inactiva' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.category-teams.edit-category', $category) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.category-teams.destroy-category', $category) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar categoría?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No hay categorías</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $categories->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <!-- Equipos -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-users-cog me-2"></i>Equipos</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teams as $team)
                            <tr>
                                <td>{{ $team->name }}</td>
                                <td><span class="badge bg-secondary">{{ $team->category->name }}</span></td>
                                <td>
                                    <span class="badge {{ $team->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $team->status ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.category-teams.edit-team', $team) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.category-teams.destroy-team', $team) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar equipo?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No hay equipos</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $teams->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection