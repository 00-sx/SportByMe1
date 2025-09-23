<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsEntrenador
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role->name !== 'entrenador') {
            abort(403, 'Acceso denegado. Solo entrenadores.');
        }

        return $next($request);
    }
}