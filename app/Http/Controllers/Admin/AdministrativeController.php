<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdministrativeRecord;
use App\Models\User;
use Illuminate\Http\Request;

class AdministrativeController extends Controller
{
    public function index(Request $request)
    {
        $query = AdministrativeRecord::with('user.role');

        if ($request->filled('user_name')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->user_name . '%');
            });
        }

        if ($request->filled('user_document')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('document', 'like', '%' . $request->user_document . '%');
            });
        }

        if ($request->filled('user_role')) {
            $query->whereHas('user.role', function($q) use ($request) {
                $q->where('id', $request->user_role);
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        $records = $query->latest()->paginate(10)->withQueryString();
        $users = User::with('role')->get();
        $roles = \App\Models\Role::all();
        return view('admin.administrative.index', compact('records', 'users', 'roles'));
    }

    public function create()
    {
        $users = User::with('role')->get();
        return view('admin.administrative.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:personal,proveedor,contrato,otro',
            'description' => 'nullable|string',
            'status' => 'required|in:activo,inactivo',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Obtener datos del usuario seleccionado
        $user = User::find($data['user_id']);
        $data['name'] = $user->name;
        $data['document'] = $user->document;
        $data['phone'] = $user->phone;
        $data['email'] = $user->email;
        $data['address'] = $user->address;

        AdministrativeRecord::create($data);
        return redirect()->route('admin.administrative.index')->with('success', 'Registro administrativo creado exitosamente.');
    }

    public function show(AdministrativeRecord $administrative)
    {
        return view('admin.administrative.show', compact('administrative'));
    }

    public function edit(AdministrativeRecord $administrative)
    {
        $users = User::with('role')->get();
        return view('admin.administrative.edit', compact('administrative', 'users'));
    }

    public function update(Request $request, AdministrativeRecord $administrative)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:personal,proveedor,contrato,otro',
            'description' => 'nullable|string',
            'status' => 'required|in:activo,inactivo',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Obtener datos del usuario seleccionado
        $user = User::find($data['user_id']);
        $data['name'] = $user->name;
        $data['document'] = $user->document;
        $data['phone'] = $user->phone;
        $data['email'] = $user->email;
        $data['address'] = $user->address;

        $administrative->update($data);
        return redirect()->route('admin.administrative.index')->with('success', 'Registro administrativo actualizado exitosamente.');
    }

    public function destroy(AdministrativeRecord $administrative)
    {
        $administrative->delete();
        return redirect()->route('admin.administrative.index')->with('success', 'Registro administrativo eliminado exitosamente.');
    }
    
    public function export(Request $request)
    {
        $query = AdministrativeRecord::query();
        
        // Aplicar filtros
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }
        
        $records = $query->latest()->get();
        
        $data = [];
        $data[] = ['ID', 'Nombre', 'Tipo', 'Documento', 'Teléfono', 'Email', 'Estado', 'Fecha Inicio', 'Fecha Fin', 'Monto', 'Descripción'];
        
        foreach ($records as $record) {
            $data[] = [
                $record->id,
                $record->name,
                ucfirst($record->type),
                $record->document ?? 'N/A',
                $record->phone ?? 'N/A',
                $record->email ?? 'N/A',
                ucfirst($record->status),
                $record->start_date ? $record->start_date->format('d/m/Y') : 'N/A',
                $record->end_date ? $record->end_date->format('d/m/Y') : 'N/A',
                $record->amount ? number_format($record->amount, 2) : 'N/A',
                $record->description ?? 'N/A'
            ];
        }
        
        $filename = 'registros_administrativos_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit;
    }
}
