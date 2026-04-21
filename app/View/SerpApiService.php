<?php

// app/Services/SerpApiService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SerpApiService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.serpapi.key');
        $this->baseUrl = 'https://serpapi.com/search';
    }

    public function searchScholar($query)
    {
        $response = Http::get($this->baseUrl, [
            'engine' => 'google_scholar',
            'q' => $query,
            'api_key' => $this->apiKey,
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }


}

