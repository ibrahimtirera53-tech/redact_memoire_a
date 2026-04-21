@extends('layouts.app')

@section('title', 'Espace de Lecture')

@section('content')
<div class="max-w-7xl mx-auto py-14 px-6 min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-100">

    <!-- Bouton retour flottant -->
    <div class="fixed top-6 left-6 z-50">
        <a href="{{ url()->previous() }}"
           class="flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-md text-gray-700 font-medium rounded-full shadow-md hover:shadow-lg hover:bg-indigo-100 transition">
            🔙 Retour
        </a>
    </div>

    <!-- Titre principal -->
    <div class="book-header-card mb-16 text-center">
        <h1 class="text-5xl font-extrabold text-indigo-700 tracking-tight drop-shadow-lg">
            📚 Espace de Lecture
        </h1>
        <p class="text-gray-700 mt-3 text-lg">
            Découvrez nos cours méthodologiques et progressez chaque jour 🚀
        </p>
    </div>

    <!-- Liste des cours -->
    <div class="grid gap-14 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($courses as $i => $course)
            @php
                $gradients = [
                    'from-pink-400 to-rose-500',
                    'from-indigo-400 to-blue-500',
                    'from-emerald-400 to-teal-500',
                    'from-purple-400 to-fuchsia-500',
                    'from-orange-400 to-red-500',
                    'from-cyan-400 to-sky-500',
                ];
                $gradient = $gradients[$i % count($gradients)];
            @endphp

            <div class="book-section-card relative overflow-hidden group bg-white/90 backdrop-blur-md border-0">
                <!-- Accent décoratif -->
                <div class="absolute inset-0 bg-gradient-to-br {{ $gradient }} opacity-10 group-hover:opacity-20 transition rounded-2xl"></div>

                <!-- Icône flottante -->
                <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-gradient-to-br {{ $gradient }} text-white flex items-center justify-center text-2xl shadow-lg group-hover:scale-110 transition">
                    📘
                </div>

                <header class="mb-6 relative z-10">
                    <h2 class="text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition">
                        {{ $course->title }}
                    </h2>
                    <p class="text-gray-500 italic text-sm">
                        Publié {{ $course->created_at->diffForHumans() }}
                    </p>
                </header>

                <section class="prose prose-lg text-gray-700 leading-relaxed relative z-10">
                    {!! nl2br(e(Str::limit($course->description, 150))) !!}
                </section>

                <footer class="mt-6 relative z-10 flex justify-between items-center">
                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold text-indigo-700 bg-indigo-100 rounded-full">
                        📖 Cours
                    </span>
                    <a href="{{ route('courses.show', $course->slug) }}"
                       class="inline-flex items-center px-5 py-2 bg-gradient-to-r {{ $gradient }} text-white font-medium rounded-full shadow hover:opacity-90 transition">
                        🚀 Lire
                    </a>
                </footer>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-600 text-lg">
                Aucun cours disponible pour le moment. Revenez bientôt ✨
            </div>
        @endforelse
    </div>
</div>
@endsection

<style>
/* Carte titre principal */
.book-header-card {
    background: linear-gradient(135deg, #eef2ff, #e0f2fe);
    padding: 2.5rem;
    border-radius: 20px;
    box-shadow: 0 10px 24px rgba(59, 130, 246, 0.15);
}

/* Carte cours */
.book-section-card {
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.book-section-card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}
</style>
