<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Version;
use App\Models\Chapitre;

class VersionController extends Controller
{
    /**
     * 🧾 Récupérer toutes les versions d’un chapitre.
     */
    public function index($chapitre_id)
    {
        $versions = Version::where('chapitre_id', $chapitre_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($versions);
    }

    /**
     * 👁️ Afficher une version spécifique.
     */
    public function show($chapitre_id, $version_id)
    {
        $version = Version::where('chapitre_id', $chapitre_id)
            ->findOrFail($version_id);

        return response()->json($version);
    }

    /**
     * ♻️ Restaurer une version (remplace le contenu du chapitre).
     */
    public function restore($chapitre_id, $version_id)
    {
        $version = Version::where('chapitre_id', $chapitre_id)
            ->findOrFail($version_id);

        $chapitre = Chapitre::findOrFail($chapitre_id);

        $chapitre->update([
            'titre' => $version->titre,
            'contenu' => $version->contenu,
        ]);

        // Créer une nouvelle version pour garder la trace de la restauration
        Version::create([
            'chapitre_id' => $chapitre->id,
            'titre' => $version->titre,
            'contenu' => $version->contenu,
        ]);

        return response()->json([
            'message' => 'Version restaurée avec succès',
            'chapitre' => $chapitre,
        ]);
    }

    /**
     * 🗑️ Supprimer une version (facultatif).
     */
    public function destroy($chapitre_id, $version_id)
    {
        $version = Version::where('chapitre_id', $chapitre_id)
            ->findOrFail($version_id);

        $version->delete();

        return response()->json(['message' => 'Version supprimée avec succès']);
    }
}
