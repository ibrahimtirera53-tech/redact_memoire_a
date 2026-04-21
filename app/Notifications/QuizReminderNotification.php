<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuizReminderNotification extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "🎯 Astuce : Testez vos connaissances avec le quiz méthodologie !",
            'url' => route('quiz.index') // 🔹 lien direct vers ton quiz
        ];
    }
}
