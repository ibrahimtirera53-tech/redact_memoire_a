
<form action="{{ route('quiz.submit') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Votre nom" required>
    @foreach($questions as $question)
        <h3>{{ $question->question_text }}</h3>
        @foreach($question->answers as $answer)
            <label>
                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}">
                {{ $answer->answer_text }}
            </label><br>
        @endforeach
    @endforeach
    <button type="submit">Soumettre</button>
</form>





