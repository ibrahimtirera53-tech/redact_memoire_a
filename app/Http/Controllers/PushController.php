<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PushController extends Controller
{
    public function subscribe(Request $request)
    {
        $user = Auth::user();

        // Supprime les anciens abonnements pour ce navigateur
        $user->deletePushSubscriptions();

        // Crée un nouvel abonnement
        $user->createPushSubscription($request->endpoint, $request->keys['p256dh'], $request->keys['auth']);

        return response()->json(['success' => true]);
    }
}
