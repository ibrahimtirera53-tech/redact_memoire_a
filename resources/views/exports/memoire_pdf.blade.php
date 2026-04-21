<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $titre }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; line-height: 1.6; margin: 40px; }
        h1 { text-align: center; font-size: 24px; color: #2c3e50; margin-bottom: 30px; }
        h2 { color: #34495e; font-size: 18px; margin-top: 20px; }
        p { text-align: justify; margin-bottom: 10px; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    <h1>{{ $titre }}</h1>

    @foreach($chapitres as $chapitre)
        <h2>{{ $chapitre->titre }}</h2>
        {!! $chapitre->contenu !!}
        <div class="page-break"></div>
    @endforeach
</body>
</html>
