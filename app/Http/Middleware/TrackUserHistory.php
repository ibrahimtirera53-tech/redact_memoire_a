<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TrackUserHistory
{
    public function handle(Request $request, Closure $next)
    {
        $history = session()->get('history', []);

        // Ne pas enregistrer /login, /logout, etc.
        if (!in_array($request->path(), ['login', 'logout', 'register'])) {
            $history[$request->fullUrl()] = now()->format('d/m/Y H:i');
        }

        // Limiter à 5 dernières pages
        session()->put('history', array_slice($history, -5, 5, true));

        return $next($request);
    }
}

