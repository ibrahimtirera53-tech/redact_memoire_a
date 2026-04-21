<form action="{{ route('quiz.submit') }}" method="POST">
    @csrf
    {{-- Questions ici --}}

    <button type="submit" class="btn btn-primary">Valider cette partie</button>
</form>

<a href="{{ route('quiz.result') }}" class="btn btn-danger mt-3">Arrêter le quiz</a>
