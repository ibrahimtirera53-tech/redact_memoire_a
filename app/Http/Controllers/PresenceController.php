<?php

namespace App\Http\Controllers;

use App\Models\PresenceCollaboration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresenceController extends Controller
{
    // Mettre à jour le statut d’un collaborateur
    public function updateStatus(Request $request, $chapitreId)
    {
        $request->validate([
            'status' => 'required|in:offline,online,reading,editing'
        ]);

        $presence = PresenceCollaboration::updateOrCreate(
            ['chapitre_id' => $chapitreId, 'user_id' => Auth::id()],
            ['status' => $request->status, 'last_activity' => now()]
        );

        return response()->json($presence);
    }

    // Liste des collaborateurs sur un chapitre
    public function index($chapitreId)
    {
        $collaborateurs = PresenceCollaboration::with('user')
            ->where('chapitre_id', $chapitreId)
            ->get();

        return response()->json($collaborateurs);
    }
}
