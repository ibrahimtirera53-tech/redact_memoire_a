@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">

    {{-- Card principale --}}
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">

        {{-- Titre --}}
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">
            🔗 Partager le chapitre : {{ $chapitre->titre }}
        </h1>

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        {{-- Erreurs --}}
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-xl">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulaire de partage --}}
        <form action="{{ route('chapitres.share', $chapitre->id) }}" method="POST" class="space-y-4">
            @csrf

            {{-- Sélecteur destinataire --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Destinataire *</label>
                <select name="receiver_id" required
                        class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Choisir un utilisateur --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Permission --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Permission *</label>
                <select name="permission" required
                        class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Choisir --</option>
                    <option value="read">Lecture</option>
                    <option value="edit">Édition</option>
                </select>
            </div>

            {{-- Bouton --}}
            <div class="text-center">
                <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold shadow-lg hover:bg-blue-700 transition">
                    ➕ Partager
                </button>
            </div>
        </form>

        {{-- Partages reçus --}}
        <h2 class="text-2xl font-semibold text-gray-700 mt-10 mb-4">Partages reçus</h2>
        <table class="w-full border-collapse shadow-md">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-3 text-left">Chapitre</th>
                    <th class="p-3 text-left">Expéditeur</th>
                    <th class="p-3 text-left">Permission</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($receivedShares as $share)
                    <tr class="border-t">
                        <td class="p-3">{{ $share->chapitre->titre }}</td>
                        <td class="p-3">{{ $share->sender->name }}</td>
                        <td class="p-3 capitalize">{{ $share->permission }}</td>
                        <td class="p-3 capitalize">{{ $share->status }}</td>
                        <td class="p-3 space-x-2">
                            @if($share->status == 'pending')
                                <form action="{{ route('partages.accept', $share->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600">Accepter</button>
                                </form>
                                <form action="{{ route('partages.reject', $share->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Refuser</button>
                                </form>
                            @else
                                <span class="text-gray-500">Aucune action</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-3 text-center text-gray-500">Aucun partage reçu</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>
@endsection
