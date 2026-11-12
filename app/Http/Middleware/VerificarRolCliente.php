<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRolCliente
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $rol = auth()->user()->rol ?? 'cliente';

        if ($rol !== 'cliente') {
            abort(403, 'Acceso exclusivo para usuarios con perfil de cliente.');
        }

        return $next($request);
    }
}