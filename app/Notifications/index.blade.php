@foreach (auth()->user()->unreadNotifications as $notification)
    <div>
        <a href="{{ $notification->data['url'] }}">
            📩 Nouveau message de {{ $notification->data['sender'] }} :
            {{ $notification->data['subject'] }}
        </a>
    </div>
@endforeach
