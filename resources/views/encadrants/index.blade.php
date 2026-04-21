@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des Encadrants</h2>

    @foreach($encadrants as $encadrant)
        <div class="card mb-3 p-3">
            <h4>{{ $encadrant->user->name }} ({{ $encadrant->specialite }})</h4>
            <p>Département : {{ $encadrant->departement }}</p>

            <h5>Étudiants encadrés :</h5>
            <ul>
                @forelse($encadrant->etudiants as $etudiant)
                    <li>{{ $etudiant->user->name }} - {{ $etudiant->filiere }} ({{ $etudiant->niveau }})</li>
                @empty
                    <li>Aucun étudiant assigné</li>
                @endforelse
            </ul>
        </div>
    @endforeach
</div>
@endsection
