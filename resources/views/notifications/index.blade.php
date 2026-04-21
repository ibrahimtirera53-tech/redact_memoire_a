@extends('layouts.app')

@section('title', 'Notifications & Suggestions')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-100">

    <h1 class="text-4xl font-extrabold text-blue-700 mb-8 text-center">🔔 Notifications & Suggestions</h1>

    <div class="grid gap-8 md:grid-cols-2">

        <!-- Notifications -->
        <div class="bg-white rounded-xl p-6 shadow-md border border-blue-200">
            <h2 class="text-2xl font-bold mb-4">Vos notifications</h2>
            @if($notifications->count())
                <ul class="space-y-4">
                    @foreach($notifications as $notif)
                        <li class="flex justify-between items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                            <div>
                                @if(is_null($notif->read_at))
                                    <span class="text-xs font-bold text-red-500">Nouveau</span>
                                @endif
                                {{ $notif->data['message'] ?? 'Notification sans contenu' }}
                                <br>
                                <small class="text-gray-400">{{ $notif->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="flex gap-1">
                                @if(is_null($notif->read_at))
                                <form action="{{ route('notifications.markAsRead', $notif->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-success btn-sm">✔</button>
                                </form>
                                @endif
                                <form action="{{ route('notifications.destroy', $notif->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">🗑</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 flex justify-between">
                    <form action="{{ route('notifications.markAllAsRead') }}" method="POST">@csrf
                        <button class="btn btn-primary btn-sm">✅ Tout lire</button>
                    </form>
                    <form action="{{ route('notifications.clearAll') }}" method="POST">@csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">🗑 Tout supprimer</button>
                    </form>
                </div>
            @else
                <p class="text-gray-500">Aucune notification pour l’instant.</p>
            @endif
        </div>

        <!-- Suggestions -->
        <div class="bg-white rounded-xl p-6 shadow-md border border-purple-200">
            <h2 class="text-2xl font-bold mb-4">Suggestions de lecture 📚</h2>
            @forelse($suggestions as $suggestion)
                @php
                    $items = $suggestion->data['results'] ?? [];
                @endphp
                <div class="space-y-4">
                    @foreach($items as $item)
                        <a href="{{ route('suggestions.visit', $suggestion->id) }}"
                           class="block p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition relative">
                            @if(!$suggestion->visited)
                                <span class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">Nouveau</span>
                            @endif
                            <h4 class="font-bold text-gray-900">{{ $item['title'] ?? 'Titre indisponible' }}</h4>
                            <p class="text-gray-600">{{ \Illuminate\Support\Str::limit($item['snippet'] ?? 'Pas de résumé disponible', 100) }}</p>
                            <span class="text-sm text-purple-700 font-semibold">📖 Lire</span>
                        </a>
                    @endforeach
                </div>
            @empty
                <p class="text-gray-500">Aucune suggestion disponible pour le moment.</p>
            @endforelse
        </div>

    </div>
</div>
@endsection
