<?php
// app/Http/Controllers/Api/AgentRechercheController.php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AgentRechercheController extends Controller
{
    public function recherche(Request $request)
    {
        $query = $request->input('query');
        $moteur = $request->input('moteur');

        $resultats = [];

        $traduction = $this->traduireEnAnglais($query);

        if ($moteur === 'semantic-scholar') {
            $resultats = $this->rechercheSemanticScholar($traduction);

            if (empty($resultats)) {
                Log::debug("✅ Fallback vers CORE.ac.uk");
                $resultats = $this->rechercheCore($query);
            }
        }

        return response()->json(['resultats' => $resultats]);
    }

    private function traduireEnAnglais($texte)
    {
        try {
            $response = Http::post('https://libretranslate.de/translate', [
                'q' => $texte,
                'source' => 'fr',
                'target' => 'en',
                'format' => 'text'
            ]);

            if ($response->successful()) {
                return $response->json()['translatedText'];
            }
        } catch (\Exception $e) {
            Log::error('Erreur de traduction : ' . $e->getMessage());
        }

        return $texte;
    }

    private function rechercheSemanticScholar($query)
    {
        try {
            $response = Http::withHeaders([
                'x-api-key' => 'VDqq1ld4lS8QcikilecEQ4duJN20pNp14MNg9Uzn'
            ])->timeout(10)->get('https://api.semanticscholar.org/graph/v1/paper/search', [
                'query' => $query,
                'limit' => 10,
                'fields' => 'title,authors,url,abstract'
            ]);

            if ($response->successful()) {
                $data = $response->json();

                return collect($data['data'] ?? [])->map(function ($item) {
                    return [
                        'titre' => $item['title'] ?? 'Sans titre',
                        'auteur' => isset($item['authors'][0]) ? $item['authors'][0]['name'] : 'Auteur inconnu',
                        'resume' => $item['abstract'] ?? 'Aucun résumé disponible.',
                        'lien' => $item['url'] ?? '#',
                    ];
                })->toArray();
            }
        } catch (\Exception $e) {
            Log::error('Erreur Semantic Scholar : ' . $e->getMessage());
        }

        return [];
    }

    private function rechercheCore($query)
    {
        try {
            $response = Http::get('https://core.ac.uk:443/api-v2/articles/search/' . urlencode($query), [
                'apiKey' => config('services.core.api_key'),
                'page' => 1,
                'pageSize' => 10
            ]);

            if ($response->successful()) {
                $data = $response->json();

                return collect($data['data'] ?? [])->map(function ($item) {
                    return [
                        'titre' => $item['title'] ?? 'Sans titre',
                        'auteur' => $item['authors'][0] ?? 'Auteur inconnu',
                        'resume' => $item['description'] ?? 'Aucun résumé disponible.',
                        'lien' => $item['downloadUrl'] ?? $item['fullTextLink'] ?? '#',
                    ];
                })->toArray();
            }
        } catch (\Exception $e) {
            Log::error('Erreur CORE : ' . $e->getMessage());
        }

        return [];
    }
     public  function recherchetext($query,$moteur)
    {


        $resultats = [];

        $traduction = $this->traduireEnAnglais($query);

        if ($moteur === 'semantic-scholar') {
            $resultats = $this->rechercheSemanticScholar($traduction);

            if (empty($resultats)) {
                Log::debug("✅ Fallback vers CORE.ac.uk");
                $resultats = $this->rechercheCore($query);
            }
        }

        return response()->json(['resultats' => $resultats]);
    }
}
