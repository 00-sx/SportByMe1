@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<!-- Módulos Principales -->
<div class="row mb-4">
    <!-- Gestión de Usuarios -->
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-users me-2"></i>Gestión de Usuarios</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-primary">{{ $usersCount }}</h4>
                        <small>Total</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ $activeUsersCount }}</h4>
                        <small>Activos</small>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary btn-sm me-2">Ver Todos</a>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">Crear</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Equipos y Categorías -->
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-layer-group me-2"></i>Equipos y Categorías</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-info">{{ $teamsCount }}</h4>
                        <small>Equipos</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-secondary">{{ $categoriesCount }}</h4>
                        <small>Categorías</small>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.category-teams.index') }}" class="btn btn-outline-info btn-sm me-2">Ver Todos</a>
                    <a href="{{ route('admin.category-teams.create-team') }}" class="btn btn-info btn-sm">Crear</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Entrenamientos -->
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="fas fa-dumbbell me-2"></i>Entrenamientos</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-success">{{ $trainingsCount }}</h4>
                        <small>Total</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-warning">{{ $upcomingTrainings }}</h4>
                        <small>Próximos</small>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-success btn-sm me-2">Ver Todos</a>
                    <a href="{{ route('admin.trainings.create') }}" class="btn btn-success btn-sm">Crear</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Torneos -->
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0"><i class="fas fa-trophy me-2"></i>Torneos</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-warning">{{ $tournamentsCount }}</h4>
                        <small>Total</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ $activeTournaments }}</h4>
                        <small>Activos</small>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.tournaments.index') }}" class="btn btn-outline-warning btn-sm me-2">Ver Todos</a>
                    <a href="{{ route('admin.tournaments.create') }}" class="btn btn-warning btn-sm">Crear</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Módulos Administrativo y Financiero -->
<div class="row mb-4">
    <!-- Gestión Administrativa -->
    <div class="col-md-4">
        <div class="card border-secondary">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0"><i class="fas fa-briefcase me-2"></i>Gestión Administrativa</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <h4 class="text-secondary">{{ $administrativeCount }}</h4>
                        <small>Registros</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-success">{{ $activeAdministrative }}</h4>
                        <small>Activos</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-info">{{ $usersWithAdministrative }}</h4>
                        <small>Usuarios</small>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.administrative.index') }}" class="btn btn-outline-secondary btn-sm me-2">Ver Todos</a>
                    <a href="{{ route('admin.administrative.create') }}" class="btn btn-secondary btn-sm">Crear</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Gestión Financiera -->
    <div class="col-md-4">
        <div class="card border-dark">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0"><i class="fas fa-dollar-sign me-2"></i>Gestión Financiera</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-2">
                    <h5 class="{{ $financialStats['balance'] >= 0 ? 'text-success' : 'text-danger' }}">
                        ${{ number_format($financialStats['balance'], 2) }}
                    </h5>
                    <small>Balance Total</small>
                </div>
                <div class="row text-center mb-2">
                    <div class="col-6">
                        <small class="text-success">+${{ number_format($financialStats['total_ingresos'], 0) }}</small>
                    </div>
                    <div class="col-6">
                        <small class="text-danger">-${{ number_format($financialStats['total_egresos'], 0) }}</small>
                    </div>
                </div>
                <div class="text-center mb-3">
                    <small class="text-muted">{{ $usersWithFinancial }} usuarios con movimientos</small>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.financial.index') }}" class="btn btn-outline-dark btn-sm me-2">Ver Todos</a>
                    <a href="{{ route('admin.financial.create') }}" class="btn btn-dark btn-sm">Crear</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumen de Pagos y Deportistas -->
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>Estado de Pagos</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <span>Al día:</span>
                        <strong class="text-success">{{ $paymentStats['users_with_payments'] }}</strong>
                    </div>
                </div>
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <span>Pendientes:</span>
                        <strong class="text-warning">{{ $paymentStats['users_pending_payments'] }}</strong>
                    </div>
                </div>
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <span>Atrasados:</span>
                        <strong class="text-danger">{{ $paymentStats['users_overdue_payments'] }}</strong>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <h6 class="text-primary">${{ number_format($paymentStats['monthly_income'], 0) }}</h6>
                    <small class="text-muted">Ingresos del mes</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Distribuciones -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Distribución por Roles</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($usersByRole as $roleData)
                    <div class="col-6 text-center mb-3">
                        <h4 class="text-primary">{{ $roleData->count }}</h4>
                        <p class="text-muted mb-0">{{ ucfirst($roleData->role_name) }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Equipos por Categoría</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($teamsByCategory as $categoryData)
                    <div class="col-6 text-center mb-3">
                        <h4 class="text-info">{{ $categoryData->count }}</h4>
                        <p class="text-muted mb-0">{{ $categoryData->category_name }}</p>
                    </div>
                    @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No hay equipos registrados</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Actividad Reciente -->
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Usuarios Recientes</h5>
            </div>
            <div class="card-body">
                @forelse($recentUsers as $user)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong>{{ $user->name }}</strong>
                        <br><small class="text-muted">{{ $user->role->name ?? 'Sin rol' }}</small>
                    </div>
                    <span class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }}">
                        {{ $user->status ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>
                @empty
                <p class="text-muted text-center">No hay usuarios recientes</p>
                @endforelse
                <div class="mt-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary btn-sm">Ver Todos</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Entrenamientos Recientes</h5>
            </div>
            <div class="card-body">
                @forelse($recentTrainings as $training)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong>{{ $training->title }}</strong>
                        <br><small class="text-muted">{{ $training->date->format('d/m/Y') }} - {{ $training->team->name ?? 'Sin equipo' }}</small>
                    </div>
                    <span class="badge {{ $training->status ? 'bg-success' : 'bg-danger' }}">
                        {{ $training->status ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>
                @empty
                <p class="text-muted text-center">No hay entrenamientos recientes</p>
                @endforelse
                <div class="mt-3">
                    <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-success btn-sm">Ver Todos</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Movimientos Financieros</h5>
            </div>
            <div class="card-body">
                @forelse($recentFinancial as $movement)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong>{{ $movement->concept }}</strong>
                        <br><small class="text-muted">{{ $movement->category }} - {{ $movement->movement_date->format('d/m/Y') }}</small>
                    </div>
                    <span class="badge {{ $movement->type == 'ingreso' ? 'bg-success' : 'bg-danger' }}">
                        {{ $movement->type == 'ingreso' ? '+' : '-' }}${{ number_format($movement->amount, 0) }}
                    </span>
                </div>
                @empty
                <p class="text-muted text-center">No hay movimientos recientes</p>
                @endforelse
                <div class="mt-3">
                    <a href="{{ route('admin.financial.index') }}" class="btn btn-outline-dark btn-sm me-2">Ver Todos</a>
                    <a href="{{ route('admin.financial.reports') }}" class="btn btn-outline-info btn-sm">Reportes</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection