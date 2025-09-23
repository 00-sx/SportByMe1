<?php

namespace App\Http\Controllers\Deportista;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $payments = Payment::where('user_id', $user->id)
            ->orderBy('due_date', 'desc')
            ->paginate(10);

        return view('deportista.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $user = auth()->user();
        
        // Verificar que el pago pertenece al deportista
        if ($payment->user_id !== $user->id) {
            abort(403, 'No tienes acceso a este pago.');
        }

        return view('deportista.payments.show', compact('payment'));
    }
}