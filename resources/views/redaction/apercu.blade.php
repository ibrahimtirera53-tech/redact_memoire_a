@extends('layouts.app')

@section('title', 'Aperçu des chapitres')

@section('content')
<div class="container py-4">
    <h2 class="text-center mb-4">📘 Aperçu du Mémoire</h2>
    <h4 class="text-primary text-center">{{ $memoire->titre }}</h4>

    @foreach($chapitres as $chapitre)
        <div class="card my-4 shadow-sm">
            <div class="card-header bg-light">
                <strong>{{ $chapitre->titre }}</strong>
            </div>
            <div class="card-body">
                {!! $chapitre->contenu !!}
            </div>
        </div>
    @endforeach

    @if($chapitres->isEmpty())
        <p class="text-muted text-center">Aucun chapitre disponible.</p>
    @endif
</div>
@endsection
