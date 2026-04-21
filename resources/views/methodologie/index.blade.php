@extends('layouts.app')

@section('title', 'Créer votre mémoire')

@section('content')
<div class="max-w-3xl mx-auto mt-12 bg-white dark:bg-gray-800 shadow-md rounded-xl p-8">
    <h2 class="text-2xl font-bold text-center mb-6">Créer votre mémoire</h2>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ session('error') }}</div>
    @endif

    <form action="{{ route('memoire.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="titre" class="block font-semibold mb-2">Titre du mémoire</label>
            <input type="text" name="titre" id="titre" value="{{ old('titre') }}"
                   class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-indigo-200">
            @error('titre') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="filiere" class="block font-semibold mb-2">Filière</label>
            <input type="text" name="filiere" id="filiere" value="{{ old('filiere') }}"
                   class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-indigo-200">
            @error('filiere') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
            class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded hover:bg-indigo-700 w-full">
            Enregistrer et passer à la rédaction
        </button>
    </form>
</div>
@endsection
