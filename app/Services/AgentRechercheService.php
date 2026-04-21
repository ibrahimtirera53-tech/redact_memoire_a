<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AgentRechercheService
{
    public function rechercher($query, $moteur)
    {
        switch ($moteur) {
            case 'semantic-scholar':
                return $this->rechercheSemanticScholar($query);

            default:
                return [
                    'moteur' => $moteur,
                    'query' => $query,
                    'resultats' => [],
                ];
        }
    }

    protected function rechercheSemanticScholar($query)
    {
        $response = Http::get("https://api.semanticscholar.org/graph/v1/paper/search", [
            'query' => $query,
            'limit' => 5,
            'fields' => 'title,authors,year,url'
        ]);

        if ($response->successful()) {
            return [
                'moteur' => 'semantic-scholar',
                'query' => $query,
                'resultats' => $response->json()['data'] ?? [],
            ];
        }

        return [
            'moteur' => 'semantic-scholar',
            'query' => $query,
            'resultats' => [],
        ];
    }
}
