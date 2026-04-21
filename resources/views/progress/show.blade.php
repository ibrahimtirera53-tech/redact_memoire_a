<h2>Progression de {{ $user->name }}</h2>

@foreach ($modules as $module)
    @php $value = $progress[$module] ?? 0; @endphp

    <div>
        <strong>{{ ucfirst($module) }} :</strong> {{ $value }}%
        <div style="background: #eee; height: 20px; width: 100%; border-radius: 5px;">
            <div style="background: #4caf50; width: {{ $value }}%; height: 100%; border-radius: 5px;"></div>
        </div>
    </div>
@endforeach
