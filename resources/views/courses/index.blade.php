<!DOCTYPE html>
<html lang="fr" class="scroll-smooth"
      x-data="{ darkMode: localStorage.getItem('theme') === 'dark', menuOpen: false }"
      x-bind:class="darkMode ? 'dark' : ''">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redact_Memoire</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>
<body class="bg-gradient-to-br from-gray-50 via-white to-blue-50
             dark:from-gray-900 dark:via-gray-800 dark:to-gray-900
             font-sans text-gray-800 dark:text-gray-100">

    <!-- Header -->
    <header class="bg-white/80 dark:bg-gray-800/80 backdrop-blur shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-extrabold text-blue-600 dark:text-blue-400 flex items-center gap-2">
                📘 <span>Redact_Memoire</span>
            </h1>

            <!-- Menu Desktop -->
            <nav class="hidden md:flex space-x-6 font-medium">
                <a href="/" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Accueil</a>
                <a href="/courses" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Cours</a>
                <a href="/books" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Livres</a>
                <a href="/quiz" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Quiz</a>
                <a href="{{ route('profile.show') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Mon Profil</a>
            </nav>

            <!-- Actions -->
            <div class="flex items-center gap-3">
                <button onclick="toggleDarkMode()"
                        class="p-2 rounded-full bg-gray-100 dark:bg-gray-700 hover:scale-110 transition"
                        id="darkModeToggle">
                    🌙
                </button>
                <button class="md:hidden p-2 rounded-lg bg-gray-100 dark:bg-gray-700"
                        @click="menuOpen = !menuOpen">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-6 w-6 text-gray-700 dark:text-gray-200"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!menuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="menuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div class="md:hidden" x-show="menuOpen" x-transition>
            <nav class="flex flex-col space-y-3 px-6 py-4 bg-white dark:bg-gray-800 shadow">
                <a href="/" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Accueil</a>
                <a href="/courses" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Cours</a>
                <a href="/books" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Livres</a>
                <a href="/quiz" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Quiz</a>
                <a href="{{ route('profile.show') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Mon Profil</a>
            </nav>
        </div>
    </header>

    <!-- Hero -->
    <section class="text-center py-20 px-6 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-b-3xl shadow-lg">
        <h2 class="text-4xl md:text-5xl font-extrabold">Bienvenue sur Redact_Memoire</h2>
        <p class="mt-4 text-lg text-blue-100 max-w-2xl mx-auto">Un espace moderne pour apprendre, pratiquer et réussir la rédaction de votre mémoire avec confiance.</p>
        <a href="/courses"
           class="mt-6 inline-block px-6 py-3 bg-white text-blue-700 font-semibold rounded-xl shadow hover:scale-105 transition">
            Commencer Maintenant
        </a>
    </section>

    <!-- Cards -->
    <main class="max-w-7xl mx-auto px-6 py-16">
        <div class="grid md:grid-cols-3 gap-10">
            <!-- Méthodologie -->
            <div class="group bg-white dark:bg-gray-800 p-8 rounded-2xl shadow border border-gray-100 dark:border-gray-700 transition transform hover:-translate-y-2 hover:shadow-2xl">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900 mb-6 group-hover:scale-110 transition">
                    📘
                </div>
                <h3 class="text-2xl font-bold text-blue-600 dark:text-blue-400">Méthodologie</h3>
                <p class="text-gray-600 dark:text-gray-300 mt-3">Apprenez à structurer efficacement votre mémoire.</p>
                <a href="{{ route('courses.methodologie') }}"
                   class="mt-5 inline-block px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-500 text-white rounded-lg font-medium hover:opacity-90">
                    Commencer
                </a>
            </div>

            <!-- Quiz -->
            <div class="group bg-white dark:bg-gray-800 p-8 rounded-2xl shadow border border-gray-100 dark:border-gray-700 transition transform hover:-translate-y-2 hover:shadow-2xl">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900 mb-6 group-hover:scale-110 transition">
                    🎓
                </div>
                <h3 class="text-2xl font-bold text-orange-500">Quiz Interactifs</h3>
                <p class="text-gray-600 dark:text-gray-300 mt-3">Testez vos connaissances après chaque cours.</p>
                <a href="{{ route('quiz.methodologie.start') }}"
                   class="mt-5 inline-block px-5 py-2.5 bg-orange-500 text-white rounded-lg font-medium hover:bg-orange-600">
                    Lancer
                </a>
            </div>

            <!-- Livres -->
            <div class="group bg-white dark:bg-gray-800 p-8 rounded-2xl shadow border border-gray-100 dark:border-gray-700 transition transform hover:-translate-y-2 hover:shadow-2xl">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-green-100 dark:bg-green-900 mb-6 group-hover:scale-110 transition">
                    📚
                </div>
                <h3 class="text-2xl font-bold text-green-600 dark:text-green-400">Livres & Guides</h3>
                <p class="text-gray-600 dark:text-gray-300 mt-3">Accédez à des ressources utiles pour compléter vos recherches.</p>
                <a href="{{ route('books.index') }}"
                   class="mt-5 inline-block px-5 py-2.5 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700">
                    Explorer
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-20 bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
        <p>&copy; {{ date('Y') }} <span class="font-semibold text-blue-600 dark:text-blue-400">Redact_Memoire</span> - Tous droits réservés</p>
        <div class="mt-4 space-x-4">
            <a href="/" class="hover:text-blue-600 dark:hover:text-blue-400">Accueil</a>
            <a href="/courses" class="hover:text-blue-600 dark:hover:text-blue-400">Cours</a>
            <a href="/contact" class="hover:text-blue-600 dark:hover:text-blue-400">Contact</a>
        </div>
    </footer>

    <!-- Dark Mode Script -->
    <script>
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            document.getElementById('darkModeToggle').innerHTML = isDark ? '☀️' : '🌙';
        }
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
            document.getElementById('darkModeToggle').innerHTML = '☀️';
        }
    </script>
</body>
</html>
