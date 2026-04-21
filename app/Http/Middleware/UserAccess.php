<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  // <-- ajoute cette ligne
use Symfony\Component\HttpFoundation\Response;

class UserAccess
{
    public function handle(Request $request, Closure $next, $userStatuts): Response
    {
        $user = Auth::user();  // <-- utilise la facade Auth

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié.'
            ], 401);
        }

        $allowedStatuts = explode(',', $userStatuts);

        if (in_array($user->statut, $allowedStatuts)) {
            return $next($request);
        }

        return response()->json([
            'success' => false,
            'message' => 'Vous n\'avez pas la permission d\'accéder à cette page.'
        ], 403);
    }
}
