<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voir le document</title>
</head>
<body>
    <h1>{{ $document->name }}</h1>
    <p>Type: {{ $document->type }}</p>
    <p>Téléchargement: <a href="{{ asset($document->path) }}" download>Cliquer ici pour télécharger</a></p>
    
    <div>
        @if($document->type == 'pdf')
            <iframe src="{{ bucket($document->path) }}" width="600" height="400"></iframe>
        @elseif(in_array($document->type, ['image', 'jpg', 'jpeg', 'png']))
            <img src="{{ bucket($document->path) }}" alt="{{ $document->name }}" width="600">
        @else
            <p>Le document ne peut pas être affiché directement.</p>
        @endif
    </div>

    <a href="{{ route('documents.index') }}">Retour à la liste des documents</a>
</body>
</html>