@extends('deportista.layout')

@section('title', 'Detalle del Pago')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Detalle del Pago</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Concepto:</strong> {{ $payment->concept }}
                    </div>
                    <div class="col-md-6">
                        <strong>Monto:</strong> ${{ number_format($payment->amount, 0) }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Fecha de Vencimiento:</strong> {{ $payment->due_date ? $payment->due_date->format('d/m/Y') : 'No definida' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        <span class="badge bg-{{ $payment->status === 'pagado' ? 'success' : ($payment->status === 'pendiente' ? 'warning' : 'danger') }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                </div>
                
                @if($payment->payment_date)
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Fecha de Pago:</strong> {{ $payment->payment_date->format('d/m/Y') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Método de Pago:</strong> {{ $payment->payment_method ?? 'No especificado' }}
                    </div>
                </div>
                @endif
                
                @if($payment->description)
                <div class="mb-3">
                    <strong>Descripción:</strong>
                    <p class="mt-2">{{ $payment->description }}</p>
                </div>
                @endif
                
                @if($payment->notes)
                <div class="mb-3">
                    <strong>Notas:</strong>
                    <p class="mt-2">{{ $payment->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información Adicional</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Creado:</strong><br>
                    {{ $payment->created_at->format('d/m/Y H:i') }}
                </div>
                
                @if($payment->updated_at != $payment->created_at)
                <div class="mb-3">
                    <strong>Última actualización:</strong><br>
                    {{ $payment->updated_at->format('d/m/Y H:i') }}
                </div>
                @endif
                
                @if($payment->status === 'pendiente' && $payment->due_date && $payment->due_date->isPast())
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Este pago está vencido
                </div>
                @endif
                
                @if($payment->status === 'pagado')
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    Pago completado
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('deportista.payments.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver a Pagos
    </a>
</div>
@endsection