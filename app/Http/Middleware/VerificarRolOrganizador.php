<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRolOrganizador
{
    /**
     * Verifica que el usuario autenticado posea el rol de organizador.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ((auth()->user()->rol ?? 'cliente') !== 'organizador') {
            abort(403, 'Acceso exclusivo para organizadores de torneos.');
        }

        return $next($request);
    }
}