<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste de documents</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th></th>
                <th>Nom</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($documents as $document)
            <tr>
                <td><img width="60px" src="{{ bucket($document->path) }}" alt="" width="20"></td>
                <td>{{$document->name}}</td>
                <td>{{$document->type}}</td>
                <td>
                    <a href="{{ route('documents.show', $document->id) }}">Voir</a>
                    <a href="{{ route('documents.edit', $document->id) }}">Modifier</a>
                    <form action="{{ route('documents.destroy', $document->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>