<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClubStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        if (! auth()->user()->canAccessAdmin()) {
            if ($request->expectsJson()) {
                abort(403, 'Acceso no autorizado para socios.');
            }

            return redirect()->route('socio.carnet')->with('error', 'Acceso denegado: Esta sección es exclusiva para el personal administrativo y de operaciones del club.');
        }

        return $next($request);
    }
}
