<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsDeportista
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role->name !== 'deportista') {
            abort(403, 'Acceso denegado. Solo deportistas.');
        }

        return $next($request);
    }
}