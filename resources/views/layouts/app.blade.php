<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Redact Mémoire')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        /* Fixer le HEADER */
        .dashboard-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: linear-gradient(90deg, #6f42c1, #0dcaf0);
            padding: 0.8rem 1.5rem;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
        }

        main {
            flex: 1;
            padding: 100px 15px 80px; /* espace sous le header + footer */
        }

        /* FOOTER FIXE */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #f1f1f1;
            padding: 15px 0;
            text-align: center;
            border-radius: 12px 12px 0 0;
            box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.05);
            z-index: 1000;
        }

        [data-theme="dark"] footer {
            background: #181818;
            color: #eaeaea;
        }

        /* Floating Message Button */
        .floating-message-btn {
            position: fixed;
            bottom: 100px;
            right: 24px;
            background: linear-gradient(135deg, #3490dc, #6574cd);
            color: #fff;
            border-radius: 50%;
            width: 64px;
            height: 64px;
            font-size: 1.5rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1050;
        }

        .floating-message-btn .badge {
            font-size: 0.75rem;
        }

        /* Bouton toggle dark/light */
        .theme-toggle {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.4rem;
            color: #fff;
        }
    </style>

    @livewireStyles
</head>

<body>
    <div id="app">

        <!-- HEADER FIXE -->
        @if (!Request::is('login'))
            <header class="dashboard-header">
                <div class="nav-links d-flex gap-3 align-items-center">
                    <a href="{{ route('redaction.index') }}" class="nav-link text-white fw-bold">REDACT_MEMOIRE</a>
                    <a href="{{ url('/') }}" class="nav-link text-white">ACCUEIL</a>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Bouton dark/light -->
                    <button id="themeToggle" class="theme-toggle" title="Changer de thème">🌙</button>

                    <!-- Profil si connecté -->
                    @auth
                        <div class="dropdown text-center">
                            <a href="#" class="d-flex flex-column align-items-center text-decoration-none"
                               id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ Auth::user()->profile_photo_url
                                    ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=6f42c1&color=fff&size=64' }}"
                                     alt="Avatar utilisateur" class="profile-circle-img">
                                <span class="profile-label">{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="profileDropdown">
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}">👤 Profil</a></li>
                                <li><a class="dropdown-item" href="{{ route('messages.index') }}">💬 Messagerie</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth

                    <!-- Si invité -->
                    @guest
                        <div class="d-flex gap-2">
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Connexion</a>
                            <a href="{{ route('register') }}" class="btn btn-warning btn-sm">Inscription</a>
                        </div>
                    @endguest
                </div>
            </header>
        @endif

        <!-- CONTENU -->
        <main class="container">
            @yield('content')
        </main>

        <!-- FOOTER FIXE -->
        <footer>
            <small>&copy; {{ date('Y') }}
                Les données saisies sont strictement confidentielles et utilisées exclusivement dans le cadre de votre suivi académique.
            </small>
        </footer>

        <!-- Bouton flottant messagerie -->
        @auth
            @php
                $unreadCount = \App\Models\Message::where('receiver_id', Auth::id())
                    ->where('is_read', false)
                    ->count();
            @endphp
            <a href="{{ route('messages.index') }}" class="floating-message-btn" title="Messagerie">
                💬
                @if($unreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $unreadCount }}
                    </span>
                @endif
            </a>
        @endauth

    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @livewireScripts
    @yield('scripts')

    <script>
        // Thème dark/light
        const htmlEl = document.documentElement;
        const toggleBtn = document.getElementById('themeToggle');
        const userPref = localStorage.getItem('theme');
        const systemPref = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';

        if (userPref) {
            htmlEl.setAttribute('data-theme', userPref);
            toggleBtn.textContent = userPref === 'dark' ? '☀️' : '🌙';
        } else {
            htmlEl.setAttribute('data-theme', systemPref);
            toggleBtn.textContent = systemPref === 'dark' ? '☀️' : '🌙';
        }

        toggleBtn.addEventListener('click', () => {
            let current = htmlEl.getAttribute('data-theme');
            let newTheme = current === 'light' ? 'dark' : 'light';
            htmlEl.setAttribute('data-theme', newTheme);
            toggleBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
            localStorage.setItem('theme', newTheme);
        });
    </script>
</body>
</html>
