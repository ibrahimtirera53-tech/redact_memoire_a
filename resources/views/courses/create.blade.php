@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <h1 class="text-2xl font-bold text-blue-700 mb-6">➕ Ajouter un Nouveau Cours</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-white p-6 rounded-xl shadow-md border">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700">Titre du cours</label>
            <input type="text" name="title" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Ex: Guide de rédaction">
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Brève description du cours..."></textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Type de fichier</label>
            <select name="type" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">-- Choisir un type --</option>
                <option value="pdf">PDF 📄</option>
                <option value="video">Vidéo 🎥</option>
            </select>
            @error('type')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Fichier</label>
            <input type="file" name="file" accept=".pdf,.mp4" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            @error('file')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">💾 Enregistrer le cours</button>
            <a href="{{ route('courses.methodologie') }}" class="ml-4 text-blue-600 hover:underline">← Retour à la liste</a>
        </div>
    </form>
</div>
@endsection
