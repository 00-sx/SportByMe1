@extends('admin.layout')
@section('title', 'Perfil de Usuario')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                @if($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" class="rounded-circle mb-3" width="150" height="150" alt="Foto de perfil">
                @else
                    <div class="bg-secondary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                        <i class="fas fa-user fa-4x text-white"></i>
                    </div>
                @endif
                <h4>{{ $user->name }}</h4>
                <p class="text-muted">{{ $user->role->name ?? 'Sin rol' }}</p>
                <span class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }}">
                    {{ $user->status ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
        </div>

        @if($user->role->name == 'deportista')
        <div class="card mt-3">
            <div class="card-header">
                <h6><i class="fas fa-futbol me-2"></i>Información Deportiva</h6>
            </div>
            <div class="card-body">
                <p><strong>Equipo:</strong> {{ $user->team->name ?? 'Sin asignar' }}</p>
                <p><strong>Categoría:</strong> {{ $user->category->name ?? 'Sin asignar' }}</p>
                <p><strong>Posición:</strong> {{ $user->position ?? 'No especificada' }}</p>
                <p><strong>Número:</strong> {{ $user->jersey_number ?? 'Sin número' }}</p>
                <p><strong>Estado:</strong> 
                    <span class="badge bg-{{ $user->player_status == 'activo' ? 'success' : ($user->player_status == 'lesionado' ? 'warning' : 'danger') }}">
                        {{ ucfirst($user->player_status) }}
                    </span>
                </p>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h6><i class="fas fa-user me-2"></i>Información Personal</h6>
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit me-1"></i>Editar
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>Documento:</strong> {{ $user->document ?? 'No registrado' }}</p>
                        <p><strong>Teléfono:</strong> {{ $user->phone ?? 'No registrado' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Fecha de nacimiento:</strong> {{ $user->birth_date ? $user->birth_date->format('d/m/Y') : 'No registrada' }}</p>
                        <p><strong>Dirección:</strong> {{ $user->address ?? 'No registrada' }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if($user->role->name == 'deportista')
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between">
                <h6><i class="fas fa-credit-card me-2"></i>Historial de Pagos</h6>
                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                    <i class="fas fa-plus me-1"></i>Nuevo Pago
                </button>
            </div>
            <div class="card-body">
                @if($payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Concepto</th>
                                <th>Monto</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                                <td>{{ $payment->concept }}</td>
                                <td>${{ number_format($payment->amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $payment->status == 'pagado' ? 'success' : ($payment->status == 'pendiente' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $payments->links() }}
                @else
                <p class="text-muted">No hay pagos registrados</p>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal para nuevo pago -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Pago</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.users.payments.store', $user) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Concepto</label>
                        <input type="text" class="form-control" name="concept" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Monto</label>
                        <input type="number" step="0.01" class="form-control" name="amount" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha de pago</label>
                        <input type="date" class="form-control" name="payment_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" name="status" required>
                            <option value="pendiente">Pendiente</option>
                            <option value="pagado">Pagado</option>
                            <option value="vencido">Vencido</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notas</label>
                        <textarea class="form-control" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection