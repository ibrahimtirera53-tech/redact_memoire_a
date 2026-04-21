<?php

namespace App\Http\Controllers;

use App\Models\Chapitre;
use App\Models\Partage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PartageController extends Controller
{
    /**
     * Liste des collaborateurs pour un chapitre
     */
    public function index($chapitreId)
    {
        $chapitre = Chapitre::findOrFail($chapitreId);

        // Vérifie si l'utilisateur est propriétaire ou collaborateur
        if (! $this->canAccess($chapitre)) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $collabs = Partage::with('user')
            ->where('chapitre_id', $chapitreId)
            ->get();

        return response()->json([
            'collaborateurs' => $collabs
        ]);
    }

    /**
     * Ajouter un collaborateur
     */
    public function store(Request $request, $chapitreId)
    {
        $chapitre = Chapitre::findOrFail($chapitreId);

        if ($chapitre->memoire->user_id != Auth::id()) {
            return response()->json(['message' => 'Seul le propriétaire peut partager'], 403);
        }

        $validator = Validator::make($request->all(), [
            'receiver_id' => 'required|string',
            'permission' => 'required|in:read,comment,edit',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        // On accepte un email au lieu d'un ID
        $receiver = User::where('email', $request->receiver_id)->first();
        if (! $receiver) {
            return response()->json(['message' => 'Utilisateur introuvable'], 404);
        }

        // Empêche doublon
        $existing = Partage::where('chapitre_id', $chapitreId)
            ->where('user_id', $receiver->id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Collaborateur déjà ajouté'], 409);
        }

        $collab = Partage::create([
            'chapitre_id' => $chapitreId,
            'user_id' => $receiver->id,
            'permission' => $request->permission
        ]);

        return response()->json([
            'message' => 'Collaborateur ajouté avec succès',
            'collaborateur' => $collab
        ], 201);
    }

    /**
     * Modifier une permission
     */
    public function update(Request $request, $id)
    {
        $partage = Partage::findOrFail($id);
        $chapitre = $partage->chapitre;

        if ($chapitre->memoire->user_id != Auth::id()) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $request->validate([
            'permission' => 'required|in:read,comment,edit'
        ]);

        $partage->update([
            'permission' => $request->permission,
        ]);

        return response()->json([
            'message' => 'Permission mise à jour',
            'collaborateur' => $partage
        ]);
    }

    /**
     * Supprimer un collaborateur
     */
    public function destroy($id)
    {
        $partage = Partage::findOrFail($id);
        $chapitre = $partage->chapitre;

        if ($chapitre->memoire->user_id != Auth::id()) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $partage->delete();

        return response()->json([
            'message' => 'Collaborateur supprimé'
        ]);
    }

    /**
     * Vérifie l'accès collaborateur
     */
    protected function canAccess(Chapitre $chapitre)
    {
        return (
            $chapitre->memoire->user_id == Auth::id()
            ||
            $chapitre->collaborateurs()
                ->where('user_id', Auth::id())
                ->exists()
        );
    }




    public function collaborateurs(Chapitre $chapitre)
    {
        $user = auth()->user();

        // ✅ Sécurité : utilisateur non connecté
        if (!$user) {
            return response()->json([
                'message' => 'Utilisateur non authentifié'
            ], 401);
        }

        // ✅ Sécurité : chapitre introuvable
        if (!$chapitre) {
            return response()->json([
                'message' => 'Chapitre introuvable'
            ], 404);
        }

        // ✅ Auteur principal
        $isOwner = $chapitre->user_id === $user->id;

        // ✅ Collaborateur
        $isCollaborator = Partage::where('chapitre_id', $chapitre->id)
            ->where('receiver_id', $user->id)
            ->where('status', 'accepted')
            ->exists();

        if (! $isOwner && ! $isCollaborator) {
            return response()->json([
                'message' => 'Accès interdit'
            ], 403);
        }

        // ✅ Liste des collaborateurs
        return Partage::where('chapitre_id', $chapitre->id)
            ->where('status', 'accepted')
            ->with('receiver:id,name,email')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'user' => [
                        'id' => $p->receiver->id,
                        'name' => $p->receiver->name,
                        'email' => $p->receiver->email,
                    ],
                    'permission' => $p->permission,
                ];
            });
    }


    public function received()
{
    $user = auth()->user();

    $partages = Partage::with(['chapitre', 'sender'])
        ->where('receiver_id', $user->id)
        ->where('status', 'accepted')
        ->latest()
        ->get();

    return response()->json($partages);
}



}
