@extends('layouts.app')

@section('title', 'Modifier le Mémoire')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-6 min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 rounded-xl">

    <div class="mb-8 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">✏️ Modifier le Mémoire</h1>
        <a href="{{ route('memoires.index') }}"
           class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 font-semibold transition-all">
           ← Retour à la liste
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8">
        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                <strong>⚠️ Oups !</strong> Il y a des erreurs dans votre saisie :
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('memoires.update', $memoire->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="titre" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    🧾 Titre du Mémoire
                </label>
                <input type="text" id="titre" name="titre" value="{{ old('titre', $memoire->titre) }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white"
                       required>
            </div>

            <div>
                <label for="filiere" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    🎓 Filière
                </label>
                <input type="text" id="filiere" name="filiere" value="{{ old('filiere', $memoire->filiere) }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white"
                       required>
            </div>

            <div>
                <label for="date_soutenance" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    📅 Date de soutenance
                </label>
                <input type="date" id="date_soutenance" name="date_soutenance"
                       value="{{ old('date_soutenance', $memoire->date_soutenance ? \Carbon\Carbon::parse($memoire->date_soutenance)->format('Y-m-d') : '') }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white">
            </div>

            <div class="flex justify-end gap-4 mt-6">
                <a href="{{ route('memoires.show', $memoire->id) }}"
                   class="px-5 py-2 rounded-lg font-semibold bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                   ❌ Annuler
                </a>

                <button type="submit"
                        class="px-5 py-2 rounded-lg font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-md transition">
                    💾 Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
