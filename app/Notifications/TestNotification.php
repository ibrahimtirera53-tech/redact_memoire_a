<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TestNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via($notifiable)
    {
        // On utilise uniquement la base de données (pas d’email)
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message' => 'Ceci est une notification de test 🎉',
        ];
    }
}
