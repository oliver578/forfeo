@extends('layouts.site.layout')
@section('content')

<!-- Breadcrumb Section -->
<section class="breadscrumb-section ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>Nos Forfaits cadeaux</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Forfaits cadeaux</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content Section -->
<div class="section pt-60">
    <div class="container">
        <div class="row">
            <!-- ASIDE - Sidebar -->
            <div class="col-md-3">
                <aside class="blog-sidebar-area">
                    
                    <!-- Search Widget -->
                    <div class="blog-single-widget widget_search" data-aos="fade-up" data-aos-duration="1200" style="border: 3px solid #007bff; padding: 15px;">
                        <h6 class="widget-title">Rechercher </h6>
                        <form class="blog-search" action="{{ route('giftcards.index') }}" method="GET">
                            <input type="text" name="q" placeholder="Les forfaits cadeaux..." value="{{ request('q') }}" class="form-control">
                        </form>
                    </div>

                    <!-- Categories Filter -->
                    <div class="blog-single-widget widget_categories" data-aos="fade-up" data-aos-duration="1400" style="border: 3px solid #007bff; padding: 15px;">
                        <h6 class="widget-title">Toutes les Catégories</h6>
                        <ul class="category-list">
                            
                                <a href="{{ route('giftcards.index') }}" class="{{ !request('category') ? 'active' : '' }}">
                                    Toutes les catégories
                                </a>
                            
                            @if(isset($categories))
                                @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('giftcards', ['category' => $category->id]) }}" 
                                       class="{{ request('category') == $category->id ? 'active' : '' }}">
                                        {{ $category->name }}
                                        <span class="count">({{ $category->gift_cards_count ?? 0 }})</span>
                                    </a>
                                </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>

                    <!-- Price Filter -->
                    <div class="blog-single-widget widget_price_filter" data-aos="fade-up" data-aos-duration="1600">
                        <h6 class="widget-title">Filtrer par Prix</h6>
                        <form action="{{ route('giftcards.index') }}" method="GET" class="price-filter-form">
                            @if(request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                            @if(request('q'))
                                <input type="hidden" name="q" value="{{ request('q') }}">
                            @endif
                            
                            <div class="price-range-inputs">
                                <div class="form-group">
                                    <label>Prix minimum (CAD)</label>
                                    <input type="number" name="min_price" class="form-control" 
                                           value="{{ request('min_price') }}" placeholder="0">
                                </div>
                                <div class="form-group">
                                    <label>Prix maximum (CAD)</label>
                                    <input type="number" name="max_price" class="form-control" 
                                           value="{{ request('max_price') }}" placeholder="1000">
                                </div>
                                <button type="submit" class="btn btn-primary btn-rounded btn-sm">Filtrer</button>
                            </div>
                        </form>
                    </div>

                </aside>
            </div>

            <!-- MAIN Content -->
            <div class="col-md-9">
                
                <!-- Store Top Filter -->
                <div class="store-filter clearfix mb-4" data-aos="fade-up" data-aos-duration="1200">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="sort-filter">
                                <span class="text-uppercase fw-bold">Trier Par:</span>
                                <form action="{{ route('giftcards.index') }}" method="GET" class="d-inline">
                                    @if(request('category'))
                                        <input type="hidden" name="category" value="{{ request('category') }}">
                                    @endif
                                    @if(request('q'))
                                        <input type="hidden" name="q" value="{{ request('q') }}">
                                    @endif
                                    @if(request('min_price'))
                                        <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                                    @endif
                                    @if(request('max_price'))
                                        <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                                    @endif
                                    <select class="form-control d-inline ms-2" name="sort" onchange="this.form.submit()" style="width: auto; display: inline-block;">
                                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nom A-Z</option>
                                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nom Z-A</option>
                                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Plus récent</option>
                                    </select>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="results-count text-end">
                                <span class="fw-bold">{{ isset($giftCards) ? $giftCards->total() : 132 }} forfaits cadeaux trouvées</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gift Cards Grid - 2 par ligne -->
                @if(isset($giftCards) && $giftCards->count() > 0)
                    <div class="row justify-content-center g-4 d-flex align-items-stretch">
                        @foreach($giftCards->take(6) as $giftCard)
                        <div class="col-lg-6 col-md-6 col-sm-12 d-flex">
                            <div class="room-item shadow rounded overflow-hidden d-flex flex-column w-100">
                                <div class="position-relative">
                                    <img class="img-fluid" 
                                         src="{{ bucket($giftCard->image) }}" 
                                         alt="{{ dtrans('messages.giftcards.image_alt') }}" 
                                         style="width: 100%; height: 280px; object-fit: cover;">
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
                                    @if($giftCard->partner->category)
                                        <span class="position-absolute top-0 end-0 bg-secondary text-white rounded-bottom-start py-1 px-2" 
                                              style="font-size: 0.9rem; font-weight: 600;">
                                            {{ $giftCard->partner->category->name }}
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4 mt-2 d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h5 class="mb-0 text-truncate" style="height: 3rem; line-height: 1.5rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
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
                                    <div class="mb-2 d-flex align-items-center gap-2">
                                        <div class="features d-flex flex-wrap gap-3">
                                            @if($giftCard->expires_at)
                                            <span class="text-danger fst-italic d-flex align-items-center gap-1">
                                                <i class="bx bx-time text-primary"></i>
                                                {{ ucfirst(\Carbon\Carbon::parse($giftCard->expires_at)->locale(app()->getLocale())->translatedFormat('j F Y')) }}
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="text-body mb-3" style="height: 2.5rem; line-height: 1.25rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical;">
                                        {{ $giftCard->description }}
                                    </p>
                                    <div class="d-flex justify-content-between gap-2 mt-auto">
                                        <a href="{{ route('giftcards.show', $giftCard->id) }}" class="btn style1 rounded py-2 px-3 flex-fill text-center">
                                            <i class="bx bx-info-circle me-1"></i> {{ dtrans('messages.giftcards.view_more') }}
                                        </a>
                                        <a href="booking-form.html" class="btn style1 rounded py-2 px-3 flex-fill text-center">
                                            <i class="bx bx-shopping-cart me-1"></i> {{ dtrans('messages.giftcards.buy') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="row mt-5">
                        <div class="col-md-12">
                            <div class="pagination-wrapper text-center" data-aos="fade-up" data-aos-duration="1600">
                                {{ $giftCards->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>

                @else
                    <!-- No Results -->
                    <div class="no-results text-center py-5" data-aos="fade-up" data-aos-duration="1400">
                        <div class="alert alert-info">
                            <i class="bx bx-gift bx-lg mb-3"></i>
                            <h4>Aucune forfait cadeau trouvée</h4>
                            <p>Essayez de modifier vos critères de recherche ou explorez toutes nos catégories.</p>
                            <a href="{{ route('giftcards.index') }}" class="btn btn-primary btn-rounded">
                                Voir toutes les forfaits cadeaux
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

<style>
/* Store Filter */
.store-filter {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 2rem;
    border: 2px solid #dee2e6;
}

.sort-filter select {
    padding: 8px 15px;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.results-count {
    font-weight: 600;
    color: #495057;
    font-size: 1.1rem;
}

/* Sidebar Styling avec bordures épaisses */
.blog-single-widget {
    background: #fff;
    border-radius: 10px;
    margin-bottom: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.widget-title {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    color: #2c3e50;
    border-bottom: 3px solid #007bff;
    padding-bottom: 0.5rem;
}

.category-list {
    list-style: none;
    padding: 0;
}

.category-list li {
    margin-bottom: 0.8rem;
}

.category-list li a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 18px;
    color: #495057;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.category-list li a:hover,
.category-list li a.active {
    background: #000;
    color: white;
    transform: translateX(5px);
}

.category-list li a .count {
    background: rgba(0,0,0,0.1);
    padding: 3px 10px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.category-list li a.active .count {
    background: rgba(255,255,255,0.2);
}

/* Price Filter */
.price-filter-form .form-group {
    margin-bottom: 1.2rem;
}

.price-filter-form label {
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #495057;
}

.price-filter-form .form-control {
    border-radius: 8px;
    border: 2px solid #ddd;
    padding: 10px 15px;
}

/* Search */
.blog-search input {
    width: 100%;
    padding: 15px 20px;
    border: 2px solid #007bff;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.blog-search input:focus {
    outline: none;
    border-color: #0056b3;
    box-shadow: 0 0 10px rgba(0,123,255,0.2);
}

/* Gift Cards Grid - Deux cartes par ligne */
.room-item {
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
    min-height: 450px;
}

.room-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

/* Configuration pour 2 cartes par ligne sur desktop */
@media (min-width: 992px) {
    .col-lg-6 {
        max-width: 48%;
        flex: 0 0 48%;
        margin-right: 4%;
    }
    .col-lg-6:nth-child(2n) {
        margin-right: 0;
    }
}


.btn.style2 {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    border: none;
    color: white;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn.style2:hover {
    background: linear-gradient(135deg, #1e7e34 0%, #155724 100%);
    transform: translateY(-2px);
    color: white;
}

.btn-rounded {
    border-radius: 25px !important;
    padding: 10px 20px;
    font-weight: 500;
}

/* Responsive */
@media (max-width: 992px) {
    .col-lg-6 {
        max-width: 100%;
        flex: 0 0 100%;
        margin-right: 0;
    }
}

@media (max-width: 768px) {
    .store-filter .row > div {
        margin-bottom: 1rem;
    }
    
    .results-count {
        text-align: center !important;
    }
}
</style>

@endsection