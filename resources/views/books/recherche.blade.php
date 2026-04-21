@extends('layouts.app')

@section('title', 'Recherche Documentaire - Module 3')

@section('content')
<div class="container py-5">

    <!-- Titre -->
    <h1 class="text-center text-primary mb-4">📚 Recherche Documentaire</h1>

    <!-- Formulaire -->
    <form method="GET" action="{{ route('recherche.documentaire') }}" class="mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label for="query" class="form-label fw-bold">Votre recherche :</label>
                <input type="text" name="query" id="query" class="form-control" value="{{ request('query') }}" placeholder="Ex : problématique, cadre théorique..." required>
            </div>

            <div class="col-md-4">
                <label for="moteur" class="form-label fw-bold">Choisir un moteur :</label>
                <select name="moteur" id="moteur" class="form-select" required>
                    <option value="semantic-scholar" {{ request('moteur') == 'semantic-scholar' ? 'selected' : '' }}>Semantic Scholar</option>
                    <option value="core" {{ request('moteur') == 'core' ? 'selected' : '' }}>CORE.ac.uk</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">🔍 Rechercher</button>
            </div>
        </div>
    </form>

    <!-- Suggestions -->
    <div class="mb-4">
        <h5 class="fw-bold">Suggestions rapides :</h5>
        @foreach(['plagiat', 'problématique', 'cadre théorique', 'revue de littérature'] as $suggestion)
            <a href="{{ route('recherche.documentaire', ['query' => $suggestion, 'moteur' => request('moteur', 'semantic-scholar')]) }}" class="badge bg-secondary me-2 mb-2 px-3 py-2 fs-6 text-decoration-none">
                {{ $suggestion }}
            </a>
        @endforeach
    </div>

    <!-- Résultats -->
    @isset($resultats)
        <div class="mt-5">
            <h4 class="fw-bold mb-3">📌 Résultats pour : <span class="text-success">{{ request('query') }}</span></h4>

            @forelse($resultats as $item)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item['titre'] }}</h5>
                        <h6 class="card-subtitle text-muted mb-2">{{ $item['auteur'] }}</h6>
                        <p class="card-text">{{ $item['resume'] }}</p>
                        <a href="{{ $item['lien'] }}" target="_blank" class="btn btn-outline-primary btn-sm">📥 Consulter</a>
                    </div>
                </div>
            @empty
                <div class="alert alert-warning">Aucun résultat trouvé sur {{ ucfirst(request('moteur')) }}.</div>
            @endforelse
        </div>
    @endisset

</div>
@endsection
