<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class NouvelleNotification extends Notification
{
    use Queueable;

    protected $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    // 🔹 On utilise le channel database
    public function via($notifiable)
    {
        return ['database'];
    }

    // 🔹 Ce qui sera stocké dans la table notifications
    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->message,
        ];
    }
}
