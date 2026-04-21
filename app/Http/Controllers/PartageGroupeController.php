<?php
namespace App\Http\Controllers;

use App\Models\PartageGroupe;
use App\Models\User;
use Illuminate\Http\Request;

class PartageGroupeController extends Controller
{
    // Ajouter un collaborateur
    public function addCollaborator(Request $request)
    {
        $request->validate([
            'memoire_id' => 'required|integer',
            'collaborator_id' => 'required|integer'
        ]);

        $ownerId = auth()->id();

        $exists = PartageGroupe::where([
            'memoire_id' => $request->memoire_id,
            'owner_id' => $ownerId,
            'collaborator_id' => $request->collaborator_id,
        ])->first();

        if ($exists) {
            return response()->json(['message' => 'Déjà ajouté'], 200);
        }

        PartageGroupe::create([
            'memoire_id' => $request->memoire_id,
            'owner_id' => $ownerId,
            'collaborator_id' => $request->collaborator_id,
        ]);

        return response()->json(['message' => 'Collaborateur ajouté'], 201);
    }

    // Récupérer les collaborateurs déjà ajoutés
    public function listCollaborators($memoire_id)
    {
        $ownerId = auth()->id();

        $list = PartageGroupe::where([
            'memoire_id' => $memoire_id,
            'owner_id' => $ownerId
        ])
        ->with('collaborator') // relation vers User
        ->get();

        return response()->json($list);
    }
}
