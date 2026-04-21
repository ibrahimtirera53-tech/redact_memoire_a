<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Memoire;
use App\Models\Chapitre;
use App\Models\Version;

class ChapitreController extends Controller
{
    /**
     * ✅ Liste les chapitres d’un mémoire
     */
    public function index($memoire_id)
    {
        $chapitres = Chapitre::where('memoire_id', $memoire_id)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json(['chapitres' => $chapitres]);
    }

    /**
     * ✅ Affiche un chapitre précis
     */
    public function show($chapitre_id)
    {
        $chapitre = Chapitre::findOrFail($chapitre_id);
        return response()->json($chapitre);
    }

    /**
     * ✅ Crée un nouveau chapitre
     */
    public function store(Request $request, $memoire_id)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'nullable|string',
        ]);

        $memoire = Memoire::findOrFail($memoire_id);

        $chapitre = Chapitre::create([
            'memoire_id' => $memoire->id,
            'titre' => $validated['titre'],
            'contenu' => $validated['contenu'] ?? '',
        ]);

        // Enregistrer la première version
        Version::create([
            'chapitre_id' => $chapitre->id,
            'titre' => $chapitre->titre,
            'contenu' => $chapitre->contenu,
        ]);

        return response()->json([
            'message' => 'Chapitre créé avec succès',
            'chapitre' => $chapitre
        ], 201);
    }

    /**
     * ✅ Met à jour un chapitre
     */
    public function update(Request $request, $chapitre_id)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'nullable|string',
        ]);

        $chapitre = Chapitre::findOrFail($chapitre_id);
        $chapitre->update($validated);

        // Enregistre une nouvelle version à chaque modification
        Version::create([
            'chapitre_id' => $chapitre->id,
            'titre' => $chapitre->titre,
            'contenu' => $chapitre->contenu,
        ]);

        return response()->json([
            'message' => 'Chapitre mis à jour avec succès',
            'chapitre' => $chapitre
        ]);
    }

    /**
     * ✅ Supprime un chapitre
     */
    public function destroy($chapitre_id)
    {
        $chapitre = Chapitre::findOrFail($chapitre_id);
        $chapitre->delete();

        return response()->json(['message' => 'Chapitre supprimé avec succès']);
    }

    /**
     * ✅ Fournit des modèles prédéfinis de chapitres
     */
    public function templates()
    {
        $templates = [
            ['id' => 1, 'titre' => 'Introduction', 'contenu_par_defaut' => '<p>Présentez le contexte et la problématique de votre mémoire.</p>'],
            ['id' => 2, 'titre' => 'Cadre théorique', 'contenu_par_defaut' => '<p>Décrivez les fondements théoriques et les références utilisées.</p>'],
            ['id' => 3, 'titre' => 'Méthodologie', 'contenu_par_defaut' => '<p>Expliquez la méthode de recherche et les outils employés.</p>'],
            ['id' => 4, 'titre' => 'Analyse et résultats', 'contenu_par_defaut' => '<p>Présentez vos résultats et leur interprétation.</p>'],
            ['id' => 5, 'titre' => 'Conclusion', 'contenu_par_defaut' => '<p>Résumez les résultats et proposez des pistes futures.</p>'],
        ];

        return response()->json($templates);
    }
}
