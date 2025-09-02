@extends('layouts.site.layout')
@section('content')

<!-- Breadcrumb Section -->
<section class="breadscrumb-section ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>Nos Forfaits cadeaux actif</h2>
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
            <!-- SIDEBAR - Filtres à gauche -->
            <div class="col-lg-3 col-md-12">
                <aside class="blog-sidebar-area">

                    <!-- Search Widget en temps réel -->
                    <div class="blog-single-widget widget_search" data-aos="fade-up" data-aos-duration="1200" style="border: 3px solid #007bff; padding: 15px;">
                        <h6 class="widget-title">Rechercher</h6>
                        <form class="blog-search" action="{{ route('giftcards.index') }}" method="GET">
                            <input type="text" id="search-input" name="q" placeholder="Les forfaits cadeaux..." value="{{ request('q') }}" class="form-control">
                        </form>
                    </div>

                    <!-- Categories Filter -->
                    <div class="blog-single-widget widget_categories" data-aos="fade-up" data-aos-duration="1400" style="border: 3px solid #007bff; padding: 15px;">
                        <h6 class="widget-title">Catégories</h6>
                        <ul class="category-list">
                            <a href="{{ route('giftcards.index') }}" class="category-filter {{ !request('category') ? 'active' : '' }}" data-category="">
                                Toutes les catégories
                            </a>
                            @if(isset($categories))
                            @foreach($categories as $category)
                            <li>
                                <a href="{{ route('giftcards.index', ['category' => $category->id]) }}"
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
                    <div class="blog-single-widget widget_price_filter" data-aos="fade-up" data-aos-duration="1600" style="border: 3px solid #007bff; padding: 15px;">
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
                                    <input type="number" id="min-price" class="form-control"
                                        value="{{ request('min_price') }}" placeholder="0">
                                </div>
                                <div class="form-group">
                                    <label>Prix maximum (CAD)</label>
                                    <input type="number" id="max-price" class="form-control"
                                        value="{{ request('max_price') }}" placeholder="1000">
                                </div>
                                <button type="button" id="apply-price-filter" class="btn btn-primary btn-rounded btn-sm">Filtrer</button>
                            </div>
                        </form>
                    </div>

                </aside>
            </div>

            <!-- CONTENU PRINCIPAL - Foratits cadeaux à droite -->
            <div class="col-lg-9 col-md-12">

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
                                    <select class="form-control d-inline ms-2" id="sort-select" name="sort" onchange="this.form.submit()" style="width: auto; display: inline-block;">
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
                                <span class="fw-bold" id="results-count">{{ isset($giftCards) ? $giftCards->total() : 0 }} forfaits cadeaux trouvés</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loading Indicator pour les cartes -->
                <div id="cards-loading" class="text-center py-4" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                </div>

                <!-- Gift Cards Grid - À droite de la sidebar -->
                <div id="giftcards-container">
                    @if(isset($giftCards) && $giftCards->count() > 0)
                    <div class="row justify-content-start g-4">
                        @foreach($giftCards->take(6) as $giftCard)
                        <div class="col-lg-6 col-md-6 col-sm-12 giftcard-item">
                            <div class="room-item shadow rounded overflow-hidden d-flex flex-column h-100">
                                <div class="position-relative">
                                    <img class="img-fluid"
                                        src="{{ bucket($giftCard->image) }}"
                                        alt="{{ dtrans('messages.giftcards.image_alt') }}"
                                        style="width: 100%; height: 280px; object-fit: cover;">
                                    <div class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-2 px-3 ms-4 d-flex align-items-center gap-2" style="font-size: 1rem;">
                                        <div class="d-flex align-items-center gap-1">
                                            @if($giftCard->old_price > $giftCard->price)
                                            <span class="text-decoration-line-through" style="font-size: 0.8rem;">
                                                {{ number_format($giftCard->old_price, 2) }}
                                            </span>
                                            @endif
                                            <span class="fw-bold">
                                                {{ number_format($giftCard->price, 2) }}
                                            </span>
                                        </div>
                                    </div>
                                    @if($giftCard->partner?->category)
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
                                        <a href="{{route('cart.add', $giftCard->id)}}" class="btn style1 rounded">
                                            <i class="ri-shopping-cart-fill"></i> {{ dtrans('messages.giftcards.buy') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <!-- No Results -->
                    <div class="no-results text-center py-5" data-aos="fade-up" data-aos-duration="1400">
                        <div class="alert alert-info">
                            <i class="bx bx-gift bx-lg mb-3"></i>
                            <h4>Aucun forfait trouvé</h4>
                            <p>Essayez de modifier vos critères de recherche ou explorez toutes nos catégories.</p>
                            <a href="{{ route('giftcards.index') }}" class="btn btn-primary btn-rounded">
                                Voir tous les forfaits cadeaux
                            </a>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Pagination -->
                <div class="row mt-5">
                    <div class="col-md-12">
                        <div class="pagination-wrapper text-center" data-aos="fade-up" data-aos-duration="1600" id="pagination-container">
                            @if(isset($giftCards))
                            {{ $giftCards->appends(request()->input())->links('vendor.pagination.bootstrap-5') }}
                            @endif
                        </div>
                    </div>
                </div>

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
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
        cursor: pointer;
    }

    .category-list li a:hover,
    .category-list li a.active {
        background: #000;
        color: white;
        transform: translateX(5px);
    }

    .category-list li a .count {
        background: rgba(0, 0, 0, 0.1);
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .category-list li a.active .count {
        background: rgba(255, 255, 255, 0.2);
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
    .search-container {
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #007bff;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #0056b3;
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.2);
    }

    .blog-search input[type="text"] {
        text-align: left;
        font-size: 0.85rem;
        /* Taille réduite pour que le placeholder soit visible */
        padding: 12px 18px;
        /* Plus d'espace horizontal */
        width: 100%;
        border: 2px solid #007bff;
        border-radius: 8px;
    }

    .blog-search input[type="text"]::placeholder {
        text-align: left;
        font-size: 0.8rem;
        /* Taille du placeholder optimisée */
        color: #6c757d;
        opacity: 0.8;
    }

    /* Focus et interactions */
    .blog-search input[type="text"]:focus {
        outline: none;
        border-color: #0056b3;
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.25);
        background-color: #fff;
    }

    /* Quand l'utilisateur tape, le texte reste aligné à gauche */
    .blog-search input[type="text"]:not(:placeholder-shown) {
        text-align: left;
        font-size: 0.9rem;
    }

    /* Responsive - Sur mobile, ajuster encore plus */
    @media (max-width: 768px) {
        .blog-search input[type="text"] {
            font-size: 0.8rem;
            padding: 10px 15px;
        }

        .blog-search input[type="text"]::placeholder {
            font-size: 0.75rem;
        }
    }



    /* Gift Cards Grid - Assurer l'alignement à droite de la sidebar */
    #giftcards-container .row {
        margin: 0;
    }

    .room-item {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
        min-height: 450px;
    }

    .room-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    }

    /* Animation pour l'apparition des cartes */
    .giftcard-item {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s ease;
    }

    .giftcard-item.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* Assurer que les cartes restent bien alignées à droite */
    .col-lg-9 .row .col-lg-6 {
        flex: 0 0 50%;
        max-width: 50%;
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
    @media (max-width: 991px) {
        .col-lg-3 {
            margin-bottom: 2rem;
        }

        .col-lg-9 .row .col-lg-6 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }

    @media (max-width: 768px) {
        .store-filter .row>div {
            margin-bottom: 1rem;
        }

        .results-count {
            text-align: center !important;
        }

        .col-lg-9 .row .col-lg-6 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-input');
        const sortSelect = document.getElementById('sort-select');
        const categoryFilters = document.querySelectorAll('.category-filter');
        const applyPriceBtn = document.getElementById('apply-price-filter');
        const minPriceInput = document.getElementById('min-price');
        const maxPriceInput = document.getElementById('max-price');
        const giftCardsContainer = document.getElementById('giftcards-container');
        const paginationContainer = document.getElementById('pagination-container');
        const resultsCount = document.getElementById('results-count');
        const cardsLoading = document.getElementById('cards-loading');

        let searchTimeout;
        let currentFilters = {
            q: "{{ request('q') }}",
            category: "{{ request('category') }}",
            sort: "{{ request('sort', 'newest') }}",
            min_price: "{{ request('min_price') }}",
            max_price: "{{ request('max_price') }}"
        };

        // Fonction principale pour filtrer les résultats
        function filterResults(showLoading = true) {
            if (showLoading) {
                showCardsLoading();
            }

            // Construire les paramètres de requête
            const params = new URLSearchParams();
            Object.keys(currentFilters).forEach(key => {
                if (currentFilters[key] && currentFilters[key] !== '') {
                    params.append(key, currentFilters[key]);
                }
            });

            fetch(`{{ route('giftcards.index') }}?${params.toString()}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hideCardsLoading();
                    updateResults(data);
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    hideCardsLoading();
                });
        }

        // Mettre à jour les résultats
        function updateResults(data) {
            giftCardsContainer.innerHTML = data.html;
            paginationContainer.innerHTML = data.pagination;
            resultsCount.textContent = `${data.total} forfaits cadeaux trouvés`;

            // Animation d'apparition des cartes
            setTimeout(() => {
                const cards = document.querySelectorAll('.giftcard-item');
                cards.forEach((card, index) => {
                    setTimeout(() => {
                        card.classList.add('show');
                    }, index * 100);
                });
            }, 50);

            // Mettre à jour l'URL sans recharger la page
            const newUrl = new URL(window.location);
            Object.keys(currentFilters).forEach(key => {
                if (currentFilters[key] && currentFilters[key] !== '') {
                    newUrl.searchParams.set(key, currentFilters[key]);
                } else {
                    newUrl.searchParams.delete(key);
                }
            });
            window.history.pushState({}, '', newUrl);
        }

        // Recherche en temps réel (à partir de 3 caractères)
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const query = e.target.value.trim();

                clearTimeout(searchTimeout);

                if (query.length >= 3 || query.length === 0) {
                    searchTimeout = setTimeout(() => {
                        currentFilters.q = query;
                        filterResults();
                    }, 300);
                }
            });
        }

        // Tri
        if (sortSelect) {
            sortSelect.addEventListener('change', function() {
                currentFilters.sort = this.value;
                filterResults();
            });
        }

        // Filtres de catégorie
        categoryFilters.forEach(filter => {
            filter.addEventListener('click', function(e) {
                e.preventDefault();

                // Mettre à jour l'apparence active
                categoryFilters.forEach(f => f.classList.remove('active'));
                this.classList.add('active');

                currentFilters.category = this.dataset.category;
                filterResults();
            });
        });

        // Filtre de prix
        if (applyPriceBtn) {
            applyPriceBtn.addEventListener('click', function() {
                currentFilters.min_price = minPriceInput.value;
                currentFilters.max_price = maxPriceInput.value;
                filterResults();
            });
        }

        // Appliquer le filtre de prix en appuyant sur Entrée
        [minPriceInput, maxPriceInput].forEach(input => {
            if (input) {
                input.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        applyPriceBtn.click();
                    }
                });
            }
        });

        // Fonctions utilitaires
        function showCardsLoading() {
            cardsLoading.style.display = 'block';
            giftCardsContainer.style.opacity = '0.5';
        }

        function hideCardsLoading() {
            cardsLoading.style.display = 'none';
            giftCardsContainer.style.opacity = '1';
        }

        // Animation initiale des cartes
        setTimeout(() => {
            const cards = document.querySelectorAll('.giftcard-item');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('show');
                }, index * 100);
            });
        }, 100);
    });
</script>

@endsection