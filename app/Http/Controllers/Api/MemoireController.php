<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Memoire;
use Illuminate\Support\Facades\Auth;

class MemoireController extends Controller
{
    /**
     * Liste des mémoires de l'utilisateur connecté
     */
    public function index()
    {
        $memoires = Memoire::where('user_id', Auth::id())->get();
        return response()->json($memoires);
    }

    /**
     * Créer un mémoire
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
        ]);

        $memoire = Memoire::create([
            'user_id' => Auth::id(),
            'titre'   => $request->titre,
        ]);

        return response()->json($memoire, 201);
    }

    /**
     * Afficher un mémoire
     */
    public function show($id)
    {
        $memoire = Memoire::with('chapitres')->findOrFail($id);

        if ($memoire->user_id !== Auth::id()) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        return response()->json($memoire);
    }

    /**
     * Mettre à jour un mémoire
     */
    public function update(Request $request, $id)
    {
        $memoire = Memoire::findOrFail($id);

        if ($memoire->user_id !== Auth::id()) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $request->validate([
            'titre' => 'required|string|max:255',
        ]);

        $memoire->update([
            'titre' => $request->titre,
        ]);

        return response()->json($memoire);
    }

    /**
     * Supprimer un mémoire
     */
    public function destroy($id)
    {
        $memoire = Memoire::findOrFail($id);

        if ($memoire->user_id !== Auth::id()) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $memoire->delete();

        return response()->json(['message' => 'Mémoire supprimé avec succès']);
    }
}
