<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Team;
use App\Models\Category;
use App\Models\Training;
use App\Models\Attendance;
use App\Models\Payment;
use App\Models\Tournament;
use App\Models\Competition;
use App\Models\AdministrativeRecord;
use App\Models\FinancialMovement;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas de usuarios
        $usersCount = User::count();
        $activeUsersCount = User::where('status', true)->count();
        $rolesCount = Role::count();
        
        // Estadísticas de equipos y categorías
        $teamsCount = Team::count();
        $categoriesCount = Category::count();
        $activeTeamsCount = Team::where('status', true)->count();
        
        // Estadísticas de entrenamientos
        $trainingsCount = Training::count();
        $upcomingTrainings = Training::where('date', '>=', now())->count();
        $attendanceRate = $this->getAttendanceRate();
        
        // Estadísticas de pagos
        $pendingPayments = Payment::where('status', 'pendiente')->count();
        $totalPayments = Payment::where('status', 'pagado')->sum('amount');
        
        // Estadísticas de torneos y competencias
        $tournamentsCount = Tournament::count();
        $activeTournaments = Tournament::where('status', 'activo')->count();
        $competitionsCount = $this->getCompetitionsCount();
        
        // Estadísticas administrativas
        $administrativeCount = AdministrativeRecord::count();
        $activeAdministrative = AdministrativeRecord::where('status', 'activo')->count();
        $usersWithAdministrative = User::whereHas('administrativeRecords')->count();
        
        // Estadísticas financieras
        $financialStats = $this->getFinancialStats();
        $usersWithFinancial = User::whereHas('financialMovements')->count();
        
        // Estadísticas de pagos por usuario
        $paymentStats = $this->getPaymentStats();
        
        // Datos recientes
        $recentUsers = User::with('role')->latest()->take(5)->get();
        $recentTrainings = Training::with(['team'])->latest()->take(5)->get();
        $recentFinancial = FinancialMovement::latest()->take(5)->get();
        
        // Distribuciones
        $usersByRole = User::selectRaw('roles.name as role_name, count(*) as count')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->groupBy('roles.name')
            ->get();
            
        $teamsByCategory = Team::selectRaw('categories.name as category_name, count(*) as count')
            ->join('categories', 'teams.category_id', '=', 'categories.id')
            ->groupBy('categories.name')
            ->get();

        return view('admin.dashboard', compact(
            'usersCount', 'activeUsersCount', 'rolesCount',
            'teamsCount', 'categoriesCount', 'activeTeamsCount',
            'trainingsCount', 'upcomingTrainings', 'attendanceRate',
            'pendingPayments', 'totalPayments',
            'tournamentsCount', 'activeTournaments', 'competitionsCount',
            'administrativeCount', 'activeAdministrative', 'usersWithAdministrative',
            'financialStats', 'usersWithFinancial', 'paymentStats',
            'recentUsers', 'recentTrainings', 'recentFinancial',
            'usersByRole', 'teamsByCategory'
        ));
    }

    private function getAttendanceRate()
    {
        $totalAttendances = Attendance::count();
        if ($totalAttendances == 0) return 0;
        
        $presentAttendances = Attendance::where('status', 'presente')->count();
        return round(($presentAttendances / $totalAttendances) * 100, 1);
    }
    
    private function getCompetitionsCount()
    {
        try {
            return Competition::count();
        } catch (\Exception $e) {
            return 0;
        }
    }
    
    private function getFinancialStats()
    {
        $totalIngresos = FinancialMovement::where('type', 'ingreso')
            ->where('status', 'completado')
            ->sum('amount');
            
        $totalEgresos = FinancialMovement::where('type', 'egreso')
            ->where('status', 'completado')
            ->sum('amount');
            
        $balance = $totalIngresos - $totalEgresos;
        $pendingMovements = FinancialMovement::where('status', 'pendiente')->count();
        
        return [
            'total_ingresos' => $totalIngresos,
            'total_egresos' => $totalEgresos,
            'balance' => $balance,
            'pending_movements' => $pendingMovements
        ];
    }
    
    private function getPaymentStats()
    {
        $currentMonth = now()->format('Y-m');
        
        $usersWithPayments = User::whereHas('payments', function($query) {
            $query->where('status', 'pagado');
        })->count();
        
        $usersWithPendingPayments = User::whereHas('payments', function($query) {
            $query->where('status', 'pendiente');
        })->count();
        
        $usersWithOverduePayments = User::whereHas('payments', function($query) {
            $query->where('status', 'vencido');
        })->count();
        
        $monthlyIncome = FinancialMovement::where('type', 'ingreso')
            ->where('status', 'completado')
            ->whereRaw('DATE_FORMAT(movement_date, "%Y-%m") = ?', [$currentMonth])
            ->sum('amount');
            
        return [
            'users_with_payments' => $usersWithPayments,
            'users_pending_payments' => $usersWithPendingPayments,
            'users_overdue_payments' => $usersWithOverduePayments,
            'monthly_income' => $monthlyIncome
        ];
    }
}