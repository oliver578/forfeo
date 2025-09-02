@extends('partner.layouts.layout')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0 text-dark fw-bold">Détails du forfait cadeau</h1>
                    <p class="text-muted mb-0">Gestion et informations détaillées</p>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('partner.giftcards.index') }}" class="text-decoration-none">Forfaits cadeaux</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Détails</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Card Details -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <!-- Image Section -->
                    <div class="row mb-4">
                        <div class="col-md-5">
                            <div class="position-relative">
                                @if ($giftcard->image)
                                    <img src="{{ bucket($giftcard->image) }}" 
                                         class="img-fluid rounded-3 w-100" 
                                         alt="{{ $giftcard->title }}" 
                                         style="height: 280px; object-fit: cover;">
                                    @if($giftcard->is_active)
                                        <span class="position-absolute top-0 end-0 m-2 badge bg-success">Actif</span>
                                    @else
                                        <span class="position-absolute top-0 end-0 m-2 badge bg-danger">Inactif</span>
                                    @endif
                                @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 280px;">
                                        <div class="text-center">
                                            <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                            <p class="text-muted mb-0">Aucune image disponible</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <h3 class="h4 fw-bold text-dark mb-3">{{ $giftcard->title }}</h3>
                                    <p class="text-muted lh-base">{{ $giftcard->description }}</p>
                                </div>
                                
                                <!-- Price Section -->
                                <div class="mt-3">
                                    <div class="d-flex align-items-center mb-2">
                                        @if($giftcard->old_price > $giftcard->price)
                                            <span class="text-decoration-line-through text-muted me-3 fs-5">{{ number_format($giftcard->old_price, 2) }} CAD</span>
                                            <span class="badge bg-danger me-2">
                                                -{{ round((($giftcard->old_price - $giftcard->price) / $giftcard->old_price) * 100) }}%
                                            </span>
                                        @endif
                                    </div>
                                    <h4 class="text-primary fw-bold mb-0">{{ number_format($giftcard->price, 2) }} CAD</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details Grid -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-boxes text-primary me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Quantité disponible</small>
                                        <span class="fw-semibold">{{ $giftcard->quantity }} unités</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar-alt text-warning me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Date d'expiration</small>
                                        <span class="fw-semibold">
                                            {{ $giftcard->expires_at ? \Carbon\Carbon::parse($giftcard->expires_at)->format('d/m/Y') : 'Aucune limite' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if($giftcard->document_id)
                        <div class="col-md-12">
                            <div class="p-3 bg-light rounded-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file-alt text-info me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Document ID</small>
                                        <span class="fw-semibold font-monospace">{{ $giftcard->document_id }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="{{ route('partner.giftcards.edit', $giftcard->id) }}" 
                           class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-edit me-2"></i>Modifier le forfait
                        </a>
                        
                        <button type="button" 
                                class="btn btn-outline-danger btn-lg" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal">
                            <i class="fas fa-trash me-2"></i>Supprimer le forfait
                        </button>
                        
                        <hr class="my-2">
                        
                        <a href="{{ route('partner.giftcards.index') }}" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                        </a>
                    </div>
                </div>
            </div>

            <!-- Status Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        @if($giftcard->is_active)
                            <i class="fas fa-check-circle fa-3x text-success"></i>
                            <h6 class="mt-2 text-success">Forfait Actif</h6>
                            <small class="text-muted">Ce forfait est visible pour les clients</small>
                        @else
                            <i class="fas fa-pause-circle fa-3x text-danger"></i>
                            <h6 class="mt-2 text-danger">Forfait Inactif</h6>
                            <small class="text-muted">Ce forfait n'est pas visible pour les clients</small>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0">
                    <h6 class="card-title mb-0">Informations rapides</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center g-3">
                        <div class="col-6">
                            <div class="border-end">
                                <h6 class="text-primary mb-1">{{ number_format($giftcard->price, 0) }}</h6>
                                <small class="text-muted">Prix CAD</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h6 class="text-warning mb-1">{{ $giftcard->quantity }}</h6>
                            <small class="text-muted">En stock</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirmer la suppression
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Êtes-vous sûr de vouloir supprimer le forfait cadeau <strong>"{{ $giftcard->title }}"</strong> ?</p>
                <small class="text-muted">Cette action est irréversible.</small>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <form action="{{ route('partner.giftcards.destroy', $giftcard->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Supprimer définitivement
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection