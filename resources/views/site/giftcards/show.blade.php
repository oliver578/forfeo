@extends('layouts.site.layout')
@section('content')

<section class="breadscrumb-section ptb-80">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>Détails</h2>
                    <nav>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('giftcards.index') }}">forfait cadeau</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $giftCard->title }}</li>
                        </ol>
                    </nav>
                    <!-- Carousel d'images dans le breadcrumb -->
                    <div class="breadcrumb-carousel">
                        <div class="carousel-container">
                            <div class="carousel-images" id="breadcrumbCarousel">
                                @if($giftCard->images && $giftCard->images->count() > 0)
                                @foreach($giftCard->images->take(5) as $index => $image)
                                <div class="carousel-slide {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ bucket($image->path) }}" alt="{{ $giftCard->title }}" class="breadcrumb-image">
                                </div>
                                @endforeach
                                @else
                                @php
                                $defaultImages = [
                                'assets/img/room/room-1.jpg',
                                'assets/img/room/room-2.jpg',
                                'assets/img/room/room-3.jpg',
                                'assets/img/room/room-4.jpg'
                                ];
                                @endphp
                                @foreach($defaultImages as $index => $imagePath)
                                <div class="carousel-slide {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ asset($imagePath) }}" alt="{{ $giftCard->title }}" class="breadcrumb-image">
                                </div>
                                @endforeach
                                @endif
                            </div>

                            <!-- Flèches de navigation -->
                            <button class="carousel-btn carousel-prev" onclick="previousSlide()">
                                <i class="bx bx-chevron-left"></i>
                            </button>
                            <button class="carousel-btn carousel-next" onclick="nextSlide()">
                                <i class="bx bx-chevron-right"></i>
                            </button>

                            <!-- Indicateurs -->
                            <div class="carousel-indicators">
                                @if($giftCard->images && $giftCard->images->count() > 0)
                                @foreach($giftCard->images->take(5) as $index => $image)
                                <div class="indicator {{ $index === 0 ? 'active' : '' }}" onclick="goToSlide({{ $index }})"></div>
                                @endforeach
                                @else
                                @for($i = 0; $i < 5; $i++)
                                    <div class="indicator {{ $i === 0 ? 'active' : '' }}" onclick="goToSlide({{ $i }})">
                            </div>
                            @endfor
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<div class="container py-2">
    <div class="row justify-content-center">
        <div class="col-lg-12 mb-5 mb-lg-0 order-lg-2">
            <div class="sticky-top">
                <div data-aos="fade-up" data-aos-duration="1200" class="mb-1">
                    <h3 class="title">{{ $giftCard->title }}</h3>
                    <span class="price text-danger text-decoration-line-through">{{ number_format($giftCard->old_price, 0, ',', ' ') }}</span>
                    <span class="price text-primary">{{ number_format($giftCard->price, 0, ',', ' ') }}</span>
                    <span class="d-block mb-4">
                        <i class="bx bx-location-plus pe-2 text-primary"></i>{{ $giftCard->partner?->address }}.
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="room-details-area ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-5 mb-lg-0 order-lg-2">
                <div class="sticky-top">
                    @if($giftCard->partner)
                    <h3 class="title mb-4">Contact Partenaire</h3>
                    <div data-aos="fade-up" data-aos-duration="1400" class="agent-contact-inner bg-dark p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="agent-contact-avatar me-3">
                                <img class="img-fluid rounded-circle avatar avatar-lg"
                                    src="{{ bucket($giftCard->partner?->avatar) }}"
                                    alt="{{ $giftCard->partner?->name }}">
                            </div>
                            <div class="agent-contact-name">
                                <h6 class="text-white">{{ $giftCard->partner?->name }}</h6>
                                <span class="text-white">{{ $giftCard->partner?->company_name }}</span>
                            </div>
                        </div>
                        <div class="contact-info mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="phone-contact flex-grow-1 me-3">
                                    <a href="tel:{{ $giftCard->partner?->phone }}" class="btn btn-outline-light btn-sm w-100">
                                        <i class="fas fa-phone-volume pe-2"></i>{{ $giftCard->partner?->phone }}
                                    </a>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="phone-contact flex-grow-1 me-3">
                                    <a href="mailto:{{ $giftCard->partner->email }}" class="btn btn-outline-light btn-sm w-100">
                                        <i class="fas fa-phone-volume pe-2"></i>{{ $giftCard->partner?->email }}
                                    </a>
                                </div>
                            </div>
                            <div class="text-center">
                                <a class="btn btn-link text-primary p-0" href="{{ route('giftcards.index') }}">
                                    Voir toutes les forfaits cadeaux
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row mt-3">
                        <a class="btn style5 btn-purchase w-100" href="{{route('cart.add', $giftCard->id)}}">
                        <i class="bx bx-cart mx-3"></i>    
                        Ajouter au panier Maintenant</a>
                        <a class="btn style5 btn-purchase w-100 mt-3" href="{{ route('giftcards.customize', $giftCard->id) }}">
                            
                        <i class="bx bx-edit mx-3"></i>    
                        Personaliser Ma Carte</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 order-lg-1">
                <div data-aos="fade-up" data-aos-duration="1200" class="room-detail-gallery overflow-hidden">
                    <ul class="nav nav-tabs nav-tabs-02 mb-4" id="pills-tab" role="tablist">
                        <li class="nav-item">
                        
                    </li>
                    </ul>
                </div>

                <!-- Section Détails du forfait avec Toggle -->
                <div data-aos="fade-up" data-aos-duration="1400" class="card-details-section mt-5">
                    <div class="details-header">
                        <hr class="details-line">
                        <div class="details-toggle-wrapper">
                            <h6 class="details-title">Détails du forfait cadeau</h6>
                            <button class="btn btn-sm btn-outline-primary details-toggle-btn" onclick="toggleDetails()">
                                <i class="bx bx-plus" id="toggleIcon"></i>
                            </button>
                        </div>
                        <hr class="details-line">
                    </div>

                    <div class="details-content" id="detailsContent">
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <ul class="room-list list-unstyled">
                                    <li><b>Code:</b> {{ $giftCard->code ?? 'GC' . $giftCard->id }}</li>
                                    <li><b>Prix:</b> {{ number_format($giftCard->price, 0, ',', ' ') }}</li>
                                    <li><b>Catégorie:</b> {{ $giftCard->partner?->category?->name }}</li>
                                    <li><b>Validité:</b> {{ $giftCard->validity_period ?? '12' }} mois</li>
                                    @if($giftCard->discount_percentage)
                                    <li><b>Remise:</b> {{ $giftCard->discount_percentage }}%</li>
                                    @endif
                                </ul>
                            </div>
                            <div class="col-sm-6">
                                <ul class="room-list list-unstyled">
                                    @if($giftCard->partner)
                                    <li><b>Partenaire:</b> {{ $giftCard->partner?->company_name }}</li>
                                    @endif
                                    <li><b>Statut:</b>
                                        @if($giftCard->is_active)
                                        <span class="badge bg-success">Disponible</span>
                                        @else
                                        <span class="badge bg-danger">Indisponible</span>
                                        @endif
                                    </li>
                                    <li><b>Stock:</b> {{ $giftCard->quantity ?? 'Limité' }}</li>
                                    @if($giftCard->expires_at)
                                    <li><b>Expire le:</b> {{ ucfirst(\Carbon\Carbon::parse($giftCard->expires_at)->locale(app()->getLocale())->translatedFormat('j F Y')) }}</li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Séparateur principal -->

                <div data-aos="fade-up" data-aos-duration="1600" class="description-section mt-5">
                    <div class="details-header">
                        <hr class="details-line">
                        <div class="details-toggle-wrapper">
                            <h6 class="details-title">Description</h6>
                            <button class="btn btn-sm btn-outline-primary details-toggle-btn" onclick="toggleDescription()">
                                <i class="bx bx-plus" id="descriptionToggleIcon"></i>
                            </button>
                        </div>
                        <hr class="details-line">
                    </div>

                    <div class="details-content" id="descriptionContent" style="display: none;">
                        <p>{{ $giftCard->description ?? 'Cette forfait cadeau vous offre une expérience exceptionnelle. Profitez de nos services de qualité et découvrez tout ce que nous avons à offrir. Parfaite pour offrir ou se faire plaisir, cette forfait cadeau est votre passeport vers une expérience inoubliable.' }}</p>

                        @if($giftCard->terms_conditions)
                        <div class="mt-4">
                            <h6 class="text-primary">Conditions d'utilisation</h6>
                            <p>{{ $giftCard->terms_conditions }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                @if($giftCard->partner && ($giftCard->partner?->address || $giftCard->partner?->city))
                <!-- Section Localisation avec Toggle -->
                <div data-aos="fade-up" data-aos-duration="2200" class="location-section mt-5">
                    <div class="details-header">
                        <hr class="details-line">
                        <div class="details-toggle-wrapper">
                            <h6 class="details-title">Localisation du Partenaire</h6>
                            <button class="btn btn-sm btn-outline-primary details-toggle-btn" onclick="toggleLocation()">
                                <i class="bx bx-plus" id="locationToggleIcon"></i>
                            </button>
                        </div>
                        <hr class="details-line">
                    </div>

                    <div class="details-content" id="locationContent" style="display: none;">
                        <div class="row">
                            <div class="col-sm-6">
                                <ul class="room-list list-unstyled mb-0">
                                    @if($giftCard->partner?->address)
                                    <li><b>Adresse:</b> {{ $giftCard->partner?->address }}</li>
                                    @endif
                                    @if($giftCard->partner?->city)
                                    <li><b>Ville:</b> {{ $giftCard->partner?->city->name }}</li>
                                    @endif
                                </ul>
                            </div>
                            <div class="col-sm-6">
                                <ul class="room-list list-unstyled mb-0">
                                    @if($giftCard->partner?->city)
                                    <li><b>Pays:</b> {{ $giftCard->partner?->city->country ?? 'Canada' }}</li>
                                    @endif
                                    @if($giftCard->partner?->city)
                                    <li><b>Code Postal:</b> {{ $giftCard->partner?->city->postal_code ?? 'Bp102' }}</li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Section Vous aimerez aussi -->
<section class="similar-cards-section ptb-60 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center mb-5" data-aos="fade-up" data-aos-duration="1200">
                    <h2>Vous aimerez aussi</h2>
                    <p>Découvrez d'autres forfaits cadeaux de la même catégorie</p>
                </div>
            </div>
        </div>


        <div class="row mb-4">
            @foreach ($giftCards as $giftCard)
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="{{ 1400 + ($loop->index * 200) }}">
                <div class="card h-100 giftcard-item shadow rounded">
                    <div class="position-relative">
                        <img class="img-fluid card-image rounded-top"
                            src="{{ bucket($giftCard->image) }}"
                            alt="{{ dtrans('messages.giftcards.image_alt') }}"
                            style="width: 100%; height: 280px; object-fit: cover;">

                        <!-- Prix avec ancien prix barré si applicable -->
                        <div class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-2 px-3 ms-4 d-flex align-items-center gap-2" style="font-size: 1rem;">
                            <div class="d-flex align-items-center gap-1">
                                @if($giftCard->old_price > $giftCard->price)
                                <span class="text-decoration-line-through" style="font-size: 0.8rem;">
                                    {{ number_format($giftCard->old_price, 2) }}CAD
                                </span>
                                @endif
                                <span class="fw-bold">
                                    {{ number_format($giftCard->price, 2) }}CAD
                                </span>
                            </div>
                        </div>

                        <!-- Catégorie du partenaire -->
                        @if($giftCard->partner?->category)
                        <small class="position-absolute top-0 end-0 bg-secondary text-white rounded-bottom-start py-1 px-2"
                            style="font-size: 0.9rem; font-weight: 600;">
                            {{ $giftCard->partner?->category->name }}
                        </small>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-4 mt-2">
                        <!-- Titre et étoiles -->
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0 text-truncate flex-grow-1" style="height: 3rem; line-height: 1.5rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                {{ $giftCard->title }}
                            </h5>
                            <div class="ps-2 d-flex align-items-center" style="min-width: 100px; gap: 2px;">
                                <small class="bx bxs-star text-warning"></small>
                                <small class="bx bxs-star text-warning"></small>
                                <small class="bx bxs-star text-warning"></small>
                                <small class="bx bxs-star text-warning"></small>
                                <small class="bx bxs-star text-warning"></small>
                            </div>
                        </div>

                        <!-- Date d'expiration -->
                        @if($giftCard->expires_at)
                        <div class="mb-2">
                            <span class="text-danger fst-italic d-flex align-items-center gap-1">
                                <i class="bx bx-time text-primary"></i>
                                {{ ucfirst(\Carbon\Carbon::parse($giftCard->expires_at)->locale(app()->getLocale())->translatedFormat('j F Y')) }}
                            </span>
                        </div>
                        @endif

                        <!-- Description -->
                        <p class="card-text card-description flex-grow-1 text-body mb-3" style="height: 2.5rem; line-height: 1.25rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical;">
                            {{ $giftCard->description }}
                        </p>

                        <!-- Boutons d'action -->
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between gap-2">
                                <a href="{{ route('giftcards.show', $giftCard->id) }}" class="btn btn-outline-primary flex-fill text-center">
                                    <i class="bx bx-info-circle me-1"></i> {{ dtrans('messages.giftcards.view_more') }}
                                </a>
                                <a href="{{route('cart.add', $giftCard->id)}}" class="btn btn-primary">
                                    <i class="ri-shopping-cart-fill"></i> {{ dtrans('messages.giftcards.buy') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    /* Styles pour le breadcrumb étendu */
    .breadscrumb-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        position: relative;
        overflow: hidden;
    }

    .breadscrumb-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23000" opacity="0.05"/><circle cx="75" cy="75" r="1" fill="%23000" opacity="0.05"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        pointer-events: none;
    }

    .breadscrumb-contain {
        position: relative;
        z-index: 2;
    }

    /* Carousel dans le breadcrumb */
    .breadcrumb-carousel {
        margin-top: 2rem;
    }

    .carousel-container {
        position: relative;
        width: 100%;
        height: 300px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .carousel-images {
        position: relative;
        width: 100%;
        height: 100%;
    }

    .carousel-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 0.6s ease-in-out;
    }

    .carousel-slide.active {
        opacity: 1;
    }

    .breadcrumb-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Boutons de navigation du carousel */
    .carousel-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.9);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 10;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .carousel-btn:hover {
        background: white;
        transform: translateY(-50%) scale(1.1);
    }

    .carousel-prev {
        left: 20px;
    }

    .carousel-next {
        right: 20px;
    }

    .carousel-btn i {
        font-size: 1.5rem;
        color: #333;
    }

    /* Indicateurs du carousel */
    .carousel-indicators {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 10px;
        z-index: 10;
    }

    .indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid white;
    }

    .indicator.active,
    .indicator:hover {
        background: white;
        transform: scale(1.2);
    }

    /* Section détails avec toggle */
    .card-details-section {
        margin: 2rem 0;
    }

    .details-header {
        display: flex;
        align-items: center;
        position: relative;
    }

    .details-line {
        flex: 1;
        height: 2px;
        background: linear-gradient(to right, #007bff, #0056b3);
        border: none;
        margin: 0;
    }

    .details-toggle-wrapper {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 0 20px;
        background: white;
        padding: 0 15px;
    }

    .details-title {
        margin: 0;
        font-weight: 600;
        color: #2c3e50;
        white-space: nowrap;
    }

    .details-toggle-btn {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: all 0.3s ease;
    }

    .details-toggle-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
    }

    .details-toggle-btn i {
        font-size: 1.2rem;
        transition: transform 0.3s ease;
    }

    .details-toggle-btn.active i {
        transform: rotate(45deg);
    }

    .details-content {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 1rem;
        transition: all 0.3s ease;
    }

    /* Séparateur principal */
    .main-separator {
        height: 3px;
        background: linear-gradient(to right, #007bff, #6f42c1, #e83e8c, #fd7e14);
        border: none;
        border-radius: 2px;
    }

    /* Bouton d'achat amélioré */
    .btn-purchase {
        background: linear-gradient(135deg, #007bff 0%, #000 100%) !important;
        border: none !important;
        color: white !important;
        font-weight: 600;
        padding: 12px 30px;
        border-radius: 25px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
    }

    .btn-purchase:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px #fff;
        background: #000;
    }

    /* Styles pour les cartes similaires améliorés */
    .similar-cards-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }

    .giftcard-item {
        border-radius: 20px !important;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transition: all 0.4s ease;
        border: none !important;
    }

    .giftcard-item:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .giftcard-item .card-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .giftcard-item:hover .card-image {
        transform: scale(1.1);
    }

    .giftcard-item .card-body {
        padding: 1.5rem;
        background: white;
    }

    .giftcard-item .card-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #2c3e50;
        line-height: 1.3;
    }

    .giftcard-item .card-description {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #6c757d;
        margin-bottom: 1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .carousel-container {
            height: 200px;
        }

        .carousel-btn {
            width: 40px;
            height: 40px;
        }

        .carousel-prev {
            left: 10px;
        }

        .carousel-next {
            right: 10px;
        }

        .details-toggle-wrapper {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }

        .details-line {
            display: none;
        }

        .details-header {
            justify-content: center;
        }

        .breadcrumb-carousel {
            margin-top: 1rem;
        }
    }

    @media (max-width: 576px) {
        .carousel-container {
            height: 180px;
            border-radius: 15px;
        }

        .indicator {
            width: 8px;
            height: 8px;
        }

        .ptb-80 {
            padding: 40px 0;
        }
    }

    /* Animation d'entrée pour les cartes */
    @keyframes cardEntrance {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .giftcard-item {
        animation: cardEntrance 0.6s ease-out forwards;
    }

    /* Effet de hover sur les boutons */
    .btn-rounded {
        border-radius: 25px !important;
        padding: 10px 25px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .btn-rounded::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn-rounded:hover::before {
        left: 100%;
    }

    .btn-rounded:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .btn-primary.btn-rounded {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
        border: none !important;
        color: white !important;
    }

    .btn-primary.btn-rounded:hover {
        background: linear-gradient(135deg, #0056b3 0%, #004085 100%) !important;
        color: white !important;
        text-decoration: none !important;
    }

    /* Styles pour les sections */
    .section-title h2 {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 1rem;
        position: relative;
        display: inline-block;
    }

    .section-title h2::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: linear-gradient(to right, #007bff, #0056b3);
        border-radius: 2px;
    }

    .section-title p {
        color: #6c757d;
        font-size: 1.1rem;
        margin-bottom: 0;
    }

    /* Contact partenaire styles améliorés */
    .agent-contact-inner {
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        background: linear-gradient(135deg, #343a40 0%, #495057 100%) !important;
        border: none;
    }

    .phone-contact .btn {
        white-space: nowrap;
        font-size: 0.9rem;
        padding: 8px 12px;
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .phone-contact .btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
    }

    .avatar {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border: 3px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .avatar:hover {
        transform: scale(1.1);
        border-color: rgba(255, 255, 255, 0.5);
    }

    /* Badge styles améliorés */
    .badge {
        font-size: 0.8rem;
        padding: 0.5em 0.75em;
        border-radius: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge.bg-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
    }

    .badge.bg-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%) !important;
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
    }

    /* Styles pour les listes */
    .room-list li {
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .room-list li:hover {
        background: rgba(0, 123, 255, 0.05);
        padding-left: 10px;
        border-radius: 5px;
    }

    .room-list li:last-child {
        border-bottom: none;
    }

    /* Styles pour les titres h6 */
    h6 {
        color: #2c3e50;
        font-weight: 600;
        font-size: 1.1rem;
        position: relative;
        padding-bottom: 0.5rem;
    }

    h6::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 30px;
        height: 2px;
        background: #007bff;
        border-radius: 1px;
    }

    /* Styles pour les méta-données */
    .room-detail-meta {
        background: rgba(0, 123, 255, 0.05);
        padding: 1rem;
        border-radius: 15px;
        border: 1px solid rgba(0, 123, 255, 0.1);
    }

    .room-detail-meta li {
        margin-bottom: 0.5rem;
    }

    .room-detail-meta a {
        color: #495057;
        text-decoration: none;
        transition: all 0.3s ease;
        padding: 0.5rem;
        border-radius: 8px;
    }

    .room-detail-meta a:hover {
        background: rgba(0, 123, 255, 0.1);
        color: #007bff;
        transform: scale(1.05);
    }

    /* Share box styles */
    .share-box {
        position: relative;
    }

    .share-box-social {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        padding: 0.5rem;
        z-index: 100;
        min-width: 200px;
    }

    .share-box:hover .share-box-social {
        display: flex;
        gap: 10px;
        animation: fadeInUp 0.3s ease;
    }

    .share-box-social li a {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: white;
        transition: all 0.3s ease;
    }

    .share-box-social li:nth-child(1) a {
        background: #3b5998;
    }

    .share-box-social li:nth-child(2) a {
        background: #1da1f2;
    }

    .share-box-social li:nth-child(3) a {
        background: #e4405f;
    }

    .share-box-social li:nth-child(4) a {
        background: #0077b5;
    }

    .share-box-social li:nth-child(5) a {
        background: #bd081c;
    }

    .share-box-social li a:hover {
        transform: scale(1.2);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(10px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Loading animation pour les images */
    .breadcrumb-image,
    .card-image {
        transition: opacity 0.3s ease;
    }

    .breadcrumb-image.loading,
    .card-image.loading {
        opacity: 0.7;
        filter: blur(2px);
    }

    /* Focus styles pour l'accessibilité */
    .carousel-btn:focus,
    .indicator:focus,
    .details-toggle-btn:focus {
        outline: 2px solid #007bff;
        outline-offset: 2px;
    }

    /* Print styles */
    @media print {

        .carousel-btn,
        .carousel-indicators,
        .details-toggle-btn,
        .share-box-social {
            display: none !important;
        }

        .details-content {
            display: block !important;
        }
    }

    /* Styles pour les nouvelles sections avec toggle */
    .description-section,
    .location-section {
        margin: 2rem 0;
    }

    /* Responsive pour les boutons d'achat */
    @media (max-width: 767px) {
        .btn-purchase {
            margin-bottom: 1rem;
        }
    }
</style>

<script>
    let currentSlide = 0;
    let totalSlides = 0;
    let slideInterval;

    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.carousel-slide');
        const indicators = document.querySelectorAll('.indicator');
        totalSlides = slides.length;

        // Démarrer le carousel automatique
        startAutoSlide();

        // Arrêter le carousel automatique au hover
        const carouselContainer = document.querySelector('.carousel-container');
        if (carouselContainer) {
            carouselContainer.addEventListener('mouseenter', stopAutoSlide);
            carouselContainer.addEventListener('mouseleave', startAutoSlide);
        }
    });

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateSlide();
    }

    function previousSlide() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        updateSlide();
    }

    function goToSlide(index) {
        currentSlide = index;
        updateSlide();
    }

    function updateSlide() {
        const slides = document.querySelectorAll('.carousel-slide');
        const indicators = document.querySelectorAll('.indicator');

        slides.forEach((slide, index) => {
            slide.classList.toggle('active', index === currentSlide);
        });

        indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', index === currentSlide);
        });
    }

    function startAutoSlide() {
        slideInterval = setInterval(nextSlide, 4000); // Change slide every 4 seconds
    }

    function stopAutoSlide() {
        clearInterval(slideInterval);
    }

    function toggleDetails() {
        const content = document.getElementById('detailsContent');
        const icon = document.getElementById('toggleIcon');
        const button = document.querySelector('.details-toggle-btn');

        if (content.style.display === 'none' || content.style.display === '') {
            content.style.display = 'block';
            icon.className = 'bx bx-minus';
            button.classList.add('active');

            // Animation d'apparition
            content.style.opacity = '0';
            content.style.transform = 'translateY(-20px)';

            setTimeout(() => {
                content.style.opacity = '1';
                content.style.transform = 'translateY(0)';
                content.style.transition = 'all 0.3s ease';
            }, 10);
        } else {
            content.style.opacity = '0';
            content.style.transform = 'translateY(-20px)';

            setTimeout(() => {
                content.style.display = 'none';
                icon.className = 'bx bx-plus';
                button.classList.remove('active');
            }, 300);
        }
    }

    // Gestion du clavier pour l'accessibilité
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            previousSlide();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
        }
    });

    // Lazy loading pour les images
    function lazyLoadImages() {
        const images = document.querySelectorAll('img[data-src]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('loading');
                    imageObserver.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    }

    // Initialiser le lazy loading
    document.addEventListener('DOMContentLoaded', lazyLoadImages);

    // Smooth scroll pour les ancres
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Animation au scroll
    function animateOnScroll() {
        const elements = document.querySelectorAll('[data-aos]');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('aos-animate');
                }
            });
        }, {
            threshold: 0.1
        });

        elements.forEach(element => {
            observer.observe(element);
        });
    }

    document.addEventListener('DOMContentLoaded', animateOnScroll);

    // Gestion des erreurs d'images
    document.addEventListener('DOMContentLoaded', function() {
        const images = document.querySelectorAll('img');
        images.forEach(img => {
            img.addEventListener('error', function() {
                this.src = '{{ asset("assets/img/room/room-1.jpg") }}';
                this.alt = 'Image non disponible';
            });
        });
    });

    // Performance: Précharger les images suivantes
    function preloadNextImages() {
        const slides = document.querySelectorAll('.carousel-slide img');
        const nextIndex = (currentSlide + 1) % totalSlides;
        const prevIndex = (currentSlide - 1 + totalSlides) % totalSlides;

        [nextIndex, prevIndex].forEach(index => {
            if (slides[index] && !slides[index].complete) {
                const img = new Image();
                img.src = slides[index].src;
            }
        });
    }

    // Appeler le préchargement après chaque changement de slide
    document.addEventListener('DOMContentLoaded', function() {
        const observer = new MutationObserver(preloadNextImages);
        const slidesContainer = document.querySelector('.carousel-images');
        if (slidesContainer) {
            observer.observe(slidesContainer, {
                attributes: true,
                subtree: true,
                attributeFilter: ['class']
            });
        }
    });

    // Fonction pour toggle Description
    function toggleDescription() {
        const content = document.getElementById('descriptionContent');
        const icon = document.getElementById('descriptionToggleIcon');
        const button = document.querySelector('.description-section .details-toggle-btn');

        if (content.style.display === 'none' || content.style.display === '') {
            content.style.display = 'block';
            icon.className = 'bx bx-minus';
            button.classList.add('active');

            // Animation d'apparition
            content.style.opacity = '0';
            content.style.transform = 'translateY(-20px)';

            setTimeout(() => {
                content.style.opacity = '1';
                content.style.transform = 'translateY(0)';
                content.style.transition = 'all 0.3s ease';
            }, 10);
        } else {
            content.style.opacity = '0';
            content.style.transform = 'translateY(-20px)';

            setTimeout(() => {
                content.style.display = 'none';
                icon.className = 'bx bx-plus';
                button.classList.remove('active');
            }, 300);
        }
    }

    // Fonction pour toggle Localisation
    function toggleLocation() {
        const content = document.getElementById('locationContent');
        const icon = document.getElementById('locationToggleIcon');
        const button = document.querySelector('.location-section .details-toggle-btn');

        if (content.style.display === 'none' || content.style.display === '') {
            content.style.display = 'block';
            icon.className = 'bx bx-minus';
            button.classList.add('active');

            // Animation d'apparition
            content.style.opacity = '0';
            content.style.transform = 'translateY(-20px)';

            setTimeout(() => {
                content.style.opacity = '1';
                content.style.transform = 'translateY(0)';
                content.style.transition = 'all 0.3s ease';
            }, 10);
        } else {
            content.style.opacity = '0';
            content.style.transform = 'translateY(-20px)';

            setTimeout(() => {
                content.style.display = 'none';
                icon.className = 'bx bx-plus';
                button.classList.remove('active');
            }, 300);
        }
    }
</script>

@endsection