<!-- resources/views/emails/new_message.blade.php -->
<p>Vous avez reçu un nouveau message de {{ $message->sender->name }} :</p>

<h3>{{ $message->subject }}</h3>
<p>{{ $message->body }}</p>

<p>Connectez-vous à votre espace pour répondre.</p>
