@extends('layouts.app')

@section('title', 'Profil utilisateur')

@section('content')
<div class="container mt-5">
    <div class="card shadow p-4 border-0">
        <h2 class="mb-4 text-primary">👤 Mon profil</h2>

        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Nom :</strong> {{ $user->name }}</li>
            <li class="list-group-item"><strong>Email :</strong> {{ $user->email }}</li>
            <li class="list-group-item"><strong>Statut :</strong> {{ $user->statut ?? 'Non défini' }}</li>
            <li class="list-group-item"><strong>Date de création :</strong> {{ $user->created_at->format('d/m/Y') }}</li>
        </ul>

        <div class="mt-4">
            <a href="{{ url('/') }}" class="btn btn-outline-primary">🏠 Retour à l'accueil</a>
        </div>
    </div>
</div>
@endsection
