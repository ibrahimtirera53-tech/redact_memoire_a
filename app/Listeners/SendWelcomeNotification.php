<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Notifications\GenericNotification;
use App\Models\Suggestion;

class SendWelcomeNotification
{
    /**
     * Gérer l’événement de connexion.
     */
    public function handle(Login $event)
    {
        $user = $event->user;

        // 1. Notification motivante de bienvenue
        $user->notify(new GenericNotification(
            "👋 Bienvenue {$user->name}, prêt à avancer sur votre mémoire ?",
            "Restez motivé et explorez vos suggestions de lecture pour progresser chaque jour !"
        ));

        // 2. Récupérer le dernier mémoire ou thème par défaut
        $memoire = $user->memoire()->latest()->first();
        $theme = $memoire ? $memoire->titre : "Méthodologie générale";

        // Texte de la suggestion
        $suggestion_text = "Voici une lecture recommandée sur le thème : '{$theme}'. Cela peut vous aider à améliorer votre mémoire.";

        // 3. Sauvegarde de la suggestion en base
        Suggestion::create([
            'user_id' => $user->id,
            'subject' => $theme ?? "Sujet inconnu", // ⚡ important pour éviter l’erreur SQL
            'data' => json_encode([
                'results' => [
                    [
                        'title' => $theme,
                        'snippet' => $suggestion_text,
                        'url' => "#"
                    ]
                ]
            ], JSON_UNESCAPED_UNICODE),
            'visited' => false,
        ]);

        // 4. Notification supplémentaire pour motiver l’auto-évaluation
        $user->notify(new GenericNotification(
            "🎯 Auto-évaluation",
            "Testez vos connaissances méthodologiques avec le quiz "
        ));

        // 5. Rappel auto-évaluation 3 minutes après connexion
        $user->notify((new GenericNotification(
            "📌 Rappel",
            "N’oubliez pas de vous auto-évaluer et suivre vos progrès"
        ))->delay(now()->addMinutes(3)));
    }
}
