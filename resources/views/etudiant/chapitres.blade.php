@extends('layouts.app')

@section('title', 'Mes chapitres')

@section('content')
<div class="container">
    <h3 class="mb-4">📝 Mon mémoire : <strong>{{ $memoire->titre }}</strong></h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('etudiant.chapitres.pdf') }}" class="btn btn-outline-danger me-2">📄 Exporter PDF</a>
        <a href="{{ route('etudiant.chapitres.word') }}" class="btn btn-outline-primary">📘 Exporter Word</a>
    </div>

    <div class="accordion" id="chapitreAccordion">
        @foreach($chapitres as $chapitre)
            <div class="accordion-item mb-2">
                <h2 class="accordion-header" id="heading{{ $chapitre->id }}">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $chapitre->id }}">
                        {{ $chapitre->titre }}
                    </button>
                </h2>
                <div id="collapse{{ $chapitre->id }}" class="accordion-collapse collapse" data-bs-parent="#chapitreAccordion">
                    <div class="accordion-body">
                        <form method="POST" action="{{ route('etudiant.chapitres.update') }}">
                            @csrf
                            <input type="hidden" name="chapitre_id" value="{{ $chapitre->id }}">
                            <textarea name="contenu" rows="6" class="form-control mb-3">{{ $chapitre->contenu }}</textarea>
                            <button type="submit" class="btn btn-success">💾 Sauvegarder</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
