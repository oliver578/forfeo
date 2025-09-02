@extends('layouts.site.layout')
@section('content')

<section class="breadscrumb-section ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>{{ $partner->name }}</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                Etablissements locaux
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $partner->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="partner-content-area pt-60 pb-60">
    <div class="container">
        <div class="row">
            <!-- Sidebar Gauche -->
            <div class="col-lg-3 col-md-4">
                <aside class="partner-sidebar">
                    <!-- Catégorie Actuelle -->
                    <div class="sidebar-widget current-partner-widget" data-aos="fade-up" data-aos-duration="1200">
                        <div class="current-partner-card">
                            <div class="partner-image">
                                <img src="{{ bucket($partner->image) }}" alt="{{ $partner->name }}">
                            </div>
                            <h4 class="partner-name">{{ $partner->name }}</h4>
                            <p class="partner-count">{{ $giftCards->count() }} forfaits(s) disponible(s)</p>
                        </div>
                    </div>

                    <!-- Autres Catégories -->
                    <div class="sidebar-widget partners-widget" data-aos="fade-up" data-aos-duration="1400">
                        <h6 class="widget-title">Autres établissements</h6>
                        <ul class="partners-list">
                            @php
                            $otherPartners = \App\Models\Partner::with('giftCards')
                            ->whereHas('giftCards', function ($query) {
                            $query->active()->partnerValidated()->notExpired()->inStock();
                            })
                            ->where('id', '!=', $partner->id)
                            ->orderBy('name')
                            ->get();
                            @endphp
                            @forelse($otherPartners as $otherPartner)
                            <li>
                                <a href="{{ route('partners.show', $otherPartner->id) }}" class="partner-link">
                                    <span class="partner-name">{{ $otherPartner->name }}</span>
                                    <span class="partner-count">({{ $otherPartner->giftCards->count() }})</span>
                                </a>
                            </li>
                            @empty
                            <li class="no-partners">Aucun autre établissement disponible</li>
                            @endforelse
                        </ul>
                    </div>
                </aside>
            </div>

            <!-- Contenu Principal -->
            <div class="col-lg-9 col-md-8">
                <div class="partner-main-content">
                    <!-- En-tête de la établissement -->
                    <div class="partner-header" data-aos="fade-up" data-aos-duration="1200">
                        <h3>Forfaits cadeaux - {{ $partner->name }}</h3>
                        <p class="partner-description">
                            Découvrez notre sélection de forfaits cadeaux dans la établissement {{ $partner->name }}.
                            Des offres exceptionnelles vous attendent pour satisfaire tous vos besoins.
                        </p>
                    </div>

                    @if($giftCards->count() > 0)
                    <!-- Grille des forfaits cadeaux -->
                    <div class="giftcards-grid" data-aos="fade-up" data-aos-duration="1400">
                        @foreach($giftCards as $giftCard)
                        <div class="giftcard-item">
                            <div class="giftcard-inner">
                                <div class="giftcard-image">
                                    <img src="{{ asset('assets/img/room/room-1.jpg') }}" alt="{{ $giftCard->title }}">
                                    <div class="giftcard-badge">
                                        🎁 {{ dtrans('messages.giftcards.label') }}
                                    </div>
                                </div>

                                <div class="giftcard-content">
                                    <div class="giftcard-header">
                                        <h5 class="giftcard-title">{{ $giftCard->title }}</h5>
                                        <div class="giftcard-rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bx bxs-star"></i>
                                                @endfor
                                        </div>
                                    </div>

                                    <div class="giftcard-price">
                                        @if($giftCard->old_price > $giftCard->price)
                                        <span class="old-price">{{ number_format($giftCard->old_price, 2) }}CAD</span>
                                        @endif
                                        <span class="current-price">{{ number_format($giftCard->price, 2) }}CAD</span>
                                    </div>

                                    <div class="giftcard-info">
                                        <div class="info-item">
                                            <i class="bx bx-package"></i>
                                            <span>Quantité: {{ $giftCard->quantity }}</span>
                                        </div>
                                        @if($giftCard->expires_at)
                                        <div class="info-item expiry">
                                            <i class="bx bx-time"></i>
                                            <span>Expire le {{ ucfirst(\Carbon\Carbon::parse($giftCard->expires_at)->locale(app()->getLocale())->translatedFormat('j M Y')) }}</span>
                                        </div>
                                        @endif
                                    </div>

                                    <p class="giftcard-description">{{ $giftCard->description }}</p>

                                    <div class="giftcard-actions">
                                        <a href="{{ route('giftcards.show', $giftCard->id) }}" class="btn btn-outline">
                                            <i class="bx bx-info-circle"></i>
                                            {{ dtrans('messages.giftcards.view_more') }}
                                        </a>
                                <a href="{{route('cart.add', $giftCard->id)}}" class="btn style1 rounded">
                                    <i class="ri-shopping-cart-fill"></i> {{ dtrans('messages.giftcards.buy') }}
                                </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div>
                        {{ $giftCards->links('vendor.pagination.bootstrap-5') }}
                    </div>
                    @else
                    <!-- Aucune forfait cadeau -->
                    <div class="no-giftcards" data-aos="fade-up" data-aos-duration="1400">
                        <div class="empty-state">
                            <i class="bx bx-gift"></i>
                            <h4>Aucune forfait cadeau disponible</h4>
                            <p>Il n'y a actuellement aucune forfait cadeau disponible dans cette établissement.</p>
                            <a href="{{ route('partners.index') }}" class="btn btn-primary">
                                Voir toutes les établissements
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styles généraux */
    .partner-content-area {
        background-color: #f8f9fa;
    }

    /* Sidebar Styles */
    .partner-sidebar {
        background: white;
        border-radius: 15px;
        padding: 0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .sidebar-widget {
        padding: 25px;
        border-bottom: 1px solid #e9ecef;
    }

    .sidebar-widget:last-child {
        border-bottom: none;
    }

    .widget-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #007bff;
    }

    /* Catégorie actuelle */
    .current-partner-card {
        text-align: center;
    }

    .partner-image {
        width: 80px;
        height: 80px;
        margin: 0 auto 15px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #007bff;
    }

    .partner-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .current-partner-card .partner-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 8px;
    }

    .current-partner-card .partner-count {
        color: #6c757d;
        font-size: 0.9rem;
        margin: 0;
    }

    /* Liste des autres établissements */
    .partners-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .partners-list li {
        margin-bottom: 8px;
    }

    .partner-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 15px;
        background: #f8f9fa;
        border-radius: 8px;
        text-decoration: none;
        color: #495057;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .partner-link:hover {
        background: #007bff;
        color: white;
        text-decoration: none;
        border-left-color: #0056b3;
        transform: translateX(5px);
    }

    .partner-count {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 500;
    }

    .partner-link:hover .partner-count {
        color: rgba(255, 255, 255, 0.8);
    }

    .no-partners {
        text-align: center;
        color: #6c757d;
        font-style: italic;
        padding: 20px;
    }

    /* Contenu principal */
    .partner-main-content {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .partner-header {
        margin-bottom: 30px;
        text-align: center;
    }

    .partner-header h3 {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 15px;
    }

    .partner-description {
        font-size: 1.1rem;
        color: #6c757d;
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Grille des forfaits cadeaux */
    .giftcards-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
        margin-bottom: 40px;
    }

    .giftcard-item {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }

    .giftcard-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .giftcard-inner {
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .giftcard-image {
        position: relative;
        height: 180px;
        overflow: hidden;
    }

    .giftcard-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .giftcard-item:hover .giftcard-image img {
        transform: scale(1.05);
    }

    .giftcard-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #007bff;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .giftcard-content {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .giftcard-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .giftcard-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
        flex: 1;
        margin-right: 10px;
        line-height: 1.3;
    }

    .giftcard-rating {
        display: flex;
        gap: 2px;
    }

    .giftcard-rating .bxs-star {
        color: #ffc107;
        font-size: 0.9rem;
    }

    .giftcard-price {
        margin-bottom: 15px;
    }

    .old-price {
        text-decoration: line-through;
        color: #6c757d;
        font-size: 0.9rem;
        margin-right: 8px;
    }

    .current-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: #007bff;
    }

    .giftcard-info {
        margin-bottom: 15px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 0.9rem;
        color: #6c757d;
    }

    .info-item i {
        color: #007bff;
        font-size: 1rem;
    }

    .info-item.expiry {
        color: #dc3545;
    }

    .info-item.expiry i {
        color: #dc3545;
    }

    .giftcard-description {
        font-size: 0.9rem;
        color: #6c757d;
        line-height: 1.5;
        margin-bottom: 20px;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .giftcard-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: auto;
    }

    .btn {
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .btn-outline {
        background: transparent;
        color: #007bff;
        border: 1px solid #007bff;
    }

    .btn-outline:hover {
        background: #007bff;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    /* État vide */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state i {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .empty-state h4 {
        font-size: 1.5rem;
        color: #495057;
        margin-bottom: 15px;
    }

    .empty-state p {
        color: #6c757d;
        margin-bottom: 25px;
    }

    /* Pagination */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 30px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .giftcards-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .partner-main-content {
            padding: 20px;
            margin-top: 20px;
        }
    }

    @media (max-width: 768px) {
        .partner-header h3 {
            font-size: 1.5rem;
        }

        .partner-description {
            font-size: 1rem;
        }

        .giftcard-actions {
            grid-template-columns: 1fr;
        }

        .sidebar-widget {
            padding: 20px;
        }
    }

    @media (max-width: 576px) {
        .partner-main-content {
            padding: 15px;
        }

        .giftcard-content {
            padding: 15px;
        }

        .giftcard-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .giftcard-rating {
            align-self: flex-end;
        }
    }
</style>

@endsection