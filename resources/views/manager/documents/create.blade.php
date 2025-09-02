<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création de document</title>
</head>
<body>
    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="name">Nom du document:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div>
            <label for="type">Type de document:</label>
            <select id="type" name="type" required>
                <option value="pdf">PDF</option>
                <option value="image">Image</option>
                <option value="word">Word</option>
                <option value="excel">Excel</option>
            </select>
        </div>
        <div>
            <label for="file">Fichier:</label>
            <input type="file" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.docx,.xlsx" required>
        </div>
        <button type="submit">Créer le document</button>
    </form>
</body>
</html>