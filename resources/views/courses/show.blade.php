@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-2">{{ $course->title }}</h1>
    <p class="text-gray-600 mb-4">{{ $course->description }}</p>

    @php
        $fileUrl = asset('storage/' . $course->file_path);
    @endphp

    @if($course->type === 'pdf')
        <iframe src="{{ $fileUrl }}" width="100%" height="600px" class="rounded border"></iframe>
    @elseif($course->type === 'video')
        <video controls width="100%" height="400" class="rounded border">
            <source src="{{ $fileUrl }}" type="video/mp4">
            Votre navigateur ne supporte pas la lecture vidéo.
        </video>
    @else
        <p class="text-red-500">Type de cours inconnu.</p>
    @endif

    <div class="mt-4">
        <a href="{{ $fileUrl }}" target="_blank" class="text-blue-600 hover:underline">
            📥 Télécharger ou ouvrir en plein écran
        </a>
    </div>
</div>
@endsection
