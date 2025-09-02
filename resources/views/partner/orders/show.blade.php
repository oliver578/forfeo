@extends('partner.layouts.layout')

@section('title', 'Détail de la commande #' . $order->ref)

@section('content')
<div class="container-fluid py-4">


    <div class="row g-4 mb-4">
        <!-- Informations de la commande -->
        <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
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
                                    <h6 class="mb-1">Client</h6>
                                    <p class="mb-0 text-muted">{{ $order->client ? $order->client->name : $order->name }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 rounded-3 bg-light">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-calendar-event fs-3 text-success"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Date de commande</h6>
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
                                    <h6 class="mb-1">Numéro de commande</h6>
                                    <p class="mb-0 text-muted font-monospace">#{{ $order->ref }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Résumé financier -->
        <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="mb-0 text-primary">
                        <i class="bi bi-calculator me-2"></i>
                        Résumé financier
                    </h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="flex-grow-1">
                        <div class="text-center py-4">
                            <i class="bi bi-currency-dollar fs-1 text-success opacity-25"></i>
                            <h3 class="mt-3 mb-1">{{ amount(extractPartnerAmountFromOrder($order, auth('partners')->user()->id) - extractForfeoCommissionForPartnerFromOrder($order, auth('partners')->user()->id)) }}</h3>
                            <p class="text-muted">Montant total</p>
                        </div>

                        <div class="border-top pt-3">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="p-2">
                                        <i class="bi bi-gift fs-4 text-primary"></i>
                                        <h6 class="mt-2 mb-0">{{ $order->giftcards->sum('pivot.quantity') }}</h6>
                                        <small class="text-muted">Articles</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2">
                                        <i class="bi bi-credit-card fs-4 text-success"></i>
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
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="mb-0 text-primary">
                        <i class="bi bi-bag-check me-2"></i>
                        Produits commandés
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 py-3">
                                        <i class="bi bi-gift me-2 text-primary"></i>
                                        Giftcard
                                    </th>
                                    <th class="border-0 py-3 text-center">
                                        <i class="bi bi-hash me-2 text-info"></i>
                                        Quantité
                                    </th>
                                    <th class="border-0 py-3 text-center">
                                        <i class="bi bi-currency-cad"></i>
                                        Entreprise Locale
                                    </th>
                                     <th class="border-0 py-3 text-center">
                                        <i class="bi bi-currency-cad"></i>
                                        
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
                                @foreach ($order->giftcards()->where('partner_id', auth('partners')->user()->id)->get() as $index => $giftcard)
                                <tr class="border-bottom">
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                    <i class="bi bi-gift fs-5"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1">{{ $giftcard->title }}</h6>
                                                <small class="text-muted">Article #{{ $index + 1 }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                            {{ $giftcard->pivot->quantity }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                            {{ $giftcard->partner->name ?? 'Inconnu' }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-end">
                                        <span class="fw-bold text-success">
                                            {{ amount($giftcard->pivot->price, 2, ',', ' ') }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-end">
                                        <span class="fw-bold text-success">
                                            {{ amount($giftcard->pivot->price * $giftcard->pivot->quantity, 2, ',', ' ') }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="border-0 py-3 text-end">
                                        <span class="fs-5">Total de la commande :</span>
                                    </th>
                                    <th class="border-0 py-3 text-end">
                                        <span class="fs-4 fw-bold text-success">
                                            {{ amount(extractPartnerAmountFromOrder($order, auth('partners')->user()->id)) }}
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

    <!-- Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <a href="{{ route('partner.orders.index') }}" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-arrow-left me-2"></i>
                    Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>

@endsection