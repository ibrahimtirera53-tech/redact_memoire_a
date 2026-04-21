<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SoutenanceReminderNotification extends Notification
{
    use Queueable;

    protected $date;

    public function __construct($date)
    {
        $this->date = $date;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "📅 Rappel : Votre soutenance est prévue le " . $this->date . ". Préparez-vous avec rigueur !",
        ];
    }
}
