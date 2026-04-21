<?php

namespace App\Http\Controllers;

use App\Models\Chapitre;
use App\Models\Memoire;
use App\Models\Partage;
use App\Models\User;
use App\Models\Revision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChapitreController extends Controller
{
public function index($memoire_id)
{
    $userId = auth()->id();

    // 📁 MES chapitres
    $mesChapitres = Chapitre::where('memoire_id', $memoire_id)
        ->whereHas('memoire', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->orderBy('created_at', 'asc')
        ->get();

    // 📥 CHAPITRES PARTAGÉS
    $partages = Chapitre::where('memoire_id', $memoire_id)
        ->whereHas('partages', function ($q) use ($userId) {
            $q->where('receiver_id', $userId)
              ->where('status', 'accepted');
        })
        ->orderBy('created_at', 'asc')
        ->get();

    return response()->json([
        'mesChapitres' => $mesChapitres,
        'partages' => $partages
    ]);
}



        // Récupérer un chapitre spécifique
public function show(\App\Models\Chapitre $chapitre)
{
    return response()->json($chapitre);
}



    /**
     * ✏️ Créer un nouveau chapitre
     */
    public function store(Request $request, $memoire_id)
    {
        try {
            $memoire = Memoire::where('id', $memoire_id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $validated = $request->validate([
                'titre' => 'required|string|max:255',
                'contenu' => 'nullable|string',
            ]);

            $chapitre = Chapitre::create([
                'memoire_id' => $memoire->id,
                'user_id' => Auth::id(),
                'titre' => $validated['titre'],
                'contenu' => $validated['contenu'] ?? '',
            ]);

            return response()->json([
                'message' => 'Chapitre sauvegardé avec succès.',
                'chapitre' => $chapitre,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Impossible de sauvegarder le chapitre.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 🔄 Mettre à jour un chapitre existant
     */
    public function update(Request $request, $id)
    {
        $chapitre = Chapitre::findOrFail($id);

        $validated = $request->validate([
            'titre' => 'nullable|string|max:255',
            'contenu' => 'nullable|string'
        ]);

        // 🔥 CAS 1 : L'AUTEUR
        if ($chapitre->user_id === auth()->id()) {

            $chapitre->update($validated);

            return response()->json([
                'message' => 'Chapitre mis à jour'
            ]);
        }

        // 🔥 CAS 2 : COLLABORATEUR → créer une modification
        Revision::create([
            'chapitre_id' => $chapitre->id,
            'user_id' => auth()->id(),
            'contenu' => $validated['contenu'] ?? '',
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Modification envoyée pour validation'
        ]);

$partage = Partage::where('chapitre_id', $chapitre->id)
    ->where('receiver_id', auth()->id())
    ->where('permission', 'edit')
    ->where('status', 'accepted')
    ->first();

if (!$partage && $chapitre->user_id !== auth()->id()) {
    return response()->json(['message'=>'Non autorisé'],403);
}        
    }


    public function getVersions($id)
    {
        // Récupérer le chapitre
        $chapitre = Chapitre::findOrFail($id);

        // Récupérer ses versions
        $versions = $chapitre->versions; // si tu as une relation "versions" dans le modèle

        return response()->json($versions);
    }

    public function collaborateurs($chapitreId)
    {
        $chapitre = Chapitre::find($chapitreId);
        if (!$chapitre) {
            return response()->json([], 404);
        }

        // retourne tous les partages du chapitre
        $collabs = $chapitre->partages()
            ->with('receiver') // user receveur
            ->get();

        return response()->json($collabs);
    }


public function addCollaborateur(Request $request, Chapitre $chapitre)
{
    // 1️⃣ Validation des données envoyées
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'permission' => 'nullable|in:read,comment,edit',
    ]);

    // 2️⃣ Récupérer l'utilisateur à partir de l'email
    $user = User::where('email', $request->email)->first();

    // 3️⃣ Sécurité : seul le propriétaire du chapitre peut ajouter
    if ($chapitre->user_id !== auth()->id()) {
        return response()->json([
            'message' => 'Action non autorisée'
        ], 403);
    }

    // 4️⃣ Éviter les doublons
    $exists = Partage::where('chapitre_id', $chapitre->id)
        ->where('receiver_id', $user->id)
        ->exists();

    if ($exists) {
        return response()->json([
            'message' => 'Ce collaborateur est déjà ajouté'
        ], 409);
    }

    // 5️⃣ Créer le partage
    Partage::create([
        'chapitre_id' => $chapitre->id,
        'sender_id' => auth()->id(),      // ✅ obligatoire
        'receiver_id' => $user->id,       // ✅ obligatoire
        'permission' => $request->permission ?? 'read',
        'status' => 'pending',
    ]);

    return response()->json([
        'message' => 'Collaborateur ajouté avec succès'
    ], 201);
}



public function permission(Chapitre $chapitre)
{
    $user = auth()->user();

    if (!$user) {
        return response()->json(['message' => 'Non authentifié'], 401);
    }

    // Auteur du chapitre
    if ($chapitre->user_id === $user->id) {
        return response()->json([
            'permission' => 'edit'
        ]);
    }

    // Collaborateur
    $partage = Partage::where('chapitre_id', $chapitre->id)
        ->where('receiver_id', $user->id)
        ->where('status', 'accepted')
        ->first();

    if (!$partage) {
        return response()->json(['permission' => null], 403);
    }

    return response()->json([
        'permission' => $partage->permission
    ]);
}



public function loadPendingModifs(Chapitre $chapitre)
{
    $user = auth()->user();

    // Sécurité
    if (!$user) {
        return response()->json(['message' => 'Non authentifié'], 401);
    }

    // Vérifier si l'utilisateur est collaborateur EDIT
    $isEditor = $chapitre->partages()
        ->where('receiver_id', $user->id)
        ->where('permission', 'edit')
        ->where('status', 'accepted')
        ->exists();

    // Vérifier si propriétaire (adapter si besoin)
    $isOwner = $chapitre->user_id === $user->id;

    if (!$isEditor && !$isOwner) {
        return response()->json([
            'message' => 'Accès refusé'
        ], 403);
    }

    $modifs = $chapitre->revisions()    
        ->where('status', 'pending')
        ->with('user:id,name,email')
        ->latest()
        ->get();

    return response()->json($modifs);
}

// partager le chapitre
public function partagerChapitre(Request $request, Chapitre $chapitre)
{
    $request->validate([
        'collaborateurs' => 'required|array|min:1',
        'collaborateurs.*' => 'exists:users,id'
    ]);

    foreach ($request->collaborateurs as $userId) {
        Partage::updateOrCreate(
            [
                'chapitre_id' => $chapitre->id,
                'receiver_id' => $userId
            ],
            [
                'sender_id' => auth()->id(),
                'permission' => 'edit',
                'status' => 'accepted'
            ]
        );
    }

    return response()->json(['success' => true]);
}




}
