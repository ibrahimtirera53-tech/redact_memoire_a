<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use NotificationChannels\WebPush\WebPushMessage;

class MotivationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $contenu;

    public function __construct($contenu)
    {
        $this->contenu = $contenu;
    }

    public function via($notifiable)
    {
        return ['database', 'mail', 'webpush'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('💡 Motivation quotidienne')
            ->line($this->contenu);
    }

    public function toArray($notifiable)
    {
        return ['message' => $this->contenu];
    }

    public function toWebPush($notifiable, $notification)
    {
        return (new WebPushMessage)
            ->title('💡 Motivation quotidienne')
            ->icon('/images/motivation-icon.png')
            ->body($this->contenu)
            ->action('Voir mes tâches', url('/taches'));
    }
}
