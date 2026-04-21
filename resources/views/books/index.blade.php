@extends('layouts.app')

@section('title', 'Recherche Académique')

@section('content')
<div class="container py-5">

    <!-- Titre principal -->
    <div class="text-center mb-5">
        <h1 class="fw-bold display-4 text-gradient">🔍 Recherche Académique</h1>
        <p class="lead text-muted">Explorez des ressources fiables pour enrichir votre mémoire</p>
    </div>

    <!-- Barre de recherche -->
    <form id="searchForm" method="GET" class="mb-4 text-center">
        <div class="input-group input-group-lg shadow-lg rounded-pill overflow-hidden d-inline-flex w-75 glass-input">
            <input type="text" id="searchInput" name="query"
                   class="form-control border-0 ps-4 py-3 bg-transparent"
                   placeholder="Ex : cadre théorique, problématique, etc..."
                   value="{{ request('query') }}">
            <button type="button" class="btn btn-gradient px-4 d-flex align-items-center">
                <i class="bi bi-search me-2 fs-5"></i> Rechercher
            </button>
        </div>

        <!-- Note anti-plagiat -->
        <div class="mt-4">
            <div class="alert glass-badge shadow-sm d-inline-block px-4 py-3">
                ⚠️ <strong>Astuce :</strong> Formulez vos recherches de manière originale et évitez le plagiat.<br>
                <small>Citez toujours vos sources pour garantir la valeur académique de votre mémoire.</small>
            </div>
        </div>
    </form>

    <!-- Suggestions rapides -->
    <div class="mb-5 text-center">
        <h5 class="fw-bold mb-3 text-dark">✨ Suggestions rapides :</h5>
        @foreach (['plagiat', 'problématique', 'cadre théorique', 'revue de littérature'] as $suggestion)
            <span class="badge suggestion px-4 py-3 fs-6 me-2 mb-2 shadow-sm rounded-pill">
                {{ $suggestion }}
            </span>
        @endforeach
    </div>

    <!-- Bouton moteur principal -->
    <div class="text-center mb-5">
        <div id="scholarLink" class="engine-btn bg-gradient-primary text-white shadow-lg p-4 rounded-4 d-inline-block">
            <i class="bi bi-journal-text display-4 mb-3"></i>
            <h5 class="fw-bold">Semantic Scholar</h5>
            <p class="small opacity-75">Articles scientifiques via Semantic Scholar API.</p>
        </div>
    </div>

    <!-- Historique -->
    @if (session('search_history') && count(session('search_history')))
    <div class="mt-5">
        <h5 class="fw-bold mb-3">🕘 Historique des recherches :</h5>
        <ul class="list-group list-group-flush">
            @foreach (session('search_history', []) as $historyItem)
                <li class="list-group-item shadow-sm rounded mb-2">
                    🔹 {{ $historyItem }}
                </li>
            @endforeach
        </ul>
    </div>
    @endif
</div>

<!-- Script -->
<script>
    const engines = {
        'semantic-scholar': '/lecture/semantic-scholar?query=',
        'eric': '/lecture/eric?query=',
        'base': '/lecture/base?query=',
        'wolfram': '/lecture/wolfram?query='
    };

    function goToEngine(engineKey) {
        const query = document.getElementById('searchInput').value.trim();
        if (!query) {
            alert("Veuillez entrer un mot clé");
            return;
        }
        window.location.href = engines[engineKey] + encodeURIComponent(query);
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('scholarLink').addEventListener('click', () => goToEngine('semantic-scholar'));
        document.querySelectorAll('.suggestion').forEach(btn => {
            btn.addEventListener('click', () => {
                const value = btn.textContent.trim();
                document.getElementById('searchInput').value = value;
            });
            btn.addEventListener('mouseover', () => btn.style.transform = 'scale(1.05)');
            btn.addEventListener('mouseout', () => btn.style.transform = 'scale(1)');
        });
    });
</script>

<!-- Styles -->
<style>
    /* Dégradé de titre */
    .text-gradient {
        background: linear-gradient(45deg, #2575fc, #6a11cb);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Bouton dégradé */
    .btn-gradient {
        background: linear-gradient(45deg, #4facfe, #00f2fe);
        border: none;
        color: white;
        font-weight: 500;
        transition: 0.3s;
    }
    .btn-gradient:hover {
        background: linear-gradient(45deg, #43e97b, #38f9d7);
        transform: scale(1.05);
    }

    /* Effet glass */
    .glass-input {
        background: rgba(255,255,255,0.6);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.4);
    }
    .glass-badge {
        background: rgba(246, 211, 101, 0.2);
        backdrop-filter: blur(8px);
        border-radius: 15px;
        color: #5a3e36;
    }

    /* Suggestions */
    .suggestion {
        background: linear-gradient(45deg, #4facfe, #00f2fe);
        color: white;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.3s;
    }
    .suggestion:hover {
        transform: scale(1.08);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    /* Bouton moteur */
    .engine-btn {
        cursor: pointer;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .engine-btn:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 15px 25px rgba(0,0,0,0.25);
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
    }
</style>
@endsection
