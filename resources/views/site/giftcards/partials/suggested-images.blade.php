@if(!empty($suggestedImages) && count($suggestedImages) > 0)
    <div class="d-flex flex-wrap gap-0">
        @foreach($suggestedImages as $index => $image)
            <div class="suggested-image-option">
                <input type="radio" 
                    name="suggested_image" 
                    value="{{ $image['url_regular'] }}" 
                    id="img-{{ $index }}" 
                    class="d-none">
                <label for="img-{{ $index }}" class="d-block text-center cursor-pointer">
                    <img src="{{ $image['url_small'] }}" 
                        alt="{{ $image['alt'] }}" 
                        class="rounded border" 
                        style="width: 60px; height: 60px; object-fit: cover;"
                        loading="lazy">
                    <div class="mt-2">
                        <small class="fw-semibold">{{ $image['description'] }}</small>
                    </div>
                </label>
            </div>
        @endforeach
    </div>
@else
    <div class="alert alert-warning">
        <i class="bx bx-error me-2"></i>
        Aucune image disponible pour cette catégorie. Veuillez uploader votre propre image.
    </div>
@endif
