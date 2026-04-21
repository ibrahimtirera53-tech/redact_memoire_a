@extends('layouts.app')

@section('title', 'Rédaction du Mémoire')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-6 min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-100 dark:from-gray-900 dark:to-gray-800 transition">

    <!-- En-tête -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-indigo-700 dark:text-indigo-300">
            ✍️ Rédaction du mémoire : {{ $memoire->titre }}
        </h1>
        <div class="text-gray-600 dark:text-gray-300">
            Filière : <span class="font-semibold">{{ $memoire->filiere }}</span>
        </div>
    </div>

    <!-- Structure prédéfinie -->
    <div class="grid grid-cols-12 gap-6">
        <!-- Barre latérale : sections -->
        <aside class="col-span-3 bg-white dark:bg-gray-900 p-4 rounded-2xl shadow">
            <h2 class="text-lg font-semibold mb-4 text-indigo-600 dark:text-indigo-300">
                📑 Structure du mémoire
            </h2>

            <ul id="sections" class="space-y-2">
                @foreach ($sections as $section)
                    <li>
                        <button
                            @click="loadSection('{{ $section }}')"
                            class="w-full text-left px-3 py-2 rounded-lg hover:bg-indigo-100 dark:hover:bg-gray-800 transition"
                            :class="{'bg-indigo-200 dark:bg-indigo-700': currentSection === '{{ $section }}'}">
                            {{ $section }}
                        </button>
                    </li>
                @endforeach
            </ul>
        </aside>

        <!-- Zone d'édition -->
        <main class="col-span-9 bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6">
            <h2 class="text-2xl font-semibold mb-4 text-indigo-700 dark:text-indigo-200">
                📝 @{{ currentSection }}
            </h2>

            <!-- Editeur Quill -->
            <div id="editor" class="min-h-[300px] border rounded-lg p-2 dark:bg-gray-800"></div>

            <!-- Statut de sauvegarde -->
            <div class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                <span id="save-status">💾 Sauvegarde automatique activée...</span>
            </div>
        </main>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/vue@3"></script>
<script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">

<script>
const app = Vue.createApp({
    data() {
        return {
            currentSection: 'Introduction',
            quill: null,
            memoireId: {{ $memoire->id }},
            autoSaveTimer: null,
        }
    },
    mounted() {
        this.initQuill();
        this.loadContent(this.currentSection);
    },
    methods: {
        initQuill() {
            this.quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Commencez à rédiger votre mémoire ici...',
                modules: {
                    toolbar: [
                        [{ header: [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['blockquote', 'code-block', 'link', 'image'],
                        ['clean']
                    ]
                }
            });

            // Auto-save every 5 seconds
            this.quill.on('text-change', () => {
                clearTimeout(this.autoSaveTimer);
                this.autoSaveTimer = setTimeout(this.saveContent, 3000);
            });
        },
        loadSection(section) {
            this.saveContent(); // sauvegarde avant de changer
            this.currentSection = section;
            this.loadContent(section);
        },
        loadContent(section) {
            fetch(`/api/chapitres/${this.memoireId}/${section}`)
                .then(res => res.json())
                .then(data => {
                    this.quill.root.innerHTML = data.contenu || '';
                })
                .catch(() => {
                    this.quill.root.innerHTML = '';
                });
        },
        saveContent() {
            const contenu = this.quill.root.innerHTML;
            const section = this.currentSection;

            fetch('/api/chapitres/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    memoire_id: this.memoireId,
                    titre: section,
                    contenu: contenu
                })
            })
            .then(res => res.json())
            .then(() => {
                document.getElementById('save-status').innerText = '✅ Dernière sauvegarde à ' + new Date().toLocaleTimeString();
            })
            .catch(() => {
                document.getElementById('save-status').innerText = '⚠️ Erreur lors de la sauvegarde';
            });
        }
    }
});

app.mount('#app');
</script>
@endsection
