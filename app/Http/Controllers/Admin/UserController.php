<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Team;
use App\Models\Category;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller
{
public function index(Request $request)
{
$query = User::with(['role', 'team', 'category', 'equiposAsignados']);

if ($request->filled('name')) {
$query->where('name', 'like', '%' . $request->name . '%');
}

if ($request->filled('email')) {
$query->where('email', 'like', '%' . $request->email . '%');
}

if ($request->filled('role_id')) {
$query->where('role_id', $request->role_id);
}

if ($request->filled('status')) {
$query->where('status', $request->status);
}

if ($request->filled('team_id')) {
$query->where('team_id', $request->team_id);
}

if ($request->filled('category_id')) {
$query->where('category_id', $request->category_id);
}

if ($request->filled('player_status')) {
$query->where('player_status', $request->player_status);
}

if ($request->filled('created_from')) {
$query->whereDate('created_at', '>=', $request->created_from);
}

if ($request->filled('created_to')) {
$query->whereDate('created_at', '<=', $request->created_to);
}

$users = $query->latest()->paginate(15)->withQueryString();
$roles = Role::withCount('users')->get();
$teams = Team::all();
$categories = Category::all();
return view('admin.users.index', compact('users', 'roles', 'teams', 'categories'));
}


public function create()
{
$roles = Role::where('name', '!=', 'admin')->pluck('name','id');
$teams = Team::pluck('name', 'id');
$categories = Category::pluck('name', 'id');
return view('admin.users.create', compact('roles', 'teams', 'categories'));
}


public function store(Request $request)
{
$data = $request->validate([
'name' => 'required|string|max:255',
'email' => 'required|email|unique:users,email',
'role_id' => 'required|exists:roles,id',
'password' => 'required|string|min:8|confirmed',
'status' => 'boolean',
'document' => 'nullable|string|max:255',
'birth_date' => 'nullable|date',
'address' => 'nullable|string',
'phone' => 'nullable|string|max:255',
'position' => 'nullable|string|max:255',
'jersey_number' => 'nullable|integer|min:1|max:99',
'player_status' => 'nullable|in:activo,lesionado,suspendido',
'team_id' => 'nullable|exists:teams,id',
'category_id' => 'nullable|exists:categories,id',
'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
]);

if ($request->hasFile('profile_photo')) {
    $data['profile_photo'] = $request->file('profile_photo')->store('profiles', 'public');
}


$data['password'] = Hash::make($data['password']);


User::create($data);


return redirect()->route('admin.users.index')->with('success', 'Usuario creado exitosamente.');
}


public function edit(User $user)
{
$roles = Role::where('name', '!=', 'admin')->pluck('name','id');
$teams = Team::pluck('name', 'id');
$categories = Category::pluck('name', 'id');
return view('admin.users.edit', compact('user','roles', 'teams', 'categories'));
}


public function update(Request $request, User $user)
{
$data = $request->validate([
'name' => 'required|string|max:255',
'email' => 'required|email|unique:users,email,' . $user->id,
'role_id' => 'required|exists:roles,id',
'password' => 'nullable|string|min:8|confirmed',
'status' => 'boolean',
'document' => 'nullable|string|max:255',
'birth_date' => 'nullable|date',
'address' => 'nullable|string',
'phone' => 'nullable|string|max:255',
'position' => 'nullable|string|max:255',
'jersey_number' => 'nullable|integer|min:1|max:99',
'player_status' => 'nullable|in:activo,lesionado,suspendido',
'team_id' => 'nullable|exists:teams,id',
'category_id' => 'nullable|exists:categories,id',
'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
]);

if ($request->hasFile('profile_photo')) {
    if ($user->profile_photo) {
        Storage::disk('public')->delete($user->profile_photo);
    }
    $data['profile_photo'] = $request->file('profile_photo')->store('profiles', 'public');
}


if(!empty($data['password'])){
$data['password'] = Hash::make($data['password']);
} else {
unset($data['password']);
}


$user->update($data);


return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado exitosamente.');
}


public function destroy(User $user)
{
$user->delete();
return redirect()->route('admin.users.index')->with('success', 'Usuario eliminado exitosamente.');
}


public function show(User $user)
{
$payments = $user->payments()->latest()->paginate(10);
return view('admin.users.show', compact('user', 'payments'));
}

public function storePayment(Request $request, User $user)
{
$data = $request->validate([
'amount' => 'required|numeric|min:0',
'concept' => 'required|string|max:255',
'payment_date' => 'required|date',
'status' => 'required|in:pendiente,pagado,vencido',
'notes' => 'nullable|string',
]);

$data['user_id'] = $user->id;
Payment::create($data);

return redirect()->route('admin.users.show', $user)->with('success', 'Pago registrado exitosamente.');
}

public function export(Request $request)
{
$query = User::with(['role', 'team', 'category']);

// Aplicar los mismos filtros que en index
if ($request->filled('name')) {
$query->where('name', 'like', '%' . $request->name . '%');
}
if ($request->filled('email')) {
$query->where('email', 'like', '%' . $request->email . '%');
}
if ($request->filled('role_id')) {
$query->where('role_id', $request->role_id);
}
if ($request->filled('status')) {
$query->where('status', $request->status);
}
if ($request->filled('team_id')) {
$query->where('team_id', $request->team_id);
}
if ($request->filled('category_id')) {
$query->where('category_id', $request->category_id);
}

$users = $query->get();

$data = [];
$data[] = ['ID', 'Nombre', 'Email', 'Rol', 'Equipo', 'Categoría', 'Estado', 'Teléfono', 'Fecha Creación'];

foreach ($users as $user) {
$data[] = [
$user->id,
$user->name,
$user->email,
$user->role->name ?? 'Sin rol',
$user->team->name ?? 'Sin equipo',
$user->category->name ?? 'Sin categoría',
$user->status ? 'Activo' : 'Inactivo',
$user->phone ?? 'N/A',
$user->created_at->format('d/m/Y')
];
}

$filename = 'usuarios_' . date('Y-m-d_H-i-s') . '.csv';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
foreach ($data as $row) {
fputcsv($output, $row);
}
fclose($output);
exit;
}

// Métodos para gestión de equipos de entrenadores
public function equipos($id)
{
$entrenador = User::with(['equiposAsignados.category', 'equiposAsignados.users' => function($query) {
$query->whereHas('role', function($q) {
$q->where('name', 'deportista');
});
}])->findOrFail($id);

if ($entrenador->role->name !== 'entrenador') {
abort(404, 'Usuario no es entrenador');
}

$equiposDisponibles = Team::with('category')
->whereNotIn('id', $entrenador->equiposAsignados->pluck('id'))
->get();

return view('admin.users.equipos', compact('entrenador', 'equiposDisponibles'));
}

public function asignarEquipo(Request $request, $id)
{
$request->validate([
'equipo_id' => 'required|exists:teams,id',
]);

$entrenador = User::findOrFail($id);

if ($entrenador->role->name !== 'entrenador') {
return back()->with('error', 'El usuario no es un entrenador.');
}

if (!$entrenador->equiposAsignados()->where('teams.id', $request->equipo_id)->exists()) {
$entrenador->equiposAsignados()->attach($request->equipo_id, [
'fecha_asignacion' => now()
]);
return back()->with('success', 'Equipo asignado exitosamente.');
}

return back()->with('error', 'El equipo ya está asignado a este entrenador.');
}

public function quitarEquipo($entrenadorId, $equipoId)
{
$entrenador = User::findOrFail($entrenadorId);
$entrenador->equiposAsignados()->detach($equipoId);

return back()->with('success', 'Equipo desasignado exitosamente.');
}
}