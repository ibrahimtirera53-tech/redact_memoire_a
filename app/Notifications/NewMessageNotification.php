<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $message;

    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    // Canaux de notification : email + base de données
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    // Contenu de l'email
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Nouveau message reçu')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Vous avez reçu un message de ' . $this->message->sender->name . '.')
            ->line('Sujet : ' . $this->message->subject)
            ->action('Lire le message', url('/messages/' . $this->message->id))
            ->line('Merci pour votre collaboration.');
    }

    // Contenu de la notification dans la base de données
    public function toDatabase($notifiable)
   {
    return [
        'message_id' => $this->message->id,
        'sender' => $this->message->sender->name,
        'subject' => $this->message->subject,
        'url' => route('messages.show', $this->message->id),
    ];
   }

}
