<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visiteur;

class LogVisiteur
{
    public function handle(Request $request, Closure $next)
    {
        // On enregistre la visite (sauf si c'est le dashboard admin)
        if (!$request->is('supadmin*') && !$request->is('login*')) {
            Visiteur::create([
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'page' => $request->path(),
            ]);
        }

        return $next($request);
    }
}