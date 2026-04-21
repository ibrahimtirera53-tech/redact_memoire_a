@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">📊 Dashboard Manager</h2>

    <div class="row g-4">
        <!-- Utilisateurs enregistrés -->
        <div class="col-md-3">
            <div class="card text-white bg-primary h-100 shadow">
                <div class="card-body">
                    <h5 class="card-title">Utilisateurs enregistrés</h5>
                    <p class="card-text display-4">{{ $userCount }}</p>
                    <small class="text-white-50">Nombre total d'utilisateurs</small>
                </div>
            </div>
        </div>

        <!-- Managers -->
        <div class="col-md-3">
            <div class="card text-white bg-success h-100 shadow">
                <div class="card-body">
                    <h5 class="card-title">Managers</h5>
                    <p class="card-text display-4">{{ $managerCount }}</p>
                    <small class="text-white-50">Nombre total de managers</small>
                </div>
            </div>
        </div>

        <!-- Étudiants -->
        <div class="col-md-3">
            <div class="card text-white bg-info h-100 shadow">
                <div class="card-body">
                    <h5 class="card-title">Étudiants</h5>
                    <p class="card-text display-4">{{ $etudiantCount ?? 0 }}</p>
                    <small class="text-white-50">Nombre total d'étudiants</small>
                </div>
            </div>
        </div>

        <!-- Encadreurs -->
        <div class="col-md-3">
            <div class="card text-white bg-warning h-100 shadow">
                <div class="card-body">
                    <h5 class="card-title">Encadreurs</h5>
                    <p class="card-text display-4">{{ $encadreurCount ?? 0 }}</p>
                    <small class="text-white-50">Nombre total d'encadreurs</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Actions -->
    <div class="mt-5">
        <h4>Actions rapides</h4>
        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
                👥 Gérer les utilisateurs
            </a>

        </div>
    </div>

    <!-- Section Statistiques supplémentaires -->
    <div class="mt-5">
        <h4>Statistiques supplémentaires</h4>
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Nombre de mémoires créés
                <span class="badge bg-primary rounded-pill">{{ $memoireCount ?? 0 }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Nombre de chapitres rédigés
                <span class="badge bg-success rounded-pill">{{ $chapitreCount ?? 0 }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Étudiants avec soutenance proche
                <span class="badge bg-danger rounded-pill">{{ $soutenancesProchesCount ?? 0 }}</span>
            </li>
        </ul>
    </div>
</div>
@endsection

