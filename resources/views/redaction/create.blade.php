@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nouvel Article</h1>
    <form id="article-form" action="{{ route('redaction.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" class="form-control" name="title" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contenu</label>
            <!-- Zone d'édition Tiptap -->
            <div id="editor" class="border p-2 rounded bg-white" style="min-height: 200px;"></div>
            <!-- Champ caché pour soumettre le contenu -->
            <input type="hidden" name="content" id="content">
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>
</div>
@endsection

@section('scripts')
<!-- Tiptap + extensions CDN -->
<script type="module">
    import { Editor } from 'https://esm.sh/@tiptap/core'
    import StarterKit from 'https://esm.sh/@tiptap/starter-kit'

    const editor = new Editor({
        element: document.querySelector('#editor'),
        extensions: [StarterKit],
        content: '',
        onUpdate: ({ editor }) => {
            document.getElementById('content').value = editor.getHTML();
        }
    });

    // Remplir la valeur initiale au cas où l'utilisateur ne modifie pas
    document.getElementById('article-form').addEventListener('submit', () => {
        document.getElementById('content').value = editor.getHTML();
    });
</script>
@endsection
