@extends('layouts.app')

@section('title', 'Accueil - Redact Mémoire')

@section('content')
<div class="container py-5">

    <!-- Message de bienvenue -->
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5"> Bienvenue {{ Auth::user()->name }} !</h1>
        <p class="lead text-muted">Votre compagnon numérique pour réussir la rédaction de votre mémoire, étape par étape.</p>
    </div>

    <!-- Bloc central (Streak / Badges / Notifications) -->
    <section class="stats-section mx-auto mb-5 p-4">
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="stat-box">
                    <i class="fas fa-fire"></i> STREAK<br>
                    <span class="stat-number">{{ auth()->user()->streak ?? 0 }}</span>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-box">
                    <i class="fas fa-medal"></i> VOS BADGES
                </div>
            </div>
            <div class="col-md-4 mb-3">
    <div class="stat-box text-start position-relative">
        <h6 class="fw-bold d-flex align-items-center">
            <i class="fas fa-bell me-2"></i> Notifications

            <!-- Compteur des non-lus -->
            @php
                $unreadCount = auth()->user()->unreadNotifications->count();
            @endphp
            @if($unreadCount > 0)
                <span class="badge bg-danger ms-2 rounded-pill">
                    {{ $unreadCount }}
                </span>
            @endif
        </h6>

        <!-- On affiche uniquement la dernière notification -->
        <ul class="list-unstyled mb-2">
            @forelse(auth()->user()->notifications()->latest()->take(1)->get() as $notif)
                <li class="small border-bottom py-2">
                    {{ $notif->data['message'] }}
                    <br>
                    <small class="text-light">{{ $notif->created_at->diffForHumans() }}</small>
                </li>
            @empty
                <li class="text-muted small">Aucune notification</li>
            @endforelse
        </ul>

        <div class="mt-2 text-end">
            <a href="{{ route('notifications.index') }}" class="small fw-bold text-warning">
                ➡ Voir toutes
            </a>
        </div>
    </div>
</div>

        </div>
    </section>

    <!-- Modules -->
    <section class="modules-section text-center">
        <h2 class="fw-bold mb-4">Modules de formation</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <a href="{{ route('courses.index') }}" class="module-card pink">
                    <div class="module-content">
                        <h5 class="fw-bold">Introduction</h5>
                        <p>Posez les bases solides de votre travail.</p>
                        <div class="module-icon-box">
                            <i data-lucide="book-open"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('books.index') }}" class="module-card cyan">
                    <div class="module-content">
                        <h5 class="fw-bold">Recherche documentaire</h5>
                        <p>Exploitez des sources académiques fiables.</p>
                        <div class="module-icon-box">
                            <i data-lucide="search"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('module3.index') }}" class="module-card purple">
                    <div class="module-content">
                        <h5 class="fw-bold">Rédaction académique</h5>
                        <p>Rédigez avec rigueur et clarté.</p>
                        <div class="module-icon-box">
                            <i data-lucide="edit-3"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('quiz.methodologie.start') }}" class="module-card yellow">
                    <div class="module-content">
                        <h5 class="fw-bold">Quiz & Auto-évaluation</h5>
                        <p>Testez vos connaissances interactives.</p>
                        <div class="module-icon-box">
                            <i data-lucide="help-circle"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

</div>
@endsection

<style>
/* Bloc central */
.stats-section {
    max-width: 1000px;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    border-radius: 20px;
    color: white;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}
.stat-box {
    background: rgba(255, 255, 255, 0.1);
    padding: 20px;
    border-radius: 15px;
    font-weight: 600;
    min-height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}
.stat-number {
    font-size: 1.8rem;
    margin-top: 5px;
}

/* Modules */
.module-card {
    display: block;
    border-radius: 20px;
    color: #fff;
    text-decoration: none;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
    padding: 25px;
    position: relative;
}
.module-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.25);
}
.module-content h5 {
    margin-bottom: 12px;
    font-size: 1.2rem;
}
.module-content p {
    font-size: 0.95rem;
    margin-bottom: 50px;
}
.module-icon-box {
    position: absolute;
    bottom: 15px;
    right: 15px;
    background: rgba(255,255,255,0.2);
    color: #fff;
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: inset 0 2px 6px rgba(0,0,0,0.15);
    transition: transform 0.3s ease, background 0.3s ease;
}
.module-icon-box:hover {
    transform: scale(1.2) rotate(10deg);
    background: rgba(255,255,255,0.4);
}

/* Couleurs modules */
.module-card.pink { background: #d63384; }
.module-card.cyan { background: #0dcaf0; }
.module-card.purple { background: #6f42c1; }
.module-card.yellow { background: #ffc107; }

/* Responsive */
@media (max-width: 768px) {
    .module-content p { margin-bottom: 40px; font-size: 0.9rem; }
    .stat-box { min-height: 100px; padding: 15px; }
    .module-icon-box { width: 60px; height: 60px; font-size: 1.7rem; }
}
</style>

<!-- Lucide Icons CDN -->
<script src="https://cdn.jsdelivr.net/npm/lucide/dist/lucide.min.js"></script>
<script>
    lucide.replace(); // Transforme tous les <i data-lucide="..."> en SVG
</script>
