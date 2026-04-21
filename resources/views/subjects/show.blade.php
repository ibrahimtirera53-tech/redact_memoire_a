<h2>Suggestions de lecture</h2>
<ul>
    @foreach ($subject->suggestedReadings as $reading)
        <li>
            <a href="{{ $reading->link }}" target="_blank">
                {{ $reading->title }}
            </a>
            <p>{{ $reading->snippet }}</p>
        </li>
    @endforeach
</ul>
