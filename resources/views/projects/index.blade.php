@extends('layouts.app') {{-- ou ton layout personnalisé --}}

@section('content')
<div class="container">
    <h2>Mes projets</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($projects->isEmpty())
        <p>Vous n’avez encore aucun projet.</p>
    @else
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Date de début</th>
                    <th>Date de fin</th>
                    <th>Jours restants</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($projects as $project)
                    <tr>
                        <td>{{ $project->titre }}</td>
                        <td>{{ \Carbon\Carbon::parse($project->date_debut)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($project->date_fin)->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $joursRestants = \Carbon\Carbon::now()->diffInDays($project->date_fin, false);
                            @endphp
                            @if ($joursRestants >= 0)
                                {{ $joursRestants }} jour(s)
                            @else
                                <span class="text-danger">Terminé</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-primary">Modifier</a>
                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce projet ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('projects.create') }}" class="btn btn-success">Créer un nouveau projet</a>
</div>
@endsection
