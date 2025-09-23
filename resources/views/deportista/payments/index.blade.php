@extends('deportista.layout')

@section('title', 'Mis Pagos')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Historial de Pagos</h5>
    </div>
    <div class="card-body">
        @if($payments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Monto</th>
                            <th>Fecha Vencimiento</th>
                            <th>Estado</th>
                            <th>Fecha Pago</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr>
                            <td>
                                <strong>{{ $payment->concept }}</strong>
                                @if($payment->description)
                                    <br><small class="text-muted">{{ $payment->description }}</small>
                                @endif
                            </td>
                            <td>
                                <strong>${{ number_format($payment->amount, 0) }}</strong>
                            </td>
                            <td>
                                {{ $payment->due_date ? $payment->due_date->format('d/m/Y') : 'No definida' }}
                                @if($payment->due_date && $payment->due_date->isPast() && $payment->status !== 'pagado')
                                    <br><small class="text-danger">Vencido</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $payment->status === 'pagado' ? 'success' : ($payment->status === 'pendiente' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>
                                {{ $payment->payment_date ? $payment->payment_date->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                <a href="{{ route('deportista.payments.show', $payment) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center">
                {{ $payments->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay pagos registrados</h5>
                <p class="text-muted">Los pagos aparecerán aquí cuando sean generados.</p>
            </div>
        @endif
    </div>
</div>
@endsection