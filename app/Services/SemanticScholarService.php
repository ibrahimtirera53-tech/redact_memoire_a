<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SemanticScholarService
{
    /**
     * Recherche de papiers via l'API Semantic Scholar
     *
     * @param string $query
     * @param int $limit
     * @return array|null
     */
    public function rechercher($query, $limit = 5)
    {
        $url = 'https://api.semanticscholar.org/graph/v1/paper/search';

        $response = Http::acceptJson()->get($url, [
            'query' => $query,
            'limit' => $limit,
            'fields' => 'title,authors,url,year,abstract'
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }
}
