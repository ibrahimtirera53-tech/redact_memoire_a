<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Http;
use App\Models\Suggestion;
use App\Notifications\NewSuggestionNotification;
use App\Notifications\GenericNotification;

class SendSuggestionAfterLogin
{
    /**
     * Gérer l’événement de connexion.
     */
    public function handle(Login $event)
    {
        $user = $event->user;

        // 🔹 Récupérer le thème du mémoire (ou utiliser une valeur par défaut)
        $subject = $user->memoire_subject ?? "Méthodologie de recherche";

        $apiKey = env('CORE_API_KEY');

        // 🔹 Appel API CORE pour récupérer des suggestions de lecture
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$apiKey}",
            'Content-Type' => 'application/json'
        ])->get('https://api.core.ac.uk/v3/search/works', [
            'q' => $subject,
            'limit' => 5
        ]);

        // 🔹 Gestion des résultats ou fallback si l’API échoue
        if (!$response->successful()) {
            $items = [
                [
                    'title' => 'Introduction à la méthodologie scientifique',
                    'link' => '#',
                    'snippet' => 'Un guide pratique pour rédiger un mémoire pas à pas.'
                ]
            ];
        } else {
            $results = $response->json();
            $items = [];

            foreach ($results['results'] ?? [] as $result) {
                $items[] = [
                    'title' => $result['title'] ?? 'Titre inconnu',
                    'link' => $result['urls'][0] ?? '#',
                    'snippet' => $result['abstract'] ?? 'Aucun résumé disponible.',
                ];
            }
        }

        // 🔹 Sauvegarde en base (visited = 0 par défaut, subject obligatoire)
        $suggestion = Suggestion::create([
            'user_id' => $user->id,
            'subject' => $subject ?? "Sujet inconnu",
            'data' => json_encode(['results' => $items], JSON_UNESCAPED_UNICODE),
            'visited' => 0,
        ]);

        // 🔹 Envoi d’une notification de suggestion de lecture
        $user->notify(new NewSuggestionNotification($suggestion));

        // 🔹 Notification motivation : rappel de la soutenance
        $dateSoutenance = $user->soutenance_date ?? null;
        if ($dateSoutenance) {
            $user->notify(new GenericNotification(
                "⏳ Rappel de soutenance",
                "Votre soutenance est prévue le **" . $dateSoutenance . "**. Continuez vos efforts pour être bien préparé 💪."
            ));
        }

        // 🔹 Notification motivation : auto-évaluation (immédiate)
        $user->notify(new GenericNotification(
            "🎯 Auto-évaluation",
            "Testez vos connaissances méthodologiques en essayant le quiz dès maintenant"
        ));

        // 🔹 Notification motivation : rappel auto-évaluation (3 minutes après connexion)
        $user->notify(
            (new GenericNotification(
                "📌 Rappel",
                "N’oubliez pas de vous auto-évaluer et de suivre vos progrès"
            ))->delay(now()->addMinutes(3))
        );
    }
}
