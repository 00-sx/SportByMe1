@extends('admin.layout')
@section('title', 'Gestión Financiera')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Movimientos Financieros</h2>
    <div>
        <a href="{{ route('admin.financial.export', request()->query()) }}" class="btn btn-outline-success me-2">
            <i class="fas fa-file-excel me-2"></i>Exportar
        </a>
        <a href="{{ route('admin.financial.reports') }}" class="btn btn-outline-info me-2">
            <i class="fas fa-chart-bar me-2"></i>Reportes
        </a>
        <a href="{{ route('admin.financial.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nuevo Movimiento
        </a>
    </div>
</div>

<!-- Resumen financiero -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Ingresos</h6>
                        <h4>${{ number_format($totals['total_ingresos'], 2) }}</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-arrow-up fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Egresos</h6>
                        <h4>${{ number_format($totals['total_egresos'], 2) }}</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-arrow-down fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card {{ $totals['balance'] >= 0 ? 'bg-primary' : 'bg-warning' }} text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Balance</h6>
                        <h4>${{ number_format($totals['balance'], 2) }}</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-balance-scale fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <input type="text" class="form-control" name="user_name" placeholder="Nombre usuario" value="{{ request('user_name') }}">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="user_role">
                    <option value="">Todos los roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ request('user_role') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <select class="form-select" name="type">
                    <option value="">Tipo</option>
                    <option value="ingreso" {{ request('type') == 'ingreso' ? 'selected' : '' }}>Ingreso</option>
                    <option value="egreso" {{ request('type') == 'egreso' ? 'selected' : '' }}>Egreso</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="category" placeholder="Categoría" value="{{ request('category') }}">
            </div>
            <div class="col-md-1">
                <select class="form-select" name="status">
                    <option value="">Estado</option>
                    <option value="pendiente" {{ request('status') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="completado" {{ request('status') == 'completado' ? 'selected' : '' }}>Completado</option>
                    <option value="cancelado" {{ request('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="date_from" placeholder="Desde" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="fas fa-search"></i>
                </button>
                <a href="{{ route('admin.financial.index') }}" class="btn btn-outline-secondary">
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
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Categoría</th>
                        <th>Concepto</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                    <tr>
                        <td>{{ $movement->id }}</td>
                        <td>{{ $movement->user->name ?? 'Sistema' }}</td>
                        <td>{{ $movement->movement_date->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge {{ $movement->type == 'ingreso' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($movement->type) }}
                            </span>
                        </td>
                        <td><span class="badge bg-info">{{ $movement->category }}</span></td>
                        <td>{{ $movement->concept }}</td>
                        <td class="{{ $movement->type == 'ingreso' ? 'text-success' : 'text-danger' }}">
                            {{ $movement->type == 'ingreso' ? '+' : '-' }}${{ number_format($movement->amount, 2) }}
                        </td>
                        <td>
                            <span class="badge 
                                {{ $movement->status == 'completado' ? 'bg-success' : 
                                   ($movement->status == 'pendiente' ? 'bg-warning' : 'bg-danger') }}">
                                {{ ucfirst($movement->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.financial.show', $movement) }}" class="btn btn-sm btn-outline-info" title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.financial.edit', $movement) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.financial.destroy', $movement) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar movimiento?')" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">No hay movimientos financieros registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $movements->links() }}
    </div>
</div>
@endsection