@extends('layouts.app')

@section('title', 'Recherche Scientifique - CORE')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">🔍 Recherche scientifique avec CORE.ac.uk</h2>

    <form action="{{ route('core.search') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Ex. intelligence artificielle" value="{{ $query ?? '' }}" required>
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </div>
    </form>

    @if(isset($results['error']))
        <div class="alert alert-danger">{{ $results['error'] }}</div>
    @endif

    @if(isset($results['results']) && count($results['results']) > 0)
        <h5 class="mb-3">Résultats pour : <em>{{ $query }}</em></h5>
        <ul class="list-group">
            @foreach($results['results'] as $item)
                <li class="list-group-item">
                    <strong>{{ $item['title'] ?? 'Sans titre' }}</strong><br>
                    <small>
                        {{ $item['authors'][0]['name'] ?? 'Auteur inconnu' }} |
                        {{ $item['publishedDate'] ?? 'Date inconnue' }}
                    </small><br>
                    @if(!empty($item['downloadUrl']))
                        <a href="{{ $item['downloadUrl'] }}" target="_blank">📥 Télécharger / Consulter</a>
                    @endif
                </li>
            @endforeach
        </ul>
    @elseif(isset($query))
        <p>Aucun résultat trouvé pour "<strong>{{ $query }}</strong>".</p>
    @endif
</div>
@endsection
