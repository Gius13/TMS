<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Se per qualche motivo non è autenticato (extra sicurezza)
        if (!auth()->check()) {
            abort(403);
        }
        // Controlla se il ruolo dell'utente è tra quelli permessi
        if (!in_array(auth()->user()->ruolo, $roles)) {
            abort(403);
        }

        return $next($request);
    }
}
