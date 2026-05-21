<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Si el usuario NO está logueado o NO tiene el rol requerido, lo bloqueamos con un error 403
        //dd(auth()->user()->id);

        if (!auth()->check() || !auth()->user()->hasRole($role)) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}