@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">Définir un sujet de mémoire</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('subjects.store') }}">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Titre du sujet</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="keywords" class="form-label">Mots-clés (séparés par des virgules)</label>
            <input type="text" name="keywords" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer le sujet</button>
    </form>
</div>
@endsection
