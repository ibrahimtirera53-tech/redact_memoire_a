<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class MessageEnvoye extends Notification
{
    use Queueable;

    protected $contenu;
    protected $expediteur;

    public function __construct($contenu, $expediteur)
    {
        $this->contenu = $contenu;
        $this->expediteur = $expediteur;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('📩 Nouveau message de ' . $this->expediteur->name)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Vous avez reçu un nouveau message depuis la plateforme.')
            ->line('**Contenu :**')
            ->line($this->contenu)
            ->action('Voir le message', url('/messages'))
            ->line('Merci d’utiliser notre application.');
    }
}
