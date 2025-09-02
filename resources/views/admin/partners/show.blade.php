@extends('partner.layouts.layout')

@section('title', 'Détail de la commande #' . $order->ref)

@section('content')
<div class="container-fluid py-4">

    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0 text-dark fw-bold">Détail de la commande #{{ $order->ref }}</h1>
                    <p class="text-muted mb-0">Informations détaillées de la commande</p>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('partner.orders.index') }}" class="text-decoration-none">Commandes</a></li>
                        <li class="breadcrumb-item active" aria-current="page">#{{ $order->ref }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Informations de la commande -->
        <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-primary bg-opacity-10 border-0 py-3">
                    <h5 class="mb-0 text-primary">
                        <i class="bi bi-info-circle me-2"></i>
                        Informations de la commande
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 bg-light">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-person-circle fs-3 text-primary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1 fw-semibold">Client</h6>
                                    <p class="mb-0 text-muted">{{ $order->client ? $order->client->name : $order->name }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 bg-light">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-envelope fs-3 text-success"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1 fw-semibold">Email</h6>
                                    <p class="mb-0 text-muted">{{ $order->client ? $order->client->email : $order->email }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 bg-light">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-calendar-event fs-3 text-warning"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1 fw-semibold">Date de commande</h6>
                                    <p class="mb-0 text-muted">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 bg-light">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-hash fs-3 text-info"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1 fw-semibold">Numéro de commande</h6>
                                    <p class="mb-0 text-muted font-monospace">#{{ $order->ref }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Résumé financier et statut -->
        <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-success bg-opacity-10 border-0 py-3">
                    <h5 class="mb-0 text-success">
                        <i class="bi bi-calculator me-2"></i>
                        Résumé financier
                    </h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="flex-grow-1">
                        <div class="text-center py-4">
                            <div class="position-relative">
                                <i class="bi bi-currency-euro fs-1 text-success opacity-25"></i>
                            </div>
                            <h3 class="mt-3 mb-1 text-success fw-bold">{{ amount($order->amount) }}</h3>
                            <p class="text-muted mb-0">Montant total</p>
                        </div>

                        <div class="border-top pt-3">
                            <div class="row text-center g-3">
                                <div class="col-4">
                                    <div class="p-2">
                                        <i class="bi bi-gift fs-4 text-primary"></i>
                                        <h6 class="mt-2 mb-0 fw-bold">{{ $order->giftcards->sum('pivot.quantity') }}</h6>
                                        <small class="text-muted">Articles</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2">
                                        <i class="bi bi-credit-card fs-4 text-warning"></i>
                                        <h6 class="mt-2 mb-0">
                                            @php
                                            switch(strtolower($order->status)) {
                                                case 'validé':
                                                case 'completed':
                                                    $badgeClass = 'bg-success';
                                                    break;
                                                case 'en attente':
                                                case 'pending':
                                                    $badgeClass = 'bg-warning text-dark';
                                                    break;
                                                case 'annulé':
                                                case 'cancelled':
                                                    $badgeClass = 'bg-danger';
                                                    break;
                                                default:
                                                    $badgeClass = 'bg-secondary';
                                            }
                                            @endphp
                                            <span class="badge {{ $badgeClass }} text-uppercase px-2 py-1">{{ $order->status }}</span>
                                        </h6>
                                        <small class="text-muted">Statut</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2">
                                        <i class="bi bi-calendar-check fs-4 text-info"></i>
                                        <h6 class="mt-2 mb-0 fw-bold">{{ $order->updated_at->diffForHumans() }}</h6>
                                        <small class="text-muted">Dernière maj</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Détail des produits -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info bg-opacity-10 border-0 py-3">
                    <h5 class="mb-0 text-info">
                        <i class="bi bi-bag-check me-2"></i>
                        Forfaits cadeaux commandés
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 py-3">
                                        <i class="bi bi-gift me-2 text-primary"></i>
                                        Forfait cadeau
                                    </th>
                                    <th class="border-0 py-3 text-center">
                                        <i class="bi bi-hash me-2 text-info"></i>
                                        Quantité
                                    </th>
                                    <th class="border-0 py-3 text-center">
                                        <i class="bi bi-calendar-range me-2 text-warning"></i>
                                        Date d'expiration
                                    </th>
                                    <th class="border-0 py-3 text-end">
                                        <i class="bi bi-tag me-2 text-warning"></i>
                                        Prix unitaire
                                    </th>
                                    <th class="border-0 py-3 text-end">
                                        <i class="bi bi-calculator me-2 text-success"></i>
                                        Total
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->giftcards as $index => $giftcard)
                                <tr class="border-bottom">
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                @if ($giftcard->image)
                                                    <img src="{{ \Storage::disk('s3')->url($giftcard->image) }}" 
                                                         class="rounded-circle" 
                                                         style="width: 48px; height: 48px; object-fit: cover;" 
                                                         alt="{{ $giftcard->title }}">
                                                @else
                                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                        <i class="bi bi-gift fs-5"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1 fw-semibold">{{ $giftcard->title }}</h6>
                                                <small class="text-muted">
                                                    Article #{{ $index + 1 }}
                                                    @if($giftcard->description)
                                                        • {{ Str::limit($giftcard->description, 50) }}
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge bg-info bg-opacity-20 text-info px-3 py-2 fs-6">
                                            {{ $giftcard->pivot->quantity }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge bg-warning bg-opacity-20 text-warning px-3 py-2">
                                            {{ $giftcard->expires_at ? \Carbon\Carbon::parse($giftcard->expires_at)->format('d/m/Y') : 'Aucune limite' }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-end">
                                        <span class="fw-bold text-success fs-6">
                                            {{ amount($giftcard->pivot->price, 2, ',', ' ') }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-end">
                                        <span class="fw-bold text-success fs-5">
                                            {{ amount($giftcard->pivot->price * $giftcard->pivot->quantity, 2, ',', ' ') }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="border-0 py-4 text-end">
                                        <span class="fs-5 fw-semibold">Total de la commande :</span>
                                    </th>
                                    <th class="border-0 py-4 text-end">
                                        <span class="fs-4 fw-bold text-success">
                                            {{ amount($order->amount) }}
                                        </span>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations complémentaires -->
    @if($order->notes || $order->payment_method)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-secondary bg-opacity-10 border-0 py-3">
                    <h5 class="mb-0 text-secondary">
                        <i class="bi bi-info-square me-2"></i>
                        Informations complémentaires
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @if($order->payment_method)
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-credit-card text-primary me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Méthode de paiement</small>
                                        <span class="fw-semibold">{{ $order->payment_method }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($order->notes)
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-chat-text text-info me-3 mt-1"></i>
                                    <div>
                                        <small class="text-muted d-block">Notes</small>
                                        <span class="fw-semibold">{{ $order->notes }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <a href="{{ route('partner.orders.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>
                            Retour à la liste des commandes
                        </a>
                        
                        <div class="d-flex gap-2">
                            @if($order->status !== 'validé' && $order->status !== 'completed')
                            <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#validateModal">
                                <i class="bi bi-check-circle me-2"></i>
                                Valider la commande
                            </button>
                            @endif
                            
                            <a href="{{ route('partner.orders.pdf', $order->id) }}" class="btn btn-primary btn-lg" target="_blank">
                                <i class="bi bi-file-earmark-pdf me-2"></i>
                                Télécharger PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de validation -->
@if($order->status !== 'validé' && $order->status !== 'completed')
<div class="modal fade" id="validateModal" tabindex="-1" aria-labelledby="validateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-0 bg-success bg-opacity-10">
                <h5 class="modal-title text-success" id="validateModalLabel">
                    <i class="bi bi-check-circle me-2"></i>Valider la commande
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Êtes-vous sûr de vouloir valider la commande <strong>#{{ $order->ref }}</strong> ?</p>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Cette action confirmera la commande et informera le client que ses forfaits cadeaux sont prêts.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <form action="{{ route('partner.orders.validate', $order->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>Confirmer la validation
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@endsection