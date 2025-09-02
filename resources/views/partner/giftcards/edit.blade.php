@extends('partner.layouts.layout')
@section('title', 'Editer une forfait cadeau')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire d'édition</div>
    </div>
    <form action="{{ route('partner.giftcards.update', $giftcard->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="card-body">
            <div class="mb-3">
                <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="title"
                    name="title"
                    value="{{ $giftcard->title }}" />
                <span class="text-danger">@error('title'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="old_price" class="form-label">Ancien prix <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="old_price"
                    name="old_price"
                    value="{{ $giftcard->old_price }}" />
                <span class="text-danger">@error('old_price'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Prix <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="price"
                    name="price"
                    value="{{ $giftcard->price }}" />
                <span class="text-danger">@error('price'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantité <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="quantity"
                    name="quantity"
                    value="{{ $giftcard->quantity }}" />
                <span class="text-danger">@error('quantity'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="expires_at" class="form-label">Date d'expiration</label>
                <input
                    type="date"
                    class="form-control"
                    id="expires_at"
                    name="expires_at"
                    value="{{ $giftcard->expires_at }}" />
                <span class="text-danger">@error('expires_at'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea
                    class="form-control"
                    id="description"
                    name="description">{{ $giftcard->description }}</textarea>
                <span class="text-danger">@error('description'){{ $message }}@enderror</span>
            </div>

            {{-- Affichage des images existantes avec checkbox pour suppression --}}
            @if($giftcard->images && $giftcard->images->count() > 0)
                <div class="mb-3">
                    <label class="form-label">Images existantes ({{ $giftcard->images->count() }}/5) - cochez celles à supprimer</label>
                    <div class="d-flex gap-3 flex-wrap">
                        @foreach($giftcard->images as $image)
                            <div class="position-relative image-container" style="width: 100px; height: 100px; border: 2px solid #ddd; border-radius: 8px; overflow: hidden;">
                                <img 
                                    src="{{ bucket($image->path) }}" 
                                    alt="Image {{ $loop->iteration }}" 
                                    style="width: 100%; height: 100%; object-fit: cover;"
                                >
                                <label class="position-absolute top-0 end-0 m-1">
                                    <input 
                                        type="checkbox" 
                                        name="delete_images[]" 
                                        value="{{ $image->id }}" 
                                        class="form-check-input bg-danger image-checkbox"
                                        style="transform: scale(1.2);"
                                        onchange="updateImageCount()"
                                    >
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <small class="text-muted">
                        <span id="image-info">
                            Images actuelles: {{ $giftcard->images->count() }} | Total autorisé: 1-5 images
                        </span>
                    </small>
                </div>
            @endif

            {{-- Champ pour uploader les nouvelles images --}}
            <div class="mb-3">
                <label for="images" class="form-label">
                    @if($giftcard->images && $giftcard->images->count() > 0)
                        Ajouter de nouvelles images
                    @else
                        Ajouter des images (1 à 5 obligatoires) <span class="text-danger">*</span>
                    @endif
                </label>
                <input 
                    type="file" 
                    class="form-control" 
                    id="images" 
                    name="images[]" 
                    accept="image/*" 
                    multiple 
                    onchange="validateImagesUpdate(this)"
                />
                <small class="text-muted">Formats acceptés: JPEG, PNG, JPG, GIF (Max: 20MB par image)</small>
                <span class="text-danger">@error('images'){{ $message }}@enderror</span>
                <span class="text-danger">@error('images.*'){{ $message }}@enderror</span>
            </div>

            {{-- <div class="mb-3 form-check">
                <input 
                    type="checkbox" 
                    class="form-check-input" 
                    id="is_active" 
                    name="is_active" 
                    value="1"
                    {{ old('is_active', $giftcard->is_active) ? 'checked' : '' }} 
                />
                <label class="form-check-label" for="is_active">Activer le forfait</label>
                <span class="text-danger">@error('is_active'){{ $message }}@enderror</span>
            </div> --}}
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('dashboard.giftcards.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script>
    let currentImagesCount = {{ $giftcard->images ? $giftcard->images->count() : 0 }};
    
    function updateImageCount() {
        const checkboxes = document.querySelectorAll('.image-checkbox:checked');
        const imagesToDelete = checkboxes.length;
        const remainingImages = currentImagesCount - imagesToDelete;
        const newImagesInput = document.querySelector('input[name="images[]"]');
        const newImages = newImagesInput.files ? newImagesInput.files.length : 0;
        
        // Mettre à jour l'affichage
        const infoSpan = document.getElementById('image-info');
        infoSpan.innerHTML = `Images actuelles: ${currentImagesCount} | À supprimer: ${imagesToDelete} | Restantes: ${remainingImages}`;
        
        if (newImages > 0) {
            infoSpan.innerHTML += ` | Nouvelles: ${newImages} | Total final: ${remainingImages + newImages}`;
        }
        
        infoSpan.innerHTML += ` | Total autorisé: 1-5 images`;
        
        // Validation en temps réel
        if (remainingImages + newImages < 1) {
            infoSpan.className = 'text-danger';
            infoSpan.innerHTML += '<br><strong>⚠️ Attention: Vous devez garder au moins 1 image!</strong>';
        } else if (remainingImages + newImages > 5) {
            infoSpan.className = 'text-danger';
            infoSpan.innerHTML += '<br><strong>⚠️ Attention: Maximum 5 images autorisées!</strong>';
        } else {
            infoSpan.className = 'text-muted';
        }
    }
    
    function validateImagesUpdate(input) {
        const checkboxes = document.querySelectorAll('.image-checkbox:checked');
        const imagesToDelete = checkboxes.length;
        const remainingImages = currentImagesCount - imagesToDelete;
        const newImages = input.files.length;
        const finalTotal = remainingImages + newImages;
        
        if (finalTotal < 1) {
            alert('Vous devez avoir au moins 1 image au total.');
            input.value = '';
            return;
        }
        
        if (finalTotal > 5) {
            alert(`Le total d'images ne peut pas dépasser 5. Actuellement: ${remainingImages} restantes + ${newImages} nouvelles = ${finalTotal}`);
            input.value = '';
            return;
        }
        
        // Validation de la taille des fichiers
        const maxSize = 20 * 1024 * 1024; // 20MB
        for (let i = 0; i < input.files.length; i++) {
            if (input.files[i].size > maxSize) {
                alert(`L'image "${input.files[i].name}" est trop volumineuse. Taille maximum: 20MB.`);
                input.value = '';
                return;
            }
        }
        
        // Mettre à jour l'affichage
        updateImageCount();
    }
    
    // Validation lors de la soumission du formulaire
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        
        form.addEventListener('submit', function(e) {
            const checkedDeletes = document.querySelectorAll('input[name="delete_images[]"]:checked').length;
            const newImagesInput = document.querySelector('input[name="images[]"]');
            const newImages = newImagesInput.files.length;
            
            const remainingImages = currentImagesCount - checkedDeletes + newImages;
            
            if (remainingImages < 1) {
                e.preventDefault();
                alert('Vous devez avoir au moins une image pour le forfait.');
                return false;
            }
            
            if (remainingImages > 5) {
                e.preventDefault();
                alert('Vous ne pouvez pas avoir plus de 5 images pour le forfait.');
                return false;
            }
        });
        
        updateImageCount();
    });
</script>
@endsection