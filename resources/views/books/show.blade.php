@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4 bg-white rounded-lg shadow-md">
    <h1 class="text-3xl font-bold text-orange-500 mb-4">{{ $book->title }}</h1>

    <p class="text-gray-700 mb-6">{{ $book->description }}</p>

    @if ($book->pdf_path)
        <iframe src="{{ asset('storage/' . $book->pdf_path) }}" class="w-full h-[600px]" frameborder="0"></iframe>
    @else
        <p class="text-sm text-gray-500">Aucun document PDF associé à ce livre.</p>
    @endif
</div>
@endsection
