@extends('admin.layout')
@section('title', 'Detalle Registro Administrativo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detalle del Registro</h2>
    <div>
        <a href="{{ route('admin.administrative.edit', $administrative) }}" class="btn btn-primary me-2">
            <i class="fas fa-edit me-2"></i>Editar
        </a>
        <a href="{{ route('admin.administrative.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información General</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nombre:</strong> {{ $administrative->name }}</p>
                        <p><strong>Tipo:</strong> <span class="badge bg-info">{{ ucfirst($administrative->type) }}</span></p>
                        <p><strong>Estado:</strong> 
                            <span class="badge {{ $administrative->status == 'activo' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($administrative->status) }}
                            </span>
                        </p>
                        <p><strong>Documento:</strong> {{ $administrative->document ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Teléfono:</strong> {{ $administrative->phone ?? 'N/A' }}</p>
                        <p><strong>Email:</strong> {{ $administrative->email ?? 'N/A' }}</p>
                        <p><strong>Monto:</strong> {{ $administrative->amount ? '$' . number_format($administrative->amount, 2) : 'N/A' }}</p>
                    </div>
                </div>
                
                @if($administrative->address)
                <div class="row mt-3">
                    <div class="col-12">
                        <p><strong>Dirección:</strong></p>
                        <p class="text-muted">{{ $administrative->address }}</p>
                    </div>
                </div>
                @endif

                @if($administrative->description)
                <div class="row mt-3">
                    <div class="col-12">
                        <p><strong>Descripción:</strong></p>
                        <p class="text-muted">{{ $administrative->description }}</p>
                    </div>
                </div>
                @endif

                @if($administrative->notes)
                <div class="row mt-3">
                    <div class="col-12">
                        <p><strong>Notas:</strong></p>
                        <p class="text-muted">{{ $administrative->notes }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Fechas</h5>
            </div>
            <div class="card-body">
                <p><strong>Fecha Inicio:</strong><br>
                    {{ $administrative->start_date ? $administrative->start_date->format('d/m/Y') : 'N/A' }}
                </p>
                <p><strong>Fecha Fin:</strong><br>
                    {{ $administrative->end_date ? $administrative->end_date->format('d/m/Y') : 'N/A' }}
                </p>
                <hr>
                <p><strong>Creado:</strong><br>
                    {{ $administrative->created_at->format('d/m/Y H:i') }}
                </p>
                <p><strong>Actualizado:</strong><br>
                    {{ $administrative->updated_at->format('d/m/Y H:i') }}
                </p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Acciones</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.administrative.edit', $administrative) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Editar Registro
                    </a>
                    <form action="{{ route('admin.administrative.destroy', $administrative) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('¿Está seguro de eliminar este registro?')">
                            <i class="fas fa-trash me-2"></i>Eliminar Registro
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection