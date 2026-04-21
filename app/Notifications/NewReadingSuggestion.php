<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\SuggestedReading;

class NewReadingSuggestion extends Notification
{
    use Queueable;

    protected $reading;

    public function __construct(SuggestedReading $reading)
    {
        $this->reading = $reading;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => $this->reading->title,
            'link' => $this->reading->link,
            'subject_id' => $this->reading->subject_id,
        ];
    }
}
