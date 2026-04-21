@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="result-container mx-auto bg-white rounded shadow p-5" style="max-width: 700px;">

        <!-- Titre -->
        <h2 class="text-center text-success fw-bold mb-4">🎉 Résultat du Quiz</h2>

        <!-- Résumé des scores -->
        <div class="summary-box mb-4 p-4 bg-light rounded shadow-sm text-center">
            <p class="fs-5 mb-2">📋 <strong>Questions répondues :</strong> {{ $total }}</p>
            <p class="fs-5 mb-2 text-danger">❌ <strong>Nombre de fautes :</strong> {{ $faute_count }}</p>

            @php
                $score = round((($total - $faute_count) / max($total,1)) * 100);
                $badge = $score >= 90 ? '🏅 Excellent !' : ($score >= 70 ? '🎯 Bien joué !' : '📘 Peut mieux faire');
                $badgeClass = $score >= 90 ? 'bg-success' : ($score >= 70 ? 'bg-primary' : 'bg-warning');
            @endphp

            <div class="mt-3">
                <span class="badge {{ $badgeClass }} text-white fs-6 px-4 py-2 shadow">
                    {{ $badge }} — Score : {{ $score }}%
                </span>
            </div>
        </div>

        <!-- Liste des fautes -->
        @if ($faute_count > 0)
            <h4 class="text-danger fw-bold mb-3">❗ Questions incorrectes :</h4>
            <ul class="list-group mb-4">
                @foreach ($fautes as $faute)
                    <li class="list-group-item">
                        <strong>❓ Question :</strong> {{ $faute['question'] }}<br>
                        <strong>🧍 Votre réponse :</strong> {{ $faute['votre_reponse'] }}<br>
                        <strong>✅ Bonne réponse :</strong> {{ $faute['bonne_reponse'] }}
                    </li>
                @endforeach
            </ul>
        @else
            <div class="alert alert-success text-center fs-5 fw-semibold">
                ✅ Félicitations ! Toutes vos réponses sont correctes. Vous maîtrisez parfaitement cette série.
            </div>
        @endif

        <!-- Rejouer -->
        <div class="text-center mt-4">
            <a href="{{ route('quiz.methodologie.start') }}" class="btn btn-lg btn-primary px-5 py-2 shadow">
                🔁 Recommencer le quiz
            </a>
        </div>
    </div>
</div>
@endsection

<style>
.result-container {
    animation: fadeIn 0.6s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
