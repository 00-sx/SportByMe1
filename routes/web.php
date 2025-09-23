<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;

// controladores de admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TrainingController;
use App\Http\Controllers\Admin\CategoryTeamController;
use App\Http\Controllers\Admin\TournamentController;
use App\Http\Controllers\Admin\AdministrativeController;
use App\Http\Controllers\Admin\FinancialController;
// use App\Http\Controllers\Admin\AsignacionController; // MIGRADO A UserController

// controladores de deportista
use App\Http\Controllers\Deportista\DashboardController as DeportistaDashboardController;
use App\Http\Controllers\Deportista\ProfileController as DeportistaProfileController;
use App\Http\Controllers\Deportista\TrainingController as DeportistaTrainingController;
use App\Http\Controllers\Deportista\PaymentController as DeportistaPaymentController;
use App\Http\Controllers\Deportista\EvaluationController as DeportistaEvaluationController;
use App\Http\Controllers\Deportista\TournamentController as DeportistaTournamentController;

// controladores de entrenador
use App\Http\Controllers\Entrenador\DashboardController as EntrenadorDashboardController;
use App\Http\Controllers\Entrenador\TrainingController as EntrenadorTrainingController;
use App\Http\Controllers\Entrenador\TeamController as EntrenadorTeamController;
use App\Http\Controllers\Entrenador\PlayerController as EntrenadorPlayerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de administración
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function(){
        Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

        // Users
        Route::resource('users', UserController::class)->names('users');
        Route::post('users/{user}/payments', [UserController::class, 'storePayment'])->name('users.payments.store');
        Route::get('users-export', [UserController::class, 'export'])->name('users.export');
        
        // Gestión de equipos para entrenadores
        Route::get('users/entrenadores/{id}/equipos', [UserController::class, 'equipos'])->name('users.entrenadores.equipos');
        Route::post('users/entrenadores/{id}/asignar-equipo', [UserController::class, 'asignarEquipo'])->name('users.entrenadores.asignar-equipo');
        Route::delete('users/entrenadores/{entrenadorId}/equipo/{equipoId}', [UserController::class, 'quitarEquipo'])->name('users.entrenadores.quitar-equipo');

        // Roles (solo para AJAX desde usuarios)
        Route::resource('roles', RoleController::class)->only(['store', 'destroy'])->names('roles');
        
        // Categories
        Route::resource('categories', CategoryController::class)->names('categories');
        
        // Teams
        Route::resource('teams', TeamController::class)->names('teams');
        
        // Trainings
        Route::resource('trainings', TrainingController::class)->names('trainings');
        Route::post('trainings/{training}/attendance', [TrainingController::class, 'storeAttendance'])->name('trainings.attendance.store');
        Route::post('trainings/{training}/evaluation', [TrainingController::class, 'storeEvaluation'])->name('trainings.evaluation.store');
        
        // Category-Teams unified module
        Route::prefix('category-teams')->name('category-teams.')->group(function() {
            Route::get('/', [CategoryTeamController::class, 'index'])->name('index');
            
            // Categories
            Route::get('/create-category', [CategoryTeamController::class, 'createCategory'])->name('create-category');
            Route::post('/store-category', [CategoryTeamController::class, 'storeCategory'])->name('store-category');
            Route::get('/edit-category/{category}', [CategoryTeamController::class, 'editCategory'])->name('edit-category');
            Route::put('/update-category/{category}', [CategoryTeamController::class, 'updateCategory'])->name('update-category');
            Route::delete('/destroy-category/{category}', [CategoryTeamController::class, 'destroyCategory'])->name('destroy-category');
            
            // Teams
            Route::get('/create-team', [CategoryTeamController::class, 'createTeam'])->name('create-team');
            Route::post('/store-team', [CategoryTeamController::class, 'storeTeam'])->name('store-team');
            Route::get('/edit-team/{team}', [CategoryTeamController::class, 'editTeam'])->name('edit-team');
            Route::put('/update-team/{team}', [CategoryTeamController::class, 'updateTeam'])->name('update-team');
            Route::delete('/destroy-team/{team}', [CategoryTeamController::class, 'destroyTeam'])->name('destroy-team');
            
            // Players CRUD
            Route::get('/players', [CategoryTeamController::class, 'players'])->name('players');
            Route::get('/create-player', [CategoryTeamController::class, 'createPlayer'])->name('create-player');
            Route::post('/store-player', [CategoryTeamController::class, 'storePlayer'])->name('store-player');
            Route::get('/edit-player/{user}', [CategoryTeamController::class, 'editPlayer'])->name('edit-player');
            Route::put('/update-player/{user}', [CategoryTeamController::class, 'updatePlayer'])->name('update-player');
            Route::delete('/destroy-player/{user}', [CategoryTeamController::class, 'destroyPlayer'])->name('destroy-player');
            
            // Competitions
            Route::get('/competitions', [CategoryTeamController::class, 'competitions'])->name('competitions');
            Route::get('/create-competition', [CategoryTeamController::class, 'createCompetition'])->name('create-competition');
            Route::post('/store-competition', [CategoryTeamController::class, 'storeCompetition'])->name('store-competition');
            Route::get('/edit-competition/{competition}', [CategoryTeamController::class, 'editCompetition'])->name('edit-competition');
            Route::put('/update-competition/{competition}', [CategoryTeamController::class, 'updateCompetition'])->name('update-competition');
            Route::delete('/destroy-competition/{competition}', [CategoryTeamController::class, 'destroyCompetition'])->name('destroy-competition');
            
            // Reports
            Route::get('/reports', [CategoryTeamController::class, 'reports'])->name('reports');
        });
        
        // Tournaments and Competitions
        Route::resource('tournaments', TournamentController::class)->names('tournaments');
        Route::get('tournaments/{tournament}/teams', [TournamentController::class, 'teams'])->name('tournaments.teams');
        Route::post('tournaments/{tournament}/teams', [TournamentController::class, 'addTeam'])->name('tournaments.add-team');
        Route::delete('tournaments/{tournament}/teams/{team}', [TournamentController::class, 'removeTeam'])->name('tournaments.remove-team');
        Route::get('tournaments/{tournament}/matches', [TournamentController::class, 'matches'])->name('tournaments.matches');
        Route::get('tournaments/{tournament}/matches/create', [TournamentController::class, 'createMatch'])->name('tournaments.matches.create');
        Route::post('tournaments/{tournament}/matches', [TournamentController::class, 'storeMatch'])->name('tournaments.matches.store');
        Route::get('tournaments/{tournament}/matches/{match}/edit', [TournamentController::class, 'editMatch'])->name('tournaments.matches.edit');
        Route::put('tournaments/{tournament}/matches/{match}', [TournamentController::class, 'updateMatch'])->name('tournaments.matches.update');
        Route::get('tournaments/reports', [TournamentController::class, 'reports'])->name('tournaments.reports');
        
        // Administrative Management
        Route::resource('administrative', AdministrativeController::class)->names('administrative');
        Route::get('administrative-export', [AdministrativeController::class, 'export'])->name('administrative.export');
        
        // Financial Management
        Route::resource('financial', FinancialController::class)->names('financial');
        Route::get('financial-reports', [FinancialController::class, 'reports'])->name('financial.reports');
        Route::get('financial-export', [FinancialController::class, 'export'])->name('financial.export');
        
        // Asignaciones de Entrenadores (MIGRADO A USUARIOS)
        // Route::get('asignaciones', [AsignacionController::class, 'index'])->name('asignaciones.index');
        // Route::post('asignar-equipo', [AsignacionController::class, 'asignarEquipo'])->name('asignar-equipo');
        // Route::delete('desasignar-equipo', [AsignacionController::class, 'desasignarEquipo'])->name('desasignar-equipo');
        // Route::get('entrenador/{entrenador}/equipos', [AsignacionController::class, 'equiposEntrenador'])->name('entrenador.equipos');
    });

