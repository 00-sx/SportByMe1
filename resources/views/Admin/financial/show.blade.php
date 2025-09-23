@extends('admin.layout')
@section('title', 'Detalle Movimiento Financiero')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detalle del Movimiento</h2>
    <div>
        <a href="{{ route('admin.financial.edit', $financial) }}" class="btn btn-primary me-2">
            <i class="fas fa-edit me-2"></i>Editar
        </a>
        <a href="{{ route('admin.financial.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información del Movimiento</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Tipo:</strong> 
                            <span class="badge {{ $financial->type == 'ingreso' ? 'bg-success' : 'bg-danger' }} fs-6">
                                {{ ucfirst($financial->type) }}
                            </span>
                        </p>
                        <p><strong>Categoría:</strong> <span class="badge bg-info fs-6">{{ $financial->category }}</span></p>
                        <p><strong>Concepto:</strong> {{ $financial->concept }}</p>
                        <p><strong>Referencia:</strong> {{ $financial->reference ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Monto:</strong> 
                            <span class="fs-4 {{ $financial->type == 'ingreso' ? 'text-success' : 'text-danger' }}">
                                {{ $financial->type == 'ingreso' ? '+' : '-' }}${{ number_format($financial->amount, 2) }}
                            </span>
                        </p>
                        <p><strong>Fecha:</strong> {{ $financial->movement_date->format('d/m/Y') }}</p>
                        <p><strong>Estado:</strong> 
                            <span class="badge 
                                {{ $financial->status == 'completado' ? 'bg-success' : 
                                   ($financial->status == 'pendiente' ? 'bg-warning' : 'bg-danger') }} fs-6">
                                {{ ucfirst($financial->status) }}
                            </span>
                        </p>
                    </div>
                </div>
                
                @if($financial->description)
                <div class="row mt-3">
                    <div class="col-12">
                        <p><strong>Descripción:</strong></p>
                        <p class="text-muted">{{ $financial->description }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información del Sistema</h5>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> #{{ $financial->id }}</p>
                <p><strong>Creado:</strong><br>
                    {{ $financial->created_at->format('d/m/Y H:i') }}
                </p>
                <p><strong>Actualizado:</strong><br>
                    {{ $financial->updated_at->format('d/m/Y H:i') }}
                </p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Acciones</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.financial.edit', $financial) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Editar Movimiento
                    </a>
                    
                    @if($financial->status == 'pendiente')
                    <form action="{{ route('admin.financial.update', $financial) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="type" value="{{ $financial->type }}">
                        <input type="hidden" name="category" value="{{ $financial->category }}">
                        <input type="hidden" name="concept" value="{{ $financial->concept }}">
                        <input type="hidden" name="amount" value="{{ $financial->amount }}">
                        <input type="hidden" name="movement_date" value="{{ $financial->movement_date->format('Y-m-d') }}">
                        <input type="hidden" name="reference" value="{{ $financial->reference }}">
                        <input type="hidden" name="description" value="{{ $financial->description }}">
                        <input type="hidden" name="status" value="completado">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check me-2"></i>Marcar como Completado
                        </button>
                    </form>
                    @endif
                    
                    <form action="{{ route('admin.financial.destroy', $financial) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('¿Está seguro de eliminar este movimiento?')">
                            <i class="fas fa-trash me-2"></i>Eliminar Movimiento
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection