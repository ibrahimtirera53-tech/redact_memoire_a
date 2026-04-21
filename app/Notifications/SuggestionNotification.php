<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;



class SuggestionNotification extends Notification
{
    use Queueable;

    protected $suggestion;

    public function __construct($suggestion)
    {
        $this->suggestion = $suggestion;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message' => "Nouvelle suggestion sur le sujet : " . $this->suggestion['subject'],
            'results' => $this->suggestion['results'], // on envoie les résultats
        ];
    }

    
}
