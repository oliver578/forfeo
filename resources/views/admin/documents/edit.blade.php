<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edition de document</title>
</head>
<body>
    <form action="{{ route('documents.update', $document->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Nom du document:</label>
            <input type="text" id="name" name="name" required value="{{ old('name', $document->name) }}">
        </div>
        <div>
            <label for="type">Type de document:</label>
            <select id="type" name="type" required>
                <option value="pdf" {{$document->type == 'pdf' ? 'selected' : ''}}>PDF</option>
                <option value="image" {{$document->type == 'image' ? 'selected' : ''}}>Image</option>
                <option value="word" {{$document->type == 'word' ? 'selected' : ''}}>Word</option>
                <option value="excel" {{$document->type == 'excel' ? 'selected' : ''}}>Excel</option>
            </select>
        </div>
        <div>
            <label for="file">Fichier:</label>
            <input type="file" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.docx,.xlsx" required>
        </div>
        <button type="submit">Mettre à jour le document</button>
    </form>
</body>
</html>