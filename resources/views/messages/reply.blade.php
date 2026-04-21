@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Répondre à {{ $receiver->name }}</h2>

    <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="receiver_id" value="{{ $receiver->id }}">
        <input type="hidden" name="subject" value="Re: {{ $message->subject }}">

        <div class="mb-3">
            <label class="form-label">Sujet</label>
            <input type="text" class="form-control" value="Re: {{ $message->subject }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="body" class="form-control" rows="6" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Pièce jointe (facultatif)</label>
            <input type="file" name="attachment" class="form-control">
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_report" id="is_report">
            <label class="form-check-label" for="is_report">
                Ceci est un rapport d’avancement
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Envoyer la réponse</button>
        <a href="{{ route('messages.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection

