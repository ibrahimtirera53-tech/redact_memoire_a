@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Recherche CORE</h2>

    <form method="GET" action="{{ route('core.search') }}">
        <div class="mb-3">
            <label for="q">Sujet :</label>
            <input type="text" name="q" id="q" class="form-control" value="{{ $query ?? '' }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>

    <hr>

    @if(isset($results['results']) && count($results['results']) > 0)
        @foreach($results['results'] as $item)
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $item['title'] ?? 'Titre inconnu' }}</h5>
                    <p class="card-text">{{ $item['description'] ?? 'Pas de résumé.' }}</p>
                    @if(isset($item['openAccessPdf']['url']))
                        <a href="{{ $item['openAccessPdf']['url'] }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            Lire le PDF
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <p>Aucun résultat trouvé pour cette recherche.</p>
    @endif
</div>
@endsection
