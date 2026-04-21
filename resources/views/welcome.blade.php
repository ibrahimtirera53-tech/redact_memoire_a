@extends('layouts.app')

@section('content')


<div class="container">
    <div class="module-section">
        <h2 class="text-center mb-4">Modules Disponibles</h2>

        <div class="modules-row">
            <!-- Module 1 -->
            <div class="module-box">
                <i class="bi bi-bookmark-star"></i>
                <div class="module-title">Introduction</div>
                <div class="module-description">Explore les bases de ton projet de mémoire.</div>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 90%"></div>
                </div>
            </div>

            <!-- Module 2 -->
            <div class="module-box">
                <i class="bi bi-search"></i>
                <!-- <div class="module-title">Recherche</div>-->
                <a href="{{ route('books.index')}}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                 Module 2 : Recherche
                </a>

                <div class="module-description">Apprends à chercher efficacement des sources.</div>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 75%"></div>
                </div>
            </div>

            <!-- Module 3 -->
            <div class="module-box">
                <i class="bi bi-pencil-square"></i>
                <div class="module-title">Rédaction</div>
                <div class="module-description">Commence la rédaction structurée de ton mémoire.</div>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 40%"></div>
                </div>
            </div>

            <!-- Module 4 -->
            <div class="module-box">
                <i class="bi bi-question-circle"></i>
                <div class="module-title">Quiz</div>
                <div class="module-description">Teste tes connaissances avec des quiz ciblés.</div>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 60%"></div>
                </div>
            </div>

            <!-- Module 5 -->
            <div class="module-box">
                <i class="bi bi-chat-dots"></i>
                <div class="module-title">Messagerie</div>
                <div class="module-description">Communique avec ton encadreur ou d'autres étudiants.</div>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 20%"></div>
                </div>
            </div>



            <div id="app">
    <tiptap-editor></tiptap-editor>
</div>

@vite('resources/js/app.js')





        </div>
    </div>
</div>
@endsection



