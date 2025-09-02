@extends('manager.layouts.layout')
@section('title', 'Créer une forfait cadeau')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire de création</div>
    </div>
    <form action="{{ route('manager.giftcards.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="title"
                    name="title"
                    value="{{ old('title') }}" />
                <span class="text-danger">@error('title'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="old_price" class="form-label">Ancien prix <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="old_price"
                    name="old_price"
                    value="{{ old('old_price') }}" />
                <span class="text-danger">@error('old_price'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Prix <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="price"
                    name="price"
                    value="{{ old('price') }}" />
                <span class="text-danger">@error('price'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantité <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="quantity"
                    name="quantity"
                    value="{{ old('quantity') }}" />
                <span class="text-danger">@error('quantity'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="expires_at" class="form-label">Date d'expiration</label>
                <input
                    type="date"
                    class="form-control"
                    id="expires_at"
                    name="expires_at"
                    value="{{ old('expires_at') }}" />
                <span class="text-danger">@error('expires_at'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea
                    class="form-control"
                    id="description"
                    name="description">{{ old('description') }}</textarea>
                <span class="text-danger">@error('description'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="images" class="form-label">Importer entre 2 et 5 images <span class="text-danger">*</span></label>
                <input 
                    type="file" 
                    class="form-control" 
                    id="images" 
                    name="images[]" 
                    accept="image/*" 
                    multiple 
                    required
                    onchange="validateImagesCount(this)"
                />
                <small class="form-text text-muted">Vous pouvez sélectionner entre 2 et 5 images (formats acceptés: JPEG, PNG, JPG, GIF - max 20MB par image)</small>
                <span class="text-danger">@error('images'){{ $message }}@enderror</span>
                <span class="text-danger">@error('images.*'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <input
                    type="checkbox"
                    class="form-check-input"
                    id="is_active"
                    name="is_active"
                    value="1"
                    {{ old('is_active') ? 'checked' : '' }} />
                <label class="form-check-label" for="is_active">Activer ce forfait cadeau</label>
                <span class="text-danger">@error('is_active'){{ $message }}@enderror</span>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
<script>
    function validateImagesCount(input) {
        const minFiles = 2;
        const maxFiles = 5;
        const fileCount = input.files.length;
        
        if (fileCount < minFiles) {
            alert(`Veuillez sélectionner au moins ${minFiles} image.`);
            input.value = '';
            return;
        }
        
        if (fileCount > maxFiles) {
            alert(`Veuillez sélectionner au maximum ${maxFiles} images.`);
            input.value = '';
            return;
        }
        
        // Validation de la taille des fichiers
        const maxSize = 20 * 1024 * 1024; // 20MB en bytes
        for (let i = 0; i < input.files.length; i++) {
            if (input.files[i].size > maxSize) {
                alert(`L'image "${input.files[i].name}" est trop volumineuse. Taille maximum: 20MB.`);
                input.value = '';
                return;
            }
        }
    }
</script>
@endsection