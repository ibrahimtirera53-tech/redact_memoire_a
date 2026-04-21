@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-4 text-center">Quiz Méthodologie — Série {{ $serie }} (Question {{ $page }}/10)</h2>

    <form method="POST" action="{{ route('quiz.methodologie.valider') }}">
        @csrf
        <input type="hidden" name="serie" value="{{ $serie }}">
        <input type="hidden" name="page" value="{{ $page }}">
        <input type="hidden" name="question_id" value="{{ $question->id }}">

        <p class="font-semibold mb-4">{{ $question->texte }}</p>

        @foreach (json_decode($question->choix, true) as $key => $option)
            <label class="block mb-2 p-2 border rounded hover:bg-gray-100 cursor-pointer">
                <input type="radio" name="reponse" value="{{ $key }}" required class="mr-2">
                {{ $key }}. {{ $option }}
            </label>
        @endforeach

        <div class="mt-6 text-center">
            <button type="submit" class="btn btn-success px-6 py-2">
                {{ $page < 10 ? 'Question Suivante' : ($serie < 5 ? 'Série Suivante' : 'Terminer') }}
            </button>
        </div>
    </form>

    <div class="mt-4 text-center">
        <a href="{{ route('quiz.methodologie.resultat') }}" class="text-red-600 underline">⏹️ Arrêter ici et voir les résultats</a>
    </div>
</div>
@endsection




