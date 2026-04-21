<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partage;
use App\Models\User;
use App\Models\Chapitre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CollaborateurController extends Controller
{
    // liste des utilisateurs sauf le propriétaire
    public function index($chapitreId)
    {
        $chapitre = Chapitre::findOrFail($chapitreId);

        $users = User::where('id', '!=', $chapitre->user_id)->get();

        return response()->json($users);
    }

    // liste des collaborateurs déjà ajoutés
    public function list($chapitreId)
    {
        $list = Partage::where('chapitre_id', $chapitreId)
            ->where('owner_id', Auth::id())
            ->with('user')
            ->get();

        return response()->json($list);
    }

    // Ajouter un collaborateur
    public function store(Request $request, $chapitreId)
    {
        $request->validate([
            'collaborator_id' => 'required|exists:users,id',
            'permission' => 'required|in:read,comment,edit'
        ]);

        $chapitre = Chapitre::findOrFail($chapitreId);

        if ($request->collaborator_id == Auth::id()) {
            return response()->json(['message' => 'Impossible de se partager le chapitre à soi-même'], 400);
        }

        $exists = Partage::where([
            'chapitre_id' => $chapitreId,
            'owner_id' => Auth::id(),
            'collaborator_id' => $request->collaborator_id
        ])->first();

        if ($exists) {
            return response()->json(['message' => 'Déjà collaborateur'], 200);
        }

        $partage = Partage::create([
            'chapitre_id' => $chapitreId,
            'owner_id' => Auth::id(),
            'collaborator_id' => $request->collaborator_id,
            'permission' => $request->permission,
            'status' => 'pending'
        ]);

        return response()->json(['message' => 'Collaborateur ajouté', 'data' => $partage], 201);
    }

    // Mise à jour des permissions
    public function updatePermission(Request $request, $id)
    {
        $request->validate([
            'permission' => 'required|in:read,comment,edit'
        ]);

        $partage = Partage::findOrFail($id);
        $partage->update(['permission' => $request->permission]);

        return response()->json(['message' => 'Permission mise à jour', 'data' => $partage]);
    }

    // Supprimer un collaborateur
    public function destroy($id)
    {
        $partage = Partage::findOrFail($id);

        if ($partage->owner_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $partage->delete();

        return response()->json(['message' => 'Collaborateur retiré']);
    }
}
