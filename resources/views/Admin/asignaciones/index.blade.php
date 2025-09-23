@extends('admin.layout')
@section('title', 'Asignación de Equipos a Entrenadores')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Asignar Equipo a Entrenador</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.asignar-equipo') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="entrenador_id" class="form-label">Entrenador</label>
                        <select class="form-select @error('entrenador_id') is-invalid @enderror" 
                                id="entrenador_id" name="entrenador_id" required>
                            <option value="">Seleccionar entrenador</option>
                            @foreach($entrenadores as $entrenador)
                                <option value="{{ $entrenador->id }}">{{ $entrenador->name }}</option>
                            @endforeach
                        </select>
                        @error('entrenador_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="equipo_id" class="form-label">Equipo</label>
                        <select class="form-select @error('equipo_id') is-invalid @enderror" 
                                id="equipo_id" name="equipo_id" required>
                            <option value="">Seleccionar equipo</option>
                            @foreach($equipos as $equipo)
                                <option value="{{ $equipo->id }}">
                                    {{ $equipo->name }} ({{ $equipo->category->name ?? 'Sin categoría' }})
                                </option>
                            @endforeach
                        </select>
                        @error('equipo_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Asignar Equipo
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Asignaciones Actuales</h5>
            </div>
            <div class="card-body">
                @foreach($entrenadores as $entrenador)
                    @if($entrenador->equiposAsignados->count() > 0)
                        <div class="mb-3">
                            <h6 class="text-primary">{{ $entrenador->name }}</h6>
                            @foreach($entrenador->equiposAsignados as $equipo)
                                <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                                    <div>
                                        <strong>{{ $equipo->name }}</strong>
                                        <br><small class="text-muted">{{ $equipo->category->name ?? 'Sin categoría' }}</small>
                                        <br><small class="text-muted">Asignado: {{ $equipo->pivot->fecha_asignacion->format('d/m/Y') }}</small>
                                    </div>
                                    <form method="POST" action="{{ route('admin.desasignar-equipo') }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="entrenador_id" value="{{ $entrenador->id }}">
                                        <input type="hidden" name="equipo_id" value="{{ $equipo->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('¿Desasignar equipo?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endforeach
                
                @if($entrenadores->where('equiposAsignados', '!=', collect())->isEmpty())
                    <p class="text-muted text-center">No hay asignaciones registradas</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Resumen de Equipos</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Equipo</th>
                                <th>Categoría</th>
                                <th>Entrenadores Asignados</th>
                                <th>Jugadores</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($equipos as $equipo)
                            <tr>
                                <td><strong>{{ $equipo->name }}</strong></td>
                                <td>{{ $equipo->category->name ?? 'Sin categoría' }}</td>
                                <td>
                                    @if($equipo->entrenadores->count() > 0)
                                        @foreach($equipo->entrenadores as $entrenador)
                                            <span class="badge bg-primary me-1">{{ $entrenador->name }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">Sin asignar</span>
                                    @endif
                                </td>
                                <td>{{ $equipo->users->count() }} jugadores</td>
                                <td>
                                    <span class="badge bg-{{ $equipo->status ? 'success' : 'secondary' }}">
                                        {{ $equipo->status ? 'Activo' : 'Inactivo' }}
                                    </span>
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
@endsection