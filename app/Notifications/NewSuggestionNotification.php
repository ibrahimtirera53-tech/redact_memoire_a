<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Suggestion;

class NewSuggestionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $suggestion;

    /**
     * Créer une nouvelle notification de suggestion.
     */
    public function __construct(Suggestion $suggestion)
    {
        $this->suggestion = $suggestion;
    }

    /**
     * Canaux de notification.
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Données stockées en base.
     */
    public function toDatabase($notifiable)
    {
        return [
            'title' => "📚 Nouvelle suggestion de lecture",
            'message' => "Une nouvelle suggestion est disponible sur le thème : **" . $this->suggestion->subject . "**",
            'suggestion_id' => $this->suggestion->id,
        ];
    }
}
