@extends('layouts.site.layout')
@push('styles')
    <link href="{{ asset('css/partners.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="breadscrumb-section ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>Forfaits cadeaux - {{ $partner->name }}</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('partners') }}">Partenaires</a>
                            </li>
                            <li class="breadcrumb-item active">
                                {{ $partner->name }}
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="partners-section pb-60 pt-60">
    <div class="container">
        <!-- En-tête du partenaire -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="{{ asset('assets/img/room/room-1.jpg') }}"  class="img-fluid h-100 object-cover" alt="Image du partenaire {{ $partner->name }}">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h3 class="card-title mb-0">{{ $partner->name }}</h3>
                                    @if($partner->slug)
                                        <span class="badge bg-primary text-capitalize fs-6">{{ $partner->slug }}</span>
                                    @endif
                                </div>
                                
                                <div class="row text-muted mb-3">
                                    <div class="col-md-6 mb-2">
                                        <i class="bx bx-buildings text-primary me-2"></i>
                                        <strong>Entreprise:</strong> {{ $partner->company_name ?? 'Non spécifiée' }}
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <i class="bx bx-map text-primary me-2"></i>
                                        <strong>Ville:</strong> {{ $partner->city->name ?? 'Non spécifiée' }}
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <i class="bx bx-map text-primary me-2"></i>
                                        <strong>Addresse:</strong> {{ $partner->address ?? 'Non spécifiée' }}
                                    </div>
                                    @if($partner->website)
                                    <div class="col-md-6 mb-2">
                                        <i class="bx bx-globe text-primary me-2"></i>
                                        <a href="{{ $partner->website }}" target="_blank" class="text-decoration-none">
                                            Visiter le site web
                                        </a>
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-light text-primary me-3">
                                        <i class="bx bx-gift me-1"></i>
                                        {{ $giftCards->total() }} forfait{{ $giftCards->total() > 1 ? 's' : '' }} cadeau{{ $giftCards->total() > 1 ? 'x' : '' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section titre des cartes -->
        <div class="section-title text-center mb-5" data-aos="fade-up" data-aos-duration="1200">
            <h4>Forfaits cadeaux disponibles</h4>
            <p>Découvrez toutes les forfaits cadeaux proposées par {{ $partner->name }}</p>
        </div>

        <!-- Grille des forfaits cadeaux -->
        <div class="row justify-content-center g-4"> {{-- This row will contain all gift cards --}}
            @forelse($giftCards as $giftCard)
                {{-- Each gift card will be a column in the row --}}
                <div class="col-lg-4 col-md-6 col-sm-6 d-flex">
                    <div class="room-item shadow rounded overflow-hidden d-flex flex-column w-100">
                        <div class="position-relative">
                            <img class="img-fluid" src="{{asset('assets/img/room/room-1.jpg')}}" alt="{{ dtrans('messages.giftcards.image_alt') }}" style="width: 100%; height: auto;">
                            <small class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-1 px-3 ms-4" style="font-size: 1rem;">
                                🎁 {{ dtrans('messages.giftcards.label') }}
                            </small>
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
                                @if($giftCard->old_price > $giftCard->price)
                                <span class="text-decoration-line-through text-muted small">
                                    {{ number_format($giftCard->old_price, 2) }}CAD
                                </span>
                                @endif
                                <span class="fw-bold text-white px-2 py-1 rounded bg-primary">
                                    {{ number_format($giftCard->price, 2) }}CAD
                                </span>
                            </div>
                            <div class="features d-flex mb-3 flex-wrap gap-3">
                                <span class="border-end pe-3"><i class="bx bx-package text-primary me-2"></i>: {{ $giftCard->quantity }}</span>
                                @if($giftCard->expires_at)
                                <span class="text-danger fst-italic d-flex align-items-center gap-1">
                                    <i class="bx bx-time text-primary"></i>
                                    {{ ucfirst(\Carbon\Carbon::parse($giftCard->expires_at)->locale(app()->getLocale())->translatedFormat('j F Y')) }}
                                </span>
                                @endif
                            </div>
                            <p class="text-body mb-3" style="height: 2.5rem; line-height: 1.25rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical;">
                                {{ $giftCard->description }} 
                            </p>
                            <div class="d-flex justify-content-between gap-5 mt-auto">
                                <a href="{{ route('giftcards.show', $giftCard->id) }}" class="btn style1 rounded py-2 px-4 flex-fill text-center">
                                    <i class="bx bx-info-circle me-1"></i> {{ dtrans('messages.giftcards.view_more') }}
                                </a>
                                <form action="{{route('cart.store')}}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $giftCard->id }}">
                                    <button type="submit" class="btn style1 rounded py-2 px-4 flex-fill text-center"><i class="ri-shopping-cart-fill"></i>  {{ dtrans('messages.giftcards.buy') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bx bx-gift" style="font-size: 4rem; color: var(--bs-muted);"></i>
                        <h4 class="mt-3 text-muted">Aucun forfait cadeau disponible</h4>
                        <p class="text-muted">Ce partenaire n'a actuellement aucune forfait cadeau disponible.</p>
                        <a href="{{ route('partners') }}" class="btn style1 mt-3">
                            <i class="bx bx-arrow-back me-2"></i>
                            Retour aux partenaires
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($giftCards->hasPages())
            <div class="row mt-5">
                <div class="col-12">
                    <div class="d-flex justify-content-center" data-aos="fade-up" data-aos-duration="1200">
                        <nav aria-label="Gift cards pagination" class="pagination-wrapper">
                            <div class="pagination-container">
                                {{ $giftCards->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        @endif

        <!-- Statistiques des forfaits cadeaux -->
        <div class="row mt-5 pt-4 border-top">
            <div class="col-12">
                <div class="row text-center" data-aos="fade-up" data-aos-duration="1200">
                    <div class="col-6 col-md-3">
                        <div class="stats-item mb-3">
                            <h3 class="text-primary mb-1">{{ $giftCards->total() }}</h3>
                            <p class="text-muted small mb-0">forfaits cadeaux disponibles</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stats-item mb-3">
                            <h3 class="text-primary mb-1">{{ $giftCards->where('stock', '>', 0)->count() }}</h3>
                            <p class="text-muted small mb-0">En stock</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stats-item mb-3">
                            <h3 class="text-primary mb-1">{{ $giftCards->whereNotNull('price')->min('price') ? number_format($giftCards->whereNotNull('price')->min('price'), 0, ',', ' ') : '0' }}</h3>
                            <p class="text-muted small mb-0">Prix minimum (Euro)</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stats-item mb-3">
                            <h3 class="text-primary mb-1">{{ $giftCards->whereNotNull('price')->max('price') ? number_format($giftCards->whereNotNull('price')->max('price'), 0, ',', ' ') : '0' }}</h3>
                            <p class="text-muted small mb-0">Prix maximum (Euro)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bouton retour -->
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="{{ route('partners') }}" class="btn style1 rounded py-2 px-4">
                    <i class="bx bx-arrow-back me-2"></i>
                    Retour à tous les partenaires
                </a>
            </div>
        </div>
    </div>
</div>
@endsection