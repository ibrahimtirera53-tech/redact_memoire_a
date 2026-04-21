@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">

    {{-- Card principale --}}
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">

        {{-- Titre --}}
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">
            📘 Créer un nouveau mémoire
        </h1>

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        {{-- Erreurs --}}
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-xl">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulaire --}}
        <form action="{{ route('memoires.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Champ Titre --}}
            <div>
                <label class="block text-gray-700 font-medium mb-2">Titre du mémoire *</label>
                <input type="text" name="titre" value="{{ old('titre') }}"
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Ex : L'impact du numérique dans l'enseignement"
                       required>
            </div>

            {{-- Champ Filière --}}
            <div>
                <label class="block text-gray-700 font-medium mb-2">Filière *</label>
                <select name="filiere" required
                        class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Choisir une filière --</option>
                    <option value="Informatique" @selected(old('filiere')=='Informatique')>Informatique</option>
                    <option value="Gestion" @selected(old('filiere')=='Gestion')>Gestion</option>
                    <option value="Finance" @selected(old('filiere')=='Finance')>Finance</option>
                    <option value="Marketing" @selected(old('filiere')=='Marketing')>Marketing</option>
                    <option value="Droit" @selected(old('filiere')=='Droit')>Droit</option>
                    <option value="Médecine" @selected(old('filiere')=='Médecine')>Médecine</option>
                    <option value="Autre" @selected(old('filiere')=='Autre')>Autre</option>
                </select>
            </div>

            {{-- Bouton --}}
            <div class="text-center">
                <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold shadow-lg hover:bg-blue-700 transition">
                    ➕ Enregistrer le mémoire
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
