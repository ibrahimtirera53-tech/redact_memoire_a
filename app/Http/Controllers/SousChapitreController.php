<?php

namespace App\Http\Controllers;

use App\Models\SousChapitre;
use Illuminate\Http\Request;

class SousChapitreController extends Controller
{
    public function index($chapitreId)
    {
        return SousChapitre::where('chapitre_id', $chapitreId)->orderBy('created_at', 'asc')->get();
    }

    public function store(Request $request, $chapitreId)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
        ]);

        $sousChapitre = SousChapitre::create([
            'chapitre_id' => $chapitreId,
            'titre' => $validated['titre'],
            'contenu' => '',
        ]);

        return response()->json($sousChapitre, 201);
    }

    public function update(Request $request, $id)
    {
        $sousChapitre = SousChapitre::findOrFail($id);
        $sousChapitre->update($request->only(['titre', 'contenu']));
        return response()->json($sousChapitre);
    }
}