// Rutas de deportista
Route::middleware(['auth', 'deportista'])
    ->prefix('deportista')
    ->name('deportista.')
    ->group(function(){
        Route::get('/dashboard', [DeportistaDashboardController::class, 'index'])->name('dashboard');
        
        // Perfil
        Route::get('/profile', [DeportistaProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [DeportistaProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [DeportistaProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [DeportistaProfileController::class, 'updatePassword'])->name('profile.password');
        
        // Entrenamientos
        Route::get('/trainings', [DeportistaTrainingController::class, 'index'])->name('trainings.index');
        Route::get('/trainings/{training}', [DeportistaTrainingController::class, 'show'])->name('trainings.show');
        
        // Pagos
        Route::get('/payments', [DeportistaPaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [DeportistaPaymentController::class, 'show'])->name('payments.show');
        
        // Evaluaciones
        Route::get('/evaluations', [DeportistaEvaluationController::class, 'index'])->name('evaluations.index');
        Route::get('/evaluations/{evaluation}', [DeportistaEvaluationController::class, 'show'])->name('evaluations.show');
        
        // Torneos
        Route::get('/tournaments', [DeportistaTournamentController::class, 'index'])->name('tournaments.index');
        Route::get('/tournaments/{tournament}', [DeportistaTournamentController::class, 'show'])->name('tournaments.show');
    });

// Rutas de entrenador
Route::middleware(['auth', 'entrenador'])
    ->prefix('entrenador')
    ->name('entrenador.')
    ->group(function(){
        Route::get('/dashboard', [EntrenadorDashboardController::class, 'index'])->name('dashboard');
        
        // Entrenamientos
        Route::resource('trainings', EntrenadorTrainingController::class)->names('trainings');
        Route::post('trainings/{training}/attendance', [EntrenadorTrainingController::class, 'storeAttendance'])->name('trainings.attendance.store');
        Route::post('trainings/{training}/evaluation', [EntrenadorTrainingController::class, 'storeEvaluation'])->name('trainings.evaluation.store');
        
        // Equipos
        Route::get('/teams', [EntrenadorTeamController::class, 'index'])->name('teams.index');
        Route::get('/teams/{team}', [EntrenadorTeamController::class, 'show'])->name('teams.show');
        
        // Jugadores
        Route::get('/players', [EntrenadorPlayerController::class, 'index'])->name('players.index');
        Route::get('/players/{player}', [EntrenadorPlayerController::class, 'show'])->name('players.show');
    });

// Registro
route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');

route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest');

require __DIR__.'/auth.php';
