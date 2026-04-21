@extends('layouts.app')

@section('content')

<h2>Historique du chapitre</h2>

@foreach($versions as $version)

<div class="card mb-3">

<div class="card-body">

<p>
Version enregistrée par
<b>{{ $version->user->name }}</b>
</p>

<div>
{!! $version->contenu !!}
</div>

</div>

</div>

@endforeach

@endsection