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
                    <h2>Découvrez tous nos partenaires</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                Partenaires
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
        <div class="section-title text-center mb-5" data-aos="fade-up" data-aos-duration="1200">
            
            <p>Explorez notre réseau de partenaires de confiance et leurs forfaits cadeaux exclusives</p>
        </div>

        @forelse($partners->chunk(4) as $chunk)
            <div class="row mb-4" data-aos="fade-up" data-aos-duration="1200">
                @foreach($chunk as $partner)
                    <div class="col-12 col-md-3 d-flex align-items-stretch mb-4">
                        <div class="card shadow rounded overflow-hidden w-100 d-flex flex-column partner-card">
                            <div class="position-relative">
                                <img src="{{bucket($partner->image)}}" class="card-img-top" alt="Image du partenaire {{ $partner->name }}">
                                <small class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-1 px-3 ms-3" style="font-size: 0.85rem;">
                                    {{ $partner->giftCards->count() }} forfait{{ $partner->giftCards->count() > 1 ? 's' : '' }} cadeau{{ $partner->giftCards->count() > 1 ? 'x' : '' }}
                                </small>
                            </div>
                            <div class="card-body d-flex flex-column justify-content-between pt-3">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h5 class="card-title mb-0 text-truncate" style="max-width: 65%;">{{ $partner->name }}</h5>
                                        @if($partner->slug)
                                            <span class="badge bg-primary text-capitalize">{{ $partner->slug }}</span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-wrap mb-3 text-muted small">
                                        <div class="me-3 d-flex align-items-center text-truncate" style="max-width: 120px;">
                                            <i class="bx bx-buildings text-primary me-1"></i>
                                            {{ $partner->company_name ?? 'Entreprise' }}
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <i class="bx bx-map text-primary me-1"></i>
                                            {{ $partner->city->name ?? 'Ville non spécifiée' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('partners.show', $partner->id) }}" class="btn style1 rounded py-2 px-4" onclick="alert('Fonctionnalité en cours de développement')">
                                        Voir les forfaits cadeaux
                                    </a>
                                    @if($partner->website)
                                        <a href="{{ $partner->website }}" target="_blank" class="btn style1 rounded py-2 px-4">
                                            Site web
                                        </a>
                                    @else
                                        <span class="btn style1 rounded py-2 px-4 disabled" style="opacity: 0.6; cursor: not-allowed;">
                                            Plus d'infos
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="row">
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bx bx-store" style="font-size: 4rem; color: var(--bs-muted);"></i>
                        <h4 class="mt-3 text-muted">Aucun partenaire disponible</h4>
                        <p class="text-muted">Il n'y a actuellement aucun partenaire avec des forfaits cadeaux disponibles.</p>
                    </div>
                </div>
            </div>
        @endforelse

        <!-- Pagination -->
       @if($partners->hasPages())
            <div class="row mt-5">
                <div class="col-12">
                    <div class="d-flex justify-content-center" data-aos="fade-up" data-aos-duration="1200">
                        {{-- Ajout de la classe pagination-wrapper sur la nav --}}
                        <nav aria-label="Partners pagination" class="pagination-wrapper">
                            {{-- Ajout de la classe pagination-container sur le div interne --}}
                            <div class="pagination-container">
                                {{ $partners->appends(request()->query())->links('pagination::bootstrap-4') }}
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        @endif

        <!-- Statistiques des partenaires -->
        <div class="row mt-5 pt-4 border-top">
            <div class="col-12">
                <div class="row text-center" data-aos="fade-up" data-aos-duration="1200">
                    <div class="col-6 col-md-3">
                        <div class="stats-item mb-3">
                            <h3 class="text-primary mb-1">{{ $partners->count() }}</h3>
                            <p class="text-muted small mb-0">Partenaires actifs</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stats-item mb-3">
                            <h3 class="text-primary mb-1">{{ $partners->sum(function($partner) { return $partner->giftCards->count(); }) }}</h3>
                            <p class="text-muted small mb-0">Forfaits cadeaux disponibles</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stats-item mb-3">
                            <h3 class="text-primary mb-1">{{ $partners->where('website', '!=', null)->count() }}</h3>
                            <p class="text-muted small mb-0">Avec site web</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stats-item mb-3">
                            <h3 class="text-primary mb-1">{{ $partners->unique('city')->count() }}</h3>
                            <p class="text-muted small mb-0">Villes couvertes</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



