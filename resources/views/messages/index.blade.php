@extends('layouts.app')

@section('title', 'Boîte de Réception')

@section('content')
<div class="container py-5">

    <!-- En-tête avec bouton "Nouveau Message" -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0 text-3xl fw-bold text-primary">📥 Boîte de Réception</h2>
        <a href="{{ route('messages.create') }}"
           class="btn btn-gradient px-4 py-2 d-flex align-items-center gap-2">
            ✉️ Nouveau message
        </a>
    </div>

    @if($messages->isEmpty())
        <div class="alert alert-info text-center">Aucun message reçu pour le moment.</div>
    @else
        <div class="row g-4">
            @foreach($messages as $message)
                <div class="col-md-6">
                    <a href="{{ route('messages.show', $message) }}"
                       class="message-card shadow-sm d-block p-4 rounded text-decoration-none text-dark border-start border-4 border-primary bg-white hover-shadow">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0">{{ $message->subject }}</h5>
                            <small class="text-muted">{{ $message->created_at->format('d/m/Y H:i') }}</small>
                        </div>

                        <p class="mb-1 text-muted">
                            ✉️ de <strong>{{ $message->sender->name }}</strong>
                        </p>

                        @if($message->is_report)
                            <span class="badge bg-info text-dark">📊 Rapport d’avancement</span>
                        @endif
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection


<style>
.message-card {
    transition: all 0.2s ease-in-out;
    background: #fff;
    border-radius: 12px;
}

.message-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    background-color: #f9f9ff;
}

/* Bouton stylé */
.btn-gradient {
    background: linear-gradient(90deg, #2563eb, #4f46e5);
    color: #fff !important;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s ease-in-out;
}
.btn-gradient:hover {
    opacity: 0.9;
    transform: scale(1.05);
}
</style>
