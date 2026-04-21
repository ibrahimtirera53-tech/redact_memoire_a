@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Profil</h1>

    @if ($user)
        <div class="card">
            <div class="card-body">
                <h5>{{ $user->name }}</h5>
                <p>Email : {{ $user->email }}</p>
                <p>Rôle : {{ ucfirst($user->role) }}</p>
            </div>
        </div>
    @else
        <p class="text-danger">Aucun utilisateur connecté. Veuillez vous connecter pour voir votre profil.</p>
    @endif
</div>
@endsection
