<?php

namespace App\Services;

use App\Models\SuggestedReading;
use App\Models\Subject;
use App\Notifications\NewReadingSuggestion;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReadingSuggestionService
{
    protected string $coreApiKey;

    public function __construct()
    {
        $this->coreApiKey = env('CORE_API_KEY');
    }

    /**
     * Génère des suggestions via l'API CORE pour un sujet donné.
     */
    public function generateSuggestionsFor(Subject $subject): void
    {
        $query = trim($subject->title . ' ' . $subject->keywords);

        try {
            $response = Http::withToken($this->coreApiKey)
                ->get('https://api.core.ac.uk/v3/search/works', [
                    'q'     => $query,
                    'limit' => 10
                ]);

            if (!$response->successful()) {
                Log::error('Erreur API CORE : ' . $response->body());
                return;
            }

            $results = $response->json();

            collect($results['results'] ?? [])
                ->take(5)
                ->each(function ($item) use ($subject) {
                    try {
                        $title = $item['title'] ?? null;
                        $url = $item['openAccessPdf']['url'] ?? null;

                        if (!$title || !$url) {
                            return;
                        }

                        // Éviter les doublons
                        if (SuggestedReading::where('subject_id', $subject->id)->where('link', $url)->exists()) {
                            return;
                        }

                        $reading = SuggestedReading::create([
                            'user_id'    => $subject->user_id,
                            'subject_id' => $subject->id,
                            'title'      => $title,
                            'link'       => $url,
                            'snippet'    => $item['description'] ?? null,
                        ]);

                        $subject->user->notify(new NewReadingSuggestion($reading));

                    } catch (\Throwable $e) {
                        Log::error('Erreur lors de l’enregistrement d’une suggestion CORE : ' . $e->getMessage());
                    }
                });

        } catch (\Exception $e) {
            Log::error('Exception CORE API : ' . $e->getMessage());
        }
    }
}
