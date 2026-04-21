<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chapitre;
use App\Models\ChapitreCollaborateur;
use App\Models\User;
use Illuminate\Http\Request;

class CollaborateurController extends Controller
{
    // 📌 Liste des collaborateurs d’un chapitre
    public function index(Chapitre $chapitre)
    {
        $this->authorize('view', $chapitre);

        return $chapitre->collaborateurs()
            ->with('user:id,name,email')
            ->get();
    }

    // ➕ Ajouter un collaborateur
    public function store(Request $request, Chapitre $chapitre)
    {
        $request->validate([
            'receiver_id' => 'required|email|exists:users,email',
            'permission' => 'required|in:read,comment,edit',
        ]);

        $user = User::where('email', $request->receiver_id)->firstOrFail();

        // empêcher l’ajout de soi-même
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Impossible de vous ajouter vous-même'], 403);
        }

        $collab = ChapitreCollaborateur::updateOrCreate(
            [
                'chapitre_id' => $chapitre->id,
                'user_id' => $user->id,
            ],
            [
                'added_by' => auth()->id(),
                'permission' => $request->permission,
            ]
        );

        return response()->json([
            'message' => 'Collaborateur ajouté',
            'collaborateur' => $collab->load('user')
        ]);
    }

    // ❌ Retirer un collaborateur
    public function destroy($id)
    {
        $collab = ChapitreCollaborateur::findOrFail($id);

        if ($collab->added_by !== auth()->id()) {
            return response()->json(['message' => 'Action non autorisée'], 403);
        }

        $collab->delete();

        return response()->json(['message' => 'Collaborateur retiré']);
    }
}
