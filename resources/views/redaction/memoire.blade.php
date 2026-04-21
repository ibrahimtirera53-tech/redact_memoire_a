<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $memoire->titre }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            line-height: 1.6;
            font-size: 12px;
            color: #000;
        }
        h1 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 30px;
        }
        h2 {
            font-size: 16px;
            margin-top: 20px;
            color: #222;
        }
        p {
            margin: 10px 0;
            text-align: justify;
        }
        .chapitre {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <h1>{{ $memoire->titre }}</h1>

    @foreach($memoire->chapitres as $chapitre)
        <div class="chapitre">
            <h2>{{ $chapitre->titre }}</h2>
            <p>{!! nl2br(e($chapitre->contenu)) !!}</p>
        </div>
    @endforeach
</body>
</html>





