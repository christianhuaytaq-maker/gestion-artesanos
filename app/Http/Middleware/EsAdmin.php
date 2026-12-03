<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Si no está logueado, al login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user->esAdmin()) {
            return redirect()->route('catalogo')->with('error', 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}
