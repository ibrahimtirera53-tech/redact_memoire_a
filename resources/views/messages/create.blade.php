@extends('layouts.app')

@section('title', 'Nouveau Message')

@section('content')
<div class="container-fluid d-flex justify-content-center align-items-center" style="min-height: 95vh;">
    <div class="card shadow-lg w-100 px-4 py-5" style="max-width: 1000px;">
        <div class="card-body">

            <h2 class="text-center fw-bold text-primary mb-5" style="font-size: 2.5rem;">
                ✉️ Nouveau Message
            </h2>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Destinataire & Sujet -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="receiver_id" class="form-label">👤 Destinataire :</label>
                        <select name="receiver_id" class="form-select shadow-sm" required>
                            <option disabled selected>Choisissez un destinataire</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="subject" class="form-label">📝 Sujet :</label>
                        <input type="text" name="subject" class="form-control shadow-sm" required placeholder="Sujet du message">
                    </div>
                </div>

                <!-- Corps du message -->
                <div class="mb-4">
                    <label for="body" class="form-label">💬 Message :</label>
                    <textarea name="body" class="form-control shadow-sm" rows="8" required placeholder="Tapez votre message ici..."></textarea>
                </div>

                <!-- Pièce jointe -->
                <div class="mb-3">
                    <label for="attachment" class="form-label">📎 Ajouter une pièce jointe :</label>
                    <input type="file" name="attachment" class="form-control">
                </div>

                <!-- Rapport d'avancement -->
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="is_report" id="is_report">
                    <label class="form-check-label" for="is_report">
                        📌 Cocher si c'est un rapport d’avancement
                    </label>
                </div>

                <!-- Bouton envoyer -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg px-5 py-2 shadow-sm" style="font-weight: bold;">
                        🚀 Envoyer le message
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<style>
    select, input[type="text"], textarea {
        transition: all 0.3s ease-in-out;
    }

    select:focus, input:focus, textarea:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
    }

    textarea {
        resize: vertical;
        min-height: 200px;
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
    }

    @media (max-width: 768px) {
        h2 {
            font-size: 1.8rem;
        }
    }
</style>
@endsection
