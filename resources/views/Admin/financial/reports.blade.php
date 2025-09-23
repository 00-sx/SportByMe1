@extends('admin.layout')
@section('title', 'Reportes Financieros')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Reportes Financieros</h2>
    <a href="{{ route('admin.financial.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver
    </a>
</div>

<!-- Filtros de fecha -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="date_from" class="form-label">Fecha Desde</label>
                <input type="date" class="form-control" id="date_from" name="date_from" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-4">
                <label for="date_to" class="form-label">Fecha Hasta</label>
                <input type="date" class="form-control" id="date_to" name="date_to" value="{{ $dateTo }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-filter me-2"></i>Filtrar
                </button>
                <button type="button" class="btn btn-outline-success" onclick="exportToExcel()">
                    <i class="fas fa-file-excel me-2"></i>Excel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Resumen ejecutivo -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3>${{ number_format($summary['total_ingresos'], 2) }}</h3>
                <p class="mb-0">Total Ingresos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h3>${{ number_format($summary['total_egresos'], 2) }}</h3>
                <p class="mb-0">Total Egresos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card {{ $summary['balance'] >= 0 ? 'bg-primary' : 'bg-warning' }} text-white">
            <div class="card-body text-center">
                <h3>${{ number_format($summary['balance'], 2) }}</h3>
                <p class="mb-0">Balance Neto</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3>{{ $movements->count() }}</h3>
                <p class="mb-0">Total Movimientos</p>
            </div>
        </div>
    </div>
</div>

<!-- Resumen por categorías -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Resumen por Categorías</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th>Movimientos</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($summary['por_categoria'] as $categoria => $datos)
                            <tr>
                                <td>{{ $categoria }}</td>
                                <td><span class="badge bg-info">{{ $datos['count'] }}</span></td>
                                <td>${{ number_format($datos['total'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Distribución de Movimientos</h5>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Detalle de movimientos -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Detalle de Movimientos ({{ $dateFrom }} - {{ $dateTo }})</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="movementsTable">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Categoría</th>
                        <th>Concepto</th>
                        <th>Referencia</th>
                        <th>Monto</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movements as $movement)
                    <tr>
                        <td>{{ $movement->movement_date->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge {{ $movement->type == 'ingreso' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($movement->type) }}
                            </span>
                        </td>
                        <td>{{ $movement->category }}</td>
                        <td>{{ $movement->concept }}</td>
                        <td>{{ $movement->reference ?? 'N/A' }}</td>
                        <td class="{{ $movement->type == 'ingreso' ? 'text-success' : 'text-danger' }}">
                            {{ $movement->type == 'ingreso' ? '+' : '-' }}${{ number_format($movement->amount, 2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Gráfico de categorías
const ctx = document.getElementById('categoryChart').getContext('2d');
const categoryData = @json($summary['por_categoria']);
const labels = Object.keys(categoryData);
const data = Object.values(categoryData).map(item => item.total);

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: [
                '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
                '#9966FF', '#FF9F40', '#FF6384', '#C9CBCF'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Función para exportar a Excel
function exportToExcel() {
    const table = document.getElementById('movementsTable');
    const wb = XLSX.utils.table_to_book(table, {sheet: "Movimientos"});
    XLSX.writeFile(wb, `reporte_financiero_${new Date().toISOString().split('T')[0]}.xlsx`);
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
@endsection