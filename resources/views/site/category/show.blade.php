@extends('layouts.site.layout')
@section('content')

<section class="breadscrumb-section ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>{{ $category->name }}</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                Categories
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="category-content-area pt-60 pb-60">
    <div class="container">
        <div class="row">
            <!-- Sidebar Gauche -->
            <div class="col-lg-3 col-md-4">
                <aside class="category-sidebar">
                    <!-- Catégorie Actuelle -->
                    <div class="sidebar-widget current-category-widget" data-aos="fade-up" data-aos-duration="1200">
                        <div class="current-category-card">
                            <div class="category-image">
                                <img src="{{ bucket($category->image) }}" alt="{{ $category->name }}">
                            </div>
                            <h4 class="category-name">{{ $category->name }}</h4>
                            <p class="category-count">{{ $giftCards->total() }} carte(s) disponible(s)</p>
                        </div>
                    </div>

                    <!-- Autres Catégories -->
                    <div class="sidebar-widget categories-widget" data-aos="fade-up" data-aos-duration="1400">
                        <h6 class="widget-title">Autres Catégories</h6>
                        <ul class="categories-list">
                            @php
                                $otherCategories = \App\Models\Category::with('giftCards')
                                    ->whereHas('giftCards', function ($query) {
                            $query->active()->partnerValidated()->notExpired()->inStock();
                                    })
                                    ->where('id', '!=', $category->id)
                                    ->orderBy('name')
                                    ->get();
                            @endphp
                            @forelse($otherCategories as $otherCategory)
                            <li>
                                <a href="{{ route('categories.show', $otherCategory->id) }}" class="category-link">
                                    <span class="category-name">{{ $otherCategory->name }}</span>
                                    <span class="category-count">({{ $otherCategory->giftCards->count() }})</span>
                                </a>
                            </li>
                            @empty
                            <li class="no-categories">Aucune autre catégorie disponible</li>
                            @endforelse
                        </ul>
                    </div>
                </aside>
            </div>

            <!-- Contenu Principal -->
            <div class="col-lg-9 col-md-8">
                <div class="category-main-content">
                    <!-- En-tête de la catégorie -->
                    <div class="category-header" data-aos="fade-up" data-aos-duration="1200">
                        <h3>Forfaits cadeaux - {{ $category->name }}</h3>
                        <p class="category-description">
                            Découvrez notre sélection de forfaits cadeaux dans la catégorie {{ $category->name }}. 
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
                                                <span class="old-price">{{ number_format($giftCard->old_price, 2) }}  </span>
                                            @endif
                                            <span class="current-price">{{ number_format($giftCard->price, 2) }}  </span>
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
                                            <a href="{{ route('giftcards.show', $giftCard->id) }}" class="btn style1 rounded py-2 px-3 flex-fill text-center">
                                                <i class="bx bx-info-circle"></i>
                                                {{ dtrans('messages.giftcards.view_more') }}
                                            </a>
                                            <a href="{{route('cart.add', $giftCard->id)}}" class="btn style1 rounded">
                                                <i class="bx bx-shopping-cart"></i>
                                                {{ dtrans('messages.giftcards.buy') }}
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
                        <div class="no-giftcards" data-aos="fade-up" data-aos-duration="1400">
                            <div class="empty-state">
                                <i class="bx bx-gift"></i>
                                <h4>Aucun forfait cadeau disponible</h4>
                                <p>Il n'y a actuellement aucun forfait cadeau disponible dans cette catégorie.</p>
                                <a href="{{ route('giftcards.index') }}" class="btn btn-primary">
                                    Voir tout les forfaits cadeaux
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('category')
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
@endpush
@endsection