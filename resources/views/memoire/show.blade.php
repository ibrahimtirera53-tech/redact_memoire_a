@extends('layouts.app')

@section('title', 'Détails du Mémoire')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-6 min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 rounded-xl">

    <div class="mb-8 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">📘 Détails du Mémoire</h1>
        <a href="{{ route('memoires.index') }}"
           class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 font-semibold transition-all">
           ← Retour à la liste
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">{{ $memoire->titre }}</h2>

        <div class="space-y-3 text-gray-700 dark:text-gray-300">
            <p><strong>Filière :</strong> {{ $memoire->filiere }}</p>
            <p><strong>Date de soutenance :</strong>
                {{ $memoire->date_soutenance ? \Carbon\Carbon::parse($memoire->date_soutenance)->format('d/m/Y') : 'Non définie' }}
            </p>
            <p><strong>Auteur :</strong> {{ $memoire->user->name ?? 'Inconnu' }}</p>
            <p><strong>Date de création :</strong> {{ $memoire->created_at->format('d/m/Y à H:i') }}</p>
            <p><strong>Dernière mise à jour :</strong> {{ $memoire->updated_at->format('d/m/Y à H:i') }}</p>
        </div>

        <div class="flex justify-end gap-4 mt-8">
            <a href="{{ route('redaction.index', ['memoire' => $memoire->id]) }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg font-semibold shadow-md transition">
               ✍️ Rédiger
            </a>

            <a href="{{ route('memoires.edit', $memoire->id) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg font-semibold shadow-md transition">
               ✏️ Modifier
            </a>

            <form action="{{ route('memoires.destroy', $memoire->id) }}" method="POST"
                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce mémoire ?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-semibold shadow-md transition">
                    🗑️ Supprimer
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
