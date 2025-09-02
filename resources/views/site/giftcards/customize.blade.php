@extends('layouts.site.layout')
@section('content')
<section class="breadscrumb-section ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>Personnalisez votre forfait cadeau</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('giftcards.index') }}">Forfaits cadeaux</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Personnalisation</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
            <!-- En-tête avec informations de la carte -->
            <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 text-white p-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h5 class="text-4xl font-bold mb-2">Nom du forfait cadeau :<i class="text-primary"> {{ $giftCard->title }}</i></h5>
                        <h6 class="text-lg opacity-80 ">Prix :<i class="text-primary"> {{ number_format($giftCard->price, 0, ',', ' ') }}</i></h6>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4">
                            <div class="text-sm opacity-90">Aperçu en temps réel</div>
                            <div class="text-xs opacity-70">Sélectionnez vos options ci-dessous</div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Ici --}}
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-7">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h2 class="mb-0">Personnalisation de votre forfait cadeau</h2>
                            </div>
                            <div class="card-body">
                                <!-- Navigation des tabs -->
                                <ul class="nav nav-tabs mb-4" id="customizationTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                                            <i class="bx bx-user me-2"></i>Informations
                                        </button>
                                    </li>
                                    
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="style-tab" data-bs-toggle="tab" data-bs-target="#style" type="button" role="tab">
                                            <i class="bx bx-customize me-2"></i>Style
                                        </button>
                                    </li>
                                </ul>

                                <!-- Contenu des tabs -->
                                <form id="customization-form">
                                    <input type="hidden" name="giftcard_id" value="{{ $giftCard->id }}">
                                    <div class="tab-content" id="customizationTabContent">

                                        <!-- Tab Informations personnelles -->
                                        <div class="tab-pane fade show active" id="info" role="tabpanel">
                                            <h4 class="mb-4">
                                                <i class="bx bx-user text-primary me-2"></i>
                                                Informations personnelles
                                            </h4>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bx bx-gift text-success me-2"></i>
                                                        Nom du destinataire *
                                                    </label>
                                                    <input type="text" name="recipient_name" required
                                                        class="form-control"    >
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bx bx-user-circle text-info me-2"></i>
                                                        Votre nom *
                                                    </label>
                                                    <input type="text" name="sender_name" required
                                                        class="form-control">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bx bx-gift text-success me-2"></i>
                                                        Adresse courriel du destinataire *
                                                    </label>
                                                    <input type="email" name="recipient_email" required class="form-control">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bx bx-gift text-success me-2"></i>
                                                        Votre adresse courriel *
                                                    </label>
                                                    <input type="email" name="sender_email" required class="form-control">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bx bx-gift text-success me-2"></i>
                                                        Téléphone du destinataire
                                                    </label>
                                                    <input type="text" name="recipient_phone"
                                                        class="form-control">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bx bx-gift text-success me-2"></i>
                                                        Votre téléphone
                                                    </label>
                                                    <input type="text" name="sender_phone"
                                                        class="form-control">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="bx bx-message-detail text-warning me-2"></i>
                                                    Message personnalisé (optionnel)
                                                </label>
                                                <textarea name="message" rows="4"
                                                    class="form-control"
                                                    placeholder="Écrivez votre message personnalisé... (max 500 caractères)"
                                                    maxlength="500"></textarea>
                                                <div class="form-text">
                                                    <span id="message-count">0</span>/500 caractères
                                                </div>
                                            </div>
                                                {{--
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="bx bx-image text-primary me-2"></i>
                                                    Image d'en-tête (optionnel)
                                                </label>
                                                <input type="file" name="header_image" accept="image/*" class="form-control" id="header-image-input">
                                                <div class="form-text">
                                                    Format accepté: JPG, PNG, GIF. Taille max: 2MB. Dimensions recommandées: 400x150px
                                                </div>
                                                <div id="image-preview" class="mt-2" style="display: none;">
                                                    <img id="preview-img" src="" alt="Aperçu" style="max-width: 200px; border-radius: 8px;">
                                                    <button type="button" class="btn btn-sm btn-outline-danger ms-2" id="remove-image">
                                                        <i class="bx bx-trash"></i> Supprimer
                                                    </button>
                                                </div>
                                            </div>
                                                --}}
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="bx bx-images text-secondary me-2"></i>
                                                    Images suggérées pour {{ $giftCard->partner->category->name ?? 'cette catégorie' }}
                                                </label>
                                                <div id="suggested-images-container">
                                                    @if(isset($suggestedImages) && count($suggestedImages['results']) > 0)
                                                        <div class="d-flex flex-wrap gap-0">
                                                            @foreach($suggestedImages['results'] as $index => $image)
                                                                <div class="suggested-image-option">
                                                                    <input type="radio" 
                                                                        name="suggested_image" 
                                                                        value="{{ $image['urls']['regular'] }}" 
                                                                        id="img-{{ $index }}" 
                                                                        class="d-none">
                                                                    <label for="img-{{ $index }}" class="d-block text-center cursor-pointer">
                                                                        <img
                                                                            src="{{ $image['urls']['regular'] }}" 
                                                                            alt="{{ $image['alt_description'] ?? 'Image' }}"
                                                                            class="rounded border" 
                                                                            style="width: 60px; height: 100px; object-fit: cover;"
                                                                            loading="lazy">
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
                                                </div>
                                                
                                                <div class="form-text mt-2">
                                                    <i class="bx bx-info-circle me-1"></i>
                                                    Ces images sont adaptées à la catégorie "{{ $giftCard->partner->category->name ?? 'générale' }}" 
                                                    et peuvent être utilisées comme en-tête de votre carte.
                                                    
                                                </div>
                                            </div>

                                        </div>

                                        

                                        <!-- Tab Personnalisation avancée -->
                                        <div class="tab-pane fade" id="style" role="tabpanel">
                                            <h4 class="mb-4">
                                                <i class="bx bx-customize text-primary me-2"></i>
                                                Personnalisation avancée
                                            </h4>

                                            <div class="row">
                                                <!-- Thèmes de couleur -->
                                                <div class="col-md-6 mb-4">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bx bx-color-fill text-danger me-2"></i>
                                                        Thème de couleur *
                                                    </label>
                                                    <div class="row">
                                                        <div class="col-6 mb-2">
                                                            <div class="color-option border rounded p-1">
                                                                <div class="form-check bg-blue">
                                                                    <input class="form-check-input" type="radio" name="color_theme" value="blue" id="color-blue" checked>
                                                                    <label class="form-check-label d-flex align-items-center" for="color-blue"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <div class="color-option border rounded p-1">
                                                                <div class="form-check bg-red">
                                                                    <input class="form-check-input" type="radio" name="color_theme" value="red" id="color-red">
                                                                    <label class="form-check-label d-flex align-items-center text-center" for="color-red">
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <div class="color-option border rounded p-1">
                                                                <div class="form-check bg-green">
                                                                    <input class="form-check-input" type="radio" name="color_theme" value="green" id="color-green">
                                                                    <label class="form-check-label d-flex align-items-center" for="color-green"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <div class="color-option border rounded p-1">
                                                                <div class="form-check bg-purple">
                                                                    <input class="form-check-input" type="radio" name="color_theme" value="purple" id="color-purple">
                                                                    <label class="form-check-label d-flex align-items-center" for="color-purple"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <div class="color-option border rounded p-1">
                                                                <div class="form-check bg-yellow">
                                                                    <input class="form-check-input" type="radio" name="color_theme" value="yellow" id="color-yellow">
                                                                    <label class="form-check-label d-flex align-items-center" for="color-yellow"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <div class="color-option border rounded p-1">
                                                                <div class="form-check bg-orange">
                                                                    <input class="form-check-input" type="radio" name="color_theme" value="orange" id="color-orange">
                                                                    <label class="form-check-label d-flex align-items-center" for="color-orange"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <div class="color-option border rounded p-1">
                                                                <div class="form-check bg-pink">
                                                                    <input class="form-check-input" type="radio" name="color_theme" value="pink" id="color-pink">
                                                                    <label class="form-check-label d-flex align-items-center" for="color-pink"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <div class="color-option border rounded p-1">
                                                                <div class="form-check bg-teal">
                                                                    <input class="form-check-input" type="radio" name="color_theme" value="teal" id="color-teal">
                                                                    <label class="form-check-label d-flex align-items-centers" for="color-teal"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Styles de police -->
                                                <div class="col-md-6 mb-4">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bx bx-font text-info me-2"></i>
                                                        Style de police *
                                                    </label>
                                                    <select name="font_style" required class="form-select">
                                                        <option value="">Choisir une police</option>
                                                        <option value="arial">Arial</option>
                                                        <option value="helvetica">Helvetica</option>
                                                        <option value="times">Times New Roman</option>
                                                        <option value="georgia">Georgia</option>
                                                        <option value="verdana">Verdana</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Boutons d'action -->
                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="history.back()">
                                            <i class="bx bx-arrow-back me-2"></i>Retour
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-save me-2"></i> Ajouter au panier
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Aperçu -->
                    <div class="col-md-5">
                        <div class="card shadow-sm sticky-top">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="bx bx-show text-primary me-2"></i>
                                    Aperçu en temps réel
                                </h5>
                            </div>
                            <div class="card-body">
                                <div id="live-preview" class="bg-light rounded p-3 text-center d-flex flex-column justify-content-center align-items-center" style="min-height: 500px; width: 100%;">
                                    <i class="bx bx-image text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-2">Sélectionnez un design pour voir l'aperçu</p>
                                </div>

                                <div class="alert alert-info mt-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bx bx-info-circle me-2"></i>
                                        <strong>Conseils</strong>
                                    </div>
                                    <ul class="mb-0 small">
                                        <li>Tous les designs sont universels</li>
                                        <li>Personnalisez les couleurs et polices</li>
                                        <li>L'aperçu se met à jour automatiquement</li>
                                        <li>Le message apparaîtra sur la carte finale</li>
                                    </ul>
                                </div>

                                {{-- Informations de la carte --}}
                                <div class="card mt-3 bg-light">
                                    <div class="card-body p-3">
                                        <small class="text-muted">Informations de base :</small>
                                        <div class="mt-1">
                                            Forfait cadeau :<strong> {{ $giftCard->title }}</strong><br>
                                            Prix :<span class="text-primary"> {{ number_format($giftCard->price, 0, ',', ' ') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid lg:grid-cols-3 gap-8 p-8">
                <!-- Formulaire de personnalisation -->


                <!-- Aperçu en temps réel -->

            </div>
        </div>
    </div>
</div>

<style>
    .template-option:has(input:checked) {
        @apply border-blue-500 bg-blue-50;
    }

    .color-option:has(input:checked) {
        @apply border-blue-500 bg-blue-50;
    }

    /* Animation pour les cartes de template */
    .template-option {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .template-option:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    /* Gradient text pour le rainbow */
    .text-rainbow {
        background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .nav-tabs .nav-link {
        border-radius: 10px 10px 0 0;
        font-weight: 500;
    }

    .nav-tabs .nav-link.active {
        background: linear-gradient(45deg, #007bff, #6610f2);
        color: white;
        border-color: transparent;
    }

    .tab-content {
        border: 1px solid #dee2e6;
        border-top: none;
        border-radius: 0 0 10px 10px;
        padding: 20px;
    }

    .template-option:hover {
        background-color: #f8f9fa;
        border-color: #007bff;
    }

    .color-option:hover {
        background-color: #f8f9fa;
        border-color: #007bff;
    }

    .sticky-top {
        top: 20px;
    }

    gift-card-preview {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .gift-card-preview:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .template-option:has(input:checked) {
        border-color: #007bff !important;
        background-color: #f8f9ff !important;
        transform: scale(1.02);
    }

    .color-option:has(input:checked) {
        border-color: #007bff !important;
        background-color: #f8f9ff !important;
    }

    /* Animation pour les cartes de template */
    .template-option {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .template-option:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .color-option {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .color-option:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .nav-tabs .nav-link {
        border-radius: 10px 10px 0 0;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .nav-tabs .nav-link.active {
        background: linear-gradient(45deg, #007bff, #6610f2);
        color: white;
        border-color: transparent;
    }

    .tab-content {
        border: 1px solid #dee2e6;
        border-top: none;
        border-radius: 0 0 10px 10px;
        padding: 20px;
        background: #fafafa;
    }

    .sticky-top {
        top: 20px;
    }

    /* Animation pour le compteur de caractères */
    #message-count {
        transition: color 0.3s ease;
        font-weight: 500;
    }

    /* Style pour les messages d'erreur/succès */
    .alert-custom {
        border-radius: 10px;
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    /* Animation de chargement */
    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .bx-spin {
        animation: spin 1s linear infinite;
    }

    #live-preview {
        min-height: 400px !important;
        width: 100% !important;
        overflow: hidden;
    }

    .gift-card-preview {
        width: 100% !important;
        max-width: 100% !important;
        min-height: 350px !important;
        height: auto !important;
        box-sizing: border-box;
    }

    .gift-card-preview .card-content {
        min-height: 500px !important;
        width: 100% !important;
    }

    .gift-card-preview .card-header img {
        width: 100% !important;
        height: 100px !important;
        object-fit: cover !important;
        border-radius: 12px 12px 0 0 !important;
    }

    /* Assurer que la colonne de l'aperçu soit plus large */
    @media (min-width: 992px) {
        .col-lg-4 {
            flex: 0 0 40% !important;
            max-width: 40% !important;
        }

        .col-lg-8 {
            flex: 0 0 60% !important;
            max-width: 60% !important;
        }
    }


    /* Image d'en-tête étendue */
    .gift-card-preview .card-header-extended {
        height: 300px !important;
    }

    .gift-card-preview .card-header-extended img {
        width: 100% !important;
        height: 300px !important;
        object-fit: cover !important;
        border-radius: 12px 12px 0 0 !important;
    }

    /* Ajustement pour l'aperçu avec image */
    .gift-card-preview:has(.card-header-extended) {
        min-height: 380px !important;
    }

    /* Animation pour l'overlay */
    .card-header-extended .overlay {
        transition: all 0.3s ease;
    }

    .suggested-image-option {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        padding: 8px;
        border-radius: 8px;
    }

    .suggested-image-option:has(input:checked) {
        background-color: #f8f9ff;
        transform: scale(1.05);
    }

    .suggested-image-option:has(input:checked) img {
        border-color: #007bff !important;
        box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
    }

    .suggested-image-option:hover {
        transform: translateY(-2px);
        background-color: #f8f9fa;
    }

    .suggested-image-option:hover img {
        border-color: #007bff !important;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('customization-form');
        const messageTextarea = document.querySelector('textarea[name="message"]');
        const messageCount = document.getElementById('message-count');
        const livePreview = document.getElementById('live-preview');

        const headerImageInput = document.getElementById('header-image-input');
        const imagePreview = document.getElementById('image-preview');
        const previewImg = document.getElementById('preview-img');
        const removeImageBtn = document.getElementById('remove-image');
        
        const suggestedImagesContainer = document.getElementById('suggested-images-container');
        
        let selectedHeaderImage = null;


        // Fonction pour attacher les événements aux images suggérées
        function attachImageEvents() {
            const suggestedImageInputs = document.querySelectorAll('input[name="suggested_image"]');
            suggestedImageInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.checked) {
                        selectedHeaderImage = this.value;
                        // Réinitialiser l'upload d'image personnalisée
                        headerImageInput.value = '';
                        imagePreview.style.display = 'none';
                        updateLivePreview();
                    }
                });
            });
        }

        // Fonction pour construire le HTML des images (alternative si data.html n'est pas disponible)
        function updateImagesDisplay(images) {
            if (images.length === 0) {
                suggestedImagesContainer.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="bx bx-error me-2"></i>
                        Aucune image disponible pour cette catégorie. Veuillez uploader votre propre image.
                    </div>
                `;
                return;
            }
            
            let html = '<div class="d-flex flex-wrap gap-0">';
            
            images.forEach((image, index) => {
                html += `
                    <div class="suggested-image-option">
                        <input type="radio" 
                            name="suggested_image" 
                            value="${image.url_regular}" 
                            id="img-${index}" 
                            class="d-none">
                        <label for="img-${index}" class="d-block text-center cursor-pointer">
                            <img src="${image.url_small}" 
                                alt="${image.alt}" 
                                class="rounded border" 
                                style="width: 60px; height: 60px; object-fit: cover;"
                                loading="lazy">
                            <div class="mt-2">
                                <small class="fw-semibold">${image.description || 'Image ' + (index + 1)}</small>
                            </div>
                        </label>
                    </div>
                `;
            });
            
            html += '</div>';
            suggestedImagesContainer.innerHTML = html;
        }

        // Fonction pour afficher les notifications
        function showNotification(message, type) {
            // Créer une notification simple
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                <i class="bx bx-${type === 'success' ? 'check' : 'error'}-circle me-2"></i>
                ${message}
                <button type="button" class="btn-close ms-auto" onclick="this.parentElement.remove()"></button>
            `;
            
            document.body.appendChild(notification);
            
            // Supprimer après 5 secondes
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }

        // Initialisation des événements pour les images suggérées existantes
        attachImageEvents();

        // Gestion de l'upload d'image personnalisée
        if (headerImageInput) {
            headerImageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Décocher toutes les images suggérées
                    const suggestedImageInputs = document.querySelectorAll('input[name="suggested_image"]');
                    suggestedImageInputs.forEach(input => input.checked = false);
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        selectedHeaderImage = e.target.result;
                        previewImg.src = e.target.result;
                        imagePreview.style.display = 'block';
                        updateLivePreview(); // Mettre à jour l'aperçu
                    };
                    reader.readAsDataURL(file);
                }
            });

            removeImageBtn.addEventListener('click', function() {
                headerImageInput.value = '';
                selectedHeaderImage = null;
                imagePreview.style.display = 'none';
                // Décocher toutes les images suggérées
                const suggestedImageInputs = document.querySelectorAll('input[name="suggested_image"]');
                suggestedImageInputs.forEach(input => input.checked = false);
                updateLivePreview();
            });
        }

        // Données de la carte depuis le serveur (à définir dans le template Blade)
        const giftCardData = {
            title: @json($giftCard->title),
            price: @json($giftCard->price),
            formattedPrice: '{{ number_format($giftCard->price ?? 0, 0, ",", " ") }}'
        };

        // Compteur de caractères pour le message
        if (messageTextarea && messageCount) {
            messageTextarea.addEventListener('input', function() {
                const count = this.value.length;
                messageCount.textContent = count;

                if (count > 450) {
                    messageCount.style.color = '#ef4444';
                } else if (count > 300) {
                    messageCount.style.color = '#f59e0b';
                } else {
                    messageCount.style.color = '#6b7280';
                }

                // Mettre à jour l'aperçu quand le message change
                updateLivePreview();
            });
        }

        // Aperçu en temps réel amélioré
        function updateLivePreview() {
            const formData = new FormData(form);
            const selectedTemplate = formData.get('design_template');
            const selectedColor = formData.get('color_theme');
            const selectedFont = formData.get('font_style');
            const recipientName = formData.get('recipient_name') || 'Destinataire';
            const senderName = formData.get('sender_name') || 'Expéditeur';
            const message = formData.get('message') || '';

            const previewHtml = generatePreviewCard({
                template: selectedTemplate,
                color: selectedColor,
                font: selectedFont,
                recipientName: recipientName,
                senderName: senderName,
                message: message,
                giftCard: giftCardData,
                headerImage: selectedHeaderImage // Image d'en-tête sélectionnée
            });

            livePreview.innerHTML = previewHtml;
            applyCardStyles(selectedTemplate, selectedColor, selectedFont);
        }

        function generatePreviewCard(options) {
            const {
                template,
                color,
                font,
                recipientName,
                senderName,
                message,
                giftCard,
                headerImage
            } = options;

            let backgroundStyle = getBackgroundStyle(template, color);
            let fontFamily = getFontFamily(font);

            let headerContent;
            if (headerImage) {
                headerContent = `
                <div class="card-header-extended" style="text-align: center; padding: 0; overflow: hidden; border-radius: 12px 12px 0 0; position: relative;">
                    <img src="${headerImage}" alt="En-tête" style="width: 100%; height: 180px; object-fit: cover; border-radius: 12px 12px 0 0;">
                </div>
            `;
            } else {
                headerContent = `
                <div class="card-header" style="text-align: center; padding: 20px;">
                    <div style="background: rgba(255,255,255,0.2); padding: 15px; border-radius: 12px; backdrop-filter: blur(10px);">
                        <i class="bx bx-gift" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                        <span style="font-size: 1rem; opacity: 0.9;">${giftCard.title} : ${giftCard.formattedPrice}</span>
                    </div>
                </div>
            `;
            }

            return `
            <div class="gift-card-preview" style="${backgroundStyle}; ${fontFamily}; min-height: 350px; width: 100%; border-radius: 12px; overflow: hidden; position: relative; box-sizing: border-box;">
                <div class="card-content" style="padding: 0; height: 100%; min-height: 350px; display: flex; flex-direction: column; justify-content: space-between; color: white; text-shadow: 0 1px 3px rgba(0,0,0,0.3); box-sizing: border-box;">
                    
                    ${headerContent}

                    <!-- Zone de contenu restante -->
                    <div style="flex-grow: 1; padding: 15px; display: flex; flex-direction: column; justify-content: space-between;">
                        <!-- Message personnalisé -->
                        ${message ? `
                            <div class="card-message" style="background: rgba(255,255,255,0.9); padding: 12px; border-radius: 8px; backdrop-filter: blur(10px); margin-bottom: 15px; color: #333;">
                                <p style="margin: 0; font-size: 0.9rem; line-height: 1.4; text-align: center;">
                                    "${message}"
                                </p>
                            </div>
                        ` : `
                            <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                                <div style="background: rgba(255,255,255,0.1); padding: 15px; border-radius: 8px; text-align: center;">
                                    <p style="margin: 0; font-size: 0.9rem; opacity: 0.8;">
                                        Votre message personnalisé apparaîtra ici
                                    </p>
                                </div>
                            </div>
                        `}

                        <!-- Pied de carte -->
                        <div class="card-footer" style="text-align: center; margin-top: auto;">
                            <div style="margin-bottom: 5px; font-size: 0.9rem;">
                                <strong>Pour : ${recipientName}</strong>
                            </div>
                            <div style="font-size: 0.8rem; opacity: 0.9;">
                                De la part de : ${senderName}
                            </div>
                        </div>
                    </div>

                    ${getTemplateDecoration(template)}
                </div>
            </div>
        `;
        }

        function getBackgroundStyle(template, color) {
            const colorMap = {
                'blue': 'linear-gradient(135deg, #1e40af, #3b82f6, #60a5fa)',
                'red': 'linear-gradient(135deg, #dc2626, #ef4444, #f87171)',
                'green': 'linear-gradient(135deg, #059669, #10b981, #34d399)',
                'purple': 'linear-gradient(135deg, #7c3aed, #a855f7, #c084fc)',
                'yellow': 'linear-gradient(135deg, #d97706, #f59e0b, #fbbf24)',
                'orange': 'linear-gradient(135deg, #ea580c, #ff6900, #fb923c)',
                'pink': 'linear-gradient(135deg, #be185d, #ec4899, #f472b6)',
                'teal': 'linear-gradient(135deg, #0f766e, #14b8a6, #5eead4)'

            };

            const templateMap = {
                'luxe-gold': 'linear-gradient(135deg, #d97706, #f59e0b, #fbbf24)',
                'luxe-silver': 'linear-gradient(135deg, #64748b, #94a3b8, #cbd5e1)',
                'aventure-nature': 'linear-gradient(135deg, #059669, #10b981, #34d399)',
                'aventure-sport': 'linear-gradient(135deg, #dc2626, #ef4444, #f87171)'
            };

            // Priorité : couleur sélectionnée > template
            if (color && colorMap[color]) {
                return `background: ${colorMap[color]}`;
            } else if (template && templateMap[template]) {
                return `background: ${templateMap[template]}`;
            }

            return 'background: linear-gradient(135deg, #3b82f6, #8b5cf6, #ec4899)';
        }

        function getFontFamily(font) {
            const fontMap = {
                'arial': 'font-family: Arial, sans-serif',
                'helvetica': 'font-family: Helvetica, Arial, sans-serif',
                'times': 'font-family: "Times New Roman", serif',
                'georgia': 'font-family: Georgia, serif',
                'verdana': 'font-family: Verdana, sans-serif'
            };

            return fontMap[font] || 'font-family: Arial, sans-serif';
        }

        function getTemplateDecoration(template) {
            switch (template) {
                case 'luxe-gold':
                    return `
                    <div style="position: absolute; top: 10px; right: 10px; color: #fbbf24; font-size: 1.5rem;">
                        <i class="bx bx-diamond"></i>
                    </div>
                `;
                case 'luxe-silver':
                    return `
                    <div style="position: absolute; top: 10px; right: 10px; color: #e2e8f0; font-size: 1.5rem;">
                        <i class="bx bx-crown"></i>
                    </div>
                `;
                case 'aventure-nature':
                    return `
                    <div style="position: absolute; top: 10px; right: 10px; color: #34d399; font-size: 1.5rem;">
                        <i class="bx bx-leaf"></i>
                    </div>
                `;
                case 'aventure-sport':
                    return `
                    <div style="position: absolute; top: 10px; right: 10px; color: #f87171; font-size: 1.5rem;">
                        <i class="bx bx-run"></i>
                    </div>
                `;
                default:
                    return '';
            }
        }

        function applyCardStyles(template, color, font) {
            const previewCard = livePreview.querySelector('.gift-card-preview');
            if (previewCard) {
                // Ajouter des animations ou des effets supplémentaires si nécessaire
                previewCard.style.transform = 'scale(1)';
                previewCard.style.transition = 'all 0.3s ease';
            }
        }

        // Écouter les changements du formulaire
        ['change', 'input', 'keyup'].forEach(eventType => {
            form.addEventListener(eventType, updateLivePreview);
        });

        // Initialiser l'aperçu
        updateLivePreview();

        // Soumission du formulaire
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            // Animation du bouton
            submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Génération...';
            submitBtn.disabled = true;

            const formData = new FormData(this);

            // Ajouter les données de la forfait cadeau
            formData.append('giftcard_id', @json($giftCard->id ?? ''));

            fetch('{{ route("giftcards.customize.save") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                    showNotification('Enregistré ', 'success');
                    location.reload();
                    } else {
                        throw new Error(data.error || 'Erreur inconnue');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Une erreur est survenue: ' + error.message, 'error');
                })
                .finally(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
        });

        // Animation d'entrée
        setTimeout(() => {
            const container = document.querySelector('.max-w-6xl');
            if (container) {
                container.style.transform = 'translateY(0)';
                container.style.opacity = '1';
            }
        }, 100);
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/dist/boxicons.js"></script>
@endsection