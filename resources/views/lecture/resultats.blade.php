 @extends('layouts.app')

@section('title', 'Résultats de recherche')

@section('content')
<div class="container py-5">
    <h3>📖 Résultats pour : <strong>{{ $query }}</strong> (moteur : {{ $moteur }})</h3>

    <!-- Bouton retour -->
    <div class="mt-4">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
            🔙 Retour
        </a>
    </div>

@if(isset($resultats['resultats']) && count($resultats['resultats']))
    @foreach ($resultats['resultats'] as $item)
        <div class="card my-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">{{ $item['titre'] ?? 'Sans titre' }}</h5>
                <p class="card-subtitle mb-2 text-muted">{{ $item['auteur'] ?? 'Auteur inconnu' }}</p>
                <p class="card-text">{{ $item['resume'] ?? 'Résumé non disponible' }}</p>
                <a href="{{ $item['lien'] ?? '#' }}" target="_blank" class="btn btn-outline-primary btn-sm">🔗 Voir le document</a>
            </div>
        </div>
    @endforeach
@endif



</div>
@endsection
