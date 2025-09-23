@extends('deportista.layout')

@section('title', 'Mi Perfil')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Información Personal</h5>
                <a href="{{ route('deportista.profile.edit') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-edit me-1"></i>Editar Perfil
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre Completo</label>
                            <p class="form-control-plaintext">{{ $user->name }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <p class="form-control-plaintext">{{ $user->email }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Documento</label>
                            <p class="form-control-plaintext">{{ $user->document ?? 'No especificado' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de Nacimiento</label>
                            <p class="form-control-plaintext">
                                {{ $user->birth_date ? $user->birth_date->format('d/m/Y') : 'No especificada' }}
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Teléfono</label>
                            <p class="form-control-plaintext">{{ $user->phone ?? 'No especificado' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dirección</label>
                            <p class="form-control-plaintext">{{ $user->address ?? 'No especificada' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Posición</label>
                            <p class="form-control-plaintext">{{ $user->position ?? 'No especificada' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Número de Camiseta</label>
                            <p class="form-control-plaintext">{{ $user->jersey_number ?? 'No asignado' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Información del Equipo</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Equipo</label>
                    <p class="form-control-plaintext">{{ $user->team->name ?? 'Sin equipo asignado' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Categoría</label>
                    <p class="form-control-plaintext">{{ $user->category->name ?? 'Sin categoría asignada' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Estado</label>
                    <span class="badge bg-{{ $user->player_status === 'activo' ? 'success' : 'secondary' }}">
                        {{ ucfirst($user->player_status ?? 'inactivo') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection