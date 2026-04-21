@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Fil de discussion avec {{ $message->sender_id == auth()->id() ? $message->receiver->name : $message->sender->name }}</h3>

    <div class="mb-4 border rounded p-3 bg-light">
        @foreach ($thread as $msg)
            <div class="mb-3 p-2 {{ $msg->sender_id == auth()->id() ? 'bg-primary text-white' : 'bg-white text-dark border' }}">
                <div class="fw-bold">
                    {{ $msg->sender->name }} — <small>{{ $msg->created_at->format('d/m/Y H:i') }}</small>
                </div>
                <div>{{ $msg->body }}</div>

                @if ($msg->attachment)
                    <div>
                        📎
                        <a href="{{ asset('storage/' . $msg->attachment) }}"
                           target="_blank"
                           class="text-decoration-underline {{ $msg->sender_id == auth()->id() ? 'text-light' : '' }}">
                            Voir la pièce jointe
                        </a>
                    </div>
                @endif

                @if ($msg->is_report)
                    <div class="mt-1"><span class="badge bg-warning text-dark">Rapport d’avancement</span></div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- Formulaire de réponse --}}
    <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="receiver_id" value="{{ $message->sender_id == auth()->id() ? $message->receiver_id : $message->sender_id }}">
        <input type="hidden" name="subject" value="Re: {{ $message->subject }}">

        <div class="mb-3">
            <textarea name="body" class="form-control" rows="4" placeholder="Votre message..." required></textarea>
        </div>

        <div class="mb-3">
            <label>Pièce jointe (facultatif)</label>
            <input type="file" name="attachment" class="form-control">
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_report" id="is_report">
            <label class="form-check-label" for="is_report">
                Ceci est un rapport d’avancement
            </label>
        </div>

        <button class="btn btn-primary" type="submit">Envoyer</button>
    </form>
</div>
@endsection
