@extends('layouts.app')

@section('content')

<div class="container py-5">
    <div class="quiz-container mx-auto bg-white rounded shadow p-5 position-relative">

        <!-- En-tête Quiz -->
        <h2 class="text-center mb-4 fw-bold text-primary fs-3">
            🧠 Quiz Méthodologie — Série {{ $serie }} ({{ $page }}/10)
        </h2>

        <!-- Barre de progression -->
        <div class="progress mb-4" style="height: 20px;">
            <div class="progress-bar progress-bar-striped bg-success" role="progressbar"
                 style="width: {{ $page * 10 }}%;" aria-valuenow="{{ $page * 10 }}"
                 aria-valuemin="0" aria-valuemax="100">
                {{ $page * 10 }}%
            </div>
        </div>

        <!-- Question -->
        <form method="POST" action="{{ route('quiz.methodologie.valider') }}">
            @csrf
            <input type="hidden" name="serie" value="{{ $serie }}">
            <input type="hidden" name="page" value="{{ $page }}">
            <input type="hidden" name="question_id" value="{{ $question['name'] }}">

            <p class="question-text mb-4 fs-5 fw-semibold">
                {{ $question['text'] }}
            </p>

            <!-- Choix multiples stylisés -->
            <div class="row g-3">
                @foreach ($question['options'] as $key => $option)
                    <div class="col-md-6">
                        <label class="quiz-option card h-100 shadow-sm p-3 d-flex align-items-center cursor-pointer hover-effect">
                            <input type="radio" name="reponse" value="{{ $key }}" required class="form-check-input me-2">
                            <div>
                                <strong>{{ $key }}.</strong> {{ $option }}
                            </div>
                        </label>
                    </div>
                @endforeach
            </div>

            <!-- Bouton de validation -->
            <div class="text-center mt-5">
                <button type="submit" class="btn btn-lg btn-primary px-5 py-2 shadow">
                    @if ($page < 10)
                        ➡️ Question Suivante
                    @elseif ($serie < 5)
                        📘 Série Suivante
                    @else
                        ✅ Terminer
                    @endif
                </button>
            </div>
        </form>

        <!-- Option d’arrêt -->
        <div class="mt-4 text-center">
            <a href="{{ route('quiz.resultat') }}" class="text-danger text-decoration-underline">
                ⏹️ Arrêter ici et voir les résultats
            </a>
        </div>
    </div>
</div>

@endsection

<style>
.quiz-container {
    max-width: 720px;
    background-color: #fefefe;
    border-radius: 12px;
    box-shadow: 0 12px 20px rgba(0,0,0,0.06);
    animation: fadeIn 0.6s ease-in-out;
}

.question-text {
    color: #333;
}

.quiz-option {
    border: 2px solid transparent;
    border-radius: 10px;
    transition: all 0.3s ease;
    background-color: #f8f9fa;
    cursor: pointer;
}

.quiz-option:hover {
    border-color: #0d6efd;
    background-color: #eaf1ff;
    transform: scale(1.02);
}

.quiz-option input[type="radio"] {
    margin-right: 10px;
    transform: scale(1.3);
}

.hover-effect:hover {
    box-shadow: 0 0 10px rgba(13, 110, 253, 0.2);
}

.progress-bar {
    font-weight: bold;
    font-size: 14px;
    text-align: center;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
