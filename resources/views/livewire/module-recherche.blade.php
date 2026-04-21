@extends('layouts.app')

@section('content')
<div id="app" class="container py-4">
    <h1 class="text-xl font-bold mb-4">Éditeur de Texte - Module 3</h1>
    <tiptap-editor></tiptap-editor>
</div>
@endsection

@vite('resources/js/app.js')



<div class="p-4 bg-white rounded shadow">
    <div class="mb-4">
        <input type="text" wire:model.debounce.300ms="query" placeholder="Tapez un mot-clé..."
               class="w-full px-4 py-2 border rounded" />
        @if(strlen($query) > 2 && count($suggestions) > 0)
            <ul class="mt-2 bg-gray-100 rounded shadow">
                @foreach($suggestions as $suggestion)
                    <li wire:click="selectSuggestion('{{ $suggestion }}')"
                        class="px-4 py-2 hover:bg-gray-200 cursor-pointer">
                        {{ $suggestion }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <button wire:click="search"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Rechercher</button>

    <div class="mt-6">
        <h2 class="text-md font-semibold mb-2">Historique des recherches</h2>
        @forelse($searchHistory as $term)
            <span class="inline-flex items-center px-3 py-1 mr-2 mb-2 bg-gray-200 text-sm rounded-full">
                {{ $term }}
                <button wire:click="deleteSearch('{{ $term }}')" class="ml-2 text-red-500 hover:text-red-700">&times;</button>
            </span>
        @empty
            <p class="text-gray-500">Aucune recherche précédente.</p>
        @endforelse
    </div>
</div>
