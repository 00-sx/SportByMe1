<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialMovement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancialController extends Controller
{
    public function index(Request $request)
    {
        $query = FinancialMovement::with('user.role');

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

        if ($request->filled('category')) {
            $query->where('category', 'like', '%' . $request->category . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('movement_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('movement_date', '<=', $request->date_to);
        }

        if ($request->filled('amount_min')) {
            $query->where('amount', '>=', $request->amount_min);
        }

        if ($request->filled('amount_max')) {
            $query->where('amount', '<=', $request->amount_max);
        }

        $movements = $query->latest('movement_date')->paginate(10)->withQueryString();
        
        // Calcular totales para el dashboard
        $totals = $this->calculateTotals($request);
        $users = User::with('role')->get();
        $roles = \App\Models\Role::all();
        
        return view('admin.financial.index', compact('movements', 'totals', 'users', 'roles'));
    }

    public function create()
    {
        $users = User::with('role')->get();
        return view('admin.financial.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'type' => 'required|in:ingreso,egreso',
            'category' => 'required|string|max:255',
            'concept' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'movement_date' => 'required|date',
            'reference' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pendiente,completado,cancelado',
        ]);

        FinancialMovement::create($data);
        return redirect()->route('admin.financial.index')->with('success', 'Movimiento financiero registrado exitosamente.');
    }

    public function show(FinancialMovement $financial)
    {
        return view('admin.financial.show', compact('financial'));
    }

    public function edit(FinancialMovement $financial)
    {
        $users = User::with('role')->get();
        return view('admin.financial.edit', compact('financial', 'users'));
    }

    public function update(Request $request, FinancialMovement $financial)
    {
        $data = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'type' => 'required|in:ingreso,egreso',
            'category' => 'required|string|max:255',
            'concept' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'movement_date' => 'required|date',
            'reference' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pendiente,completado,cancelado',
        ]);

        $financial->update($data);
        return redirect()->route('admin.financial.index')->with('success', 'Movimiento financiero actualizado exitosamente.');
    }

    public function destroy(FinancialMovement $financial)
    {
        $financial->delete();
        return redirect()->route('admin.financial.index')->with('success', 'Movimiento financiero eliminado exitosamente.');
    }

    public function reports(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->endOfMonth()->format('Y-m-d'));
        
        $movements = FinancialMovement::whereBetween('movement_date', [$dateFrom, $dateTo])
            ->where('status', 'completado')
            ->orderBy('movement_date', 'desc')
            ->get();
            
        $summary = $this->generateSummary($movements);
        
        return view('admin.financial.reports', compact('movements', 'summary', 'dateFrom', 'dateTo'));
    }

    private function calculateTotals($request)
    {
        $query = FinancialMovement::where('status', 'completado');
        
        if ($request->filled('date_from')) {
            $query->whereDate('movement_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('movement_date', '<=', $request->date_to);
        }
        
        return [
            'total_ingresos' => $query->clone()->where('type', 'ingreso')->sum('amount'),
            'total_egresos' => $query->clone()->where('type', 'egreso')->sum('amount'),
            'balance' => $query->clone()->where('type', 'ingreso')->sum('amount') - $query->clone()->where('type', 'egreso')->sum('amount')
        ];
    }

    private function generateSummary($movements)
    {
        $ingresos = $movements->where('type', 'ingreso')->sum('amount');
        $egresos = $movements->where('type', 'egreso')->sum('amount');
        
        return [
            'total_ingresos' => $ingresos,
            'total_egresos' => $egresos,
            'balance' => $ingresos - $egresos,
            'por_categoria' => $movements->groupBy('category')->map(function ($items) {
                return [
                    'total' => $items->sum('amount'),
                    'count' => $items->count()
                ];
            })
        ];
    }
    
    public function export(Request $request)
    {
        $query = FinancialMovement::query();
        
        // Aplicar filtros
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category')) {
            $query->where('category', 'like', '%' . $request->category . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('movement_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('movement_date', '<=', $request->date_to);
        }
        
        $movements = $query->orderBy('movement_date', 'desc')->get();
        
        $data = [];
        $data[] = ['ID', 'Fecha', 'Tipo', 'Categoría', 'Concepto', 'Monto', 'Estado', 'Referencia', 'Descripción'];
        
        foreach ($movements as $movement) {
            $data[] = [
                $movement->id,
                $movement->movement_date->format('d/m/Y'),
                ucfirst($movement->type),
                $movement->category,
                $movement->concept,
                number_format($movement->amount, 2),
                ucfirst($movement->status),
                $movement->reference ?? 'N/A',
                $movement->description ?? 'N/A'
            ];
        }
        
        $filename = 'movimientos_financieros_' . date('Y-m-d_H-i-s') . '.csv';
        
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
