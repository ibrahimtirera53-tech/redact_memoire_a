@extends('layouts.encadrant')

@section('content')

<div class="container py-4">

    <!-- En-tête notifications -->
    @php
        $unreadCount = \App\Models\Message::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();
    @endphp
    <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary position-relative mb-4">
        💬 Notifications
        @if ($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $unreadCount }}
            </span>
        @endif
    </a>

    <!-- Tableau de bord étudiants -->
    <h3 class="mb-4">📚 Étudiants encadrés</h3>
    <div class="row g-4">

        @forelse($etudiants as $etudiant)
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $etudiant->user->name }}</h5>
                        <p class="card-text mb-1"><strong>Filière:</strong> {{ $etudiant->filiere ?? '-' }}</p>
                        <p class="card-text mb-1"><strong>Promotion:</strong> {{ $etudiant->promotion ?? '-' }}</p>
                        <p class="card-text mb-1"><strong>Thème mémoire:</strong> {{ $etudiant->theme ?? '-' }}</p>

                        <!-- Barre de progression fictive pour les modules -->
                        @php
                            $progress = $etudiant->modules_valides ?? 0; // nombre de modules validés
                            $total = 5; // nombre total de modules
                            $percent = $total ? intval($progress / $total * 100) : 0;
                        @endphp
                        <div class="progress mb-2">
                            <div class="progress-bar" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                {{ $percent }}%
                            </div>
                        </div>
                        <p class="small mb-2">{{ $progress }} modules validés sur {{ $total }}</p>

                        <a href="{{ route('etudiants.show', $etudiant->id) }}" class="btn btn-primary btn-sm">Voir les détails</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Aucun étudiant encadré pour le moment.</div>
            </div>
        @endforelse

    </div>
</div>

<!-- Bouton flottant messagerie -->
<a href="{{ route('messages.create') }}" class="floating-message-btn position-fixed d-flex align-items-center justify-content-center shadow rounded-circle bg-dark"
   style="bottom: 30px; right: 30px; width: 60px; height: 60px;" title="Messagerie">
    <svg xmlns="http://www.w3.org/2000/svg" class="text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="28" height="28">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8c-4.418 0-8-3.582-8-8s3.582-8 8-8 8 3.582 8 8a7.966 7.966 0 01-2.344 5.657L21 21l-4.343-1.657A7.966 7.966 0 0113 20z" />
    </svg>
</a>

@endsection

@section('styles')
<style>
    .card-title {
        font-weight: 600;
        font-size: 1.1rem;
    }
    .progress {
        height: 20px;
    }
    .progress-bar {
        font-size: 0.8rem;
        line-height: 20px;
    }
</style>
@endsection
