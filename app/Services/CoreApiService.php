<?php

// app/Services/CoreService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class CoreApiService
{
    protected $endpoint = 'https://api.core.ac.uk/v3/search/works';
    protected $token;

    public function __construct()
    {
        $this->token = env('CORE_API_KEY');
    }

    public function fetchArticles(string $query, int $limit = 10): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->get($this->endpoint, [
            'q' => $query,
            'limit' => $limit,
        ]);

        if (!$response->successful()) {
            throw new \Exception("Erreur CORE API: " . $response->status());
        }

        return $response->json();
    }
}
