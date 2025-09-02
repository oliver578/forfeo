@extends('partner.layouts.layout')
@section('title', 'Liste des souscriptions')

@section('content')
<div class="container-fluid">

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small text-primary text-uppercase fw-bold mb-1">Total Abonnements</div>
                            <div class="h5 mb-0 fw-bold">{{ $subscriptions->total() ?? 0 }}</div>
                        </div>
                        <div class="ms-2">
                            <i class="fas fa-calendar fa-2x text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small text-success text-uppercase fw-bold mb-1">Actifs</div>
                            <div class="h5 mb-0 fw-bold">{{ $subscriptions->where('stripe_status', 'active')->count() ?? 0 }}</div>
                        </div>
                        <div class="ms-2">
                            <i class="fas fa-check-circle fa-2x text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small text-warning text-uppercase fw-bold mb-1">En Attente</div>
                            <div class="h5 mb-0 fw-bold">{{ $subscriptions->where('stripe_status', 'incomplete')->count() ?? 0 }}</div>
                        </div>
                        <div class="ms-2">
                            <i class="fas fa-clock fa-2x text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-danger h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small text-danger text-uppercase fw-bold mb-1">Annulés</div>
                            <div class="h5 mb-0 fw-bold">{{ $subscriptions->where('stripe_status', 'canceled')->count() ?? 0 }}</div>
                        </div>
                        <div class="ms-2">
                            <i class="fas fa-times-circle fa-2x text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau principal -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>Liste des Souscriptions
                    </h4>
                </div>
                
                <div class="card-body p-0">
                    @if($subscriptions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead class="table-dark">
                                    <tr>
                                         <th class="border-0 text-center">
                                            <i class="fab fa-stripe me-2"></i>ID Stripe
                                        </th>
                                        <th class="border-0">
                                            <i class="fas fa-tag me-2"></i>Plan
                                        </th>
                                       
                                        <th class="border-0 text-center">
                                            <i class="fas fa-euro-sign me-2"></i>Prix
                                        </th>
                                        <th class="border-0 text-center">
                                            <i class="fas fa-sort-numeric-up me-2"></i>Quantité
                                        </th>
                                        <th class="border-0 text-center">
                                            <i class="fas fa-layer-group me-2"></i>Type
                                        </th>
                                        <th class="border-0 text-center">
                                            <i class="fas fa-info-circle me-2"></i>Statut
                                        </th>
                                        <th class="border-0 text-center">
                                            <i class="fas fa-calendar-times me-2"></i>Fin d'abonnement
                                        </th>
                                        <th class="border-0 text-center">
                                            <i class="fas fa-cogs me-2"></i>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subscriptions as $subscription)
                                    <tr>
                                         <td class="align-middle text-center">
                                            <span class="text-muted small">{{ Str::limit($subscription->stripe_id, 15) }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <h6 class="mb-0 fw-bold">
                                                        {{ $subscription->plan->name ?? 'Plan non défini' }}
                                                    </h6>
                                                    <p class="text-muted small mb-0">
                                                        {{ $subscription->plan->description ?? '' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                       
                                        <td class="align-middle text-center">
                                            <span class="badge bg-info text-white">
                                                {{ $subscription->amount /100}}
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <span class="badge bg-secondary">
                                                {{ $subscription->quantity }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <span class="badge bg-dark">
                                                {{ ucfirst($subscription->type) }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            @php
                                                $statusConfig = [
                                                    'active' => ['class' => 'bg-success', 'icon' => 'fas fa-check-circle', 'text' => 'Actif'],
                                                    'incomplete' => ['class' => 'bg-warning', 'icon' => 'fas fa-clock', 'text' => 'Incomplet'],
                                                    'canceled' => ['class' => 'bg-danger', 'icon' => 'fas fa-times-circle', 'text' => 'Annulé'],
                                                    'past_due' => ['class' => 'bg-warning', 'icon' => 'fas fa-exclamation-triangle', 'text' => 'En retard'],
                                                ];
                                                $status = $statusConfig[$subscription->stripe_status] ?? ['class' => 'bg-secondary', 'icon' => 'fas fa-question', 'text' => $subscription->stripe_status];
                                            @endphp
                                            <span class="badge {{ $status['class'] }} text-white">
                                                <i class="{{ $status['icon'] }} me-1"></i>
                                                {{ $status['text'] }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            @if($subscription->ends_at)
                                                <span class="text-danger">
                                                    <i class="fas fa-calendar-times me-1"></i>
                                                    {{ \Carbon\Carbon::parse($subscription->ends_at)->format('d/m/Y') }}
                                                </span>
                                            @else
                                                <span class="text-success">
                                                    <i class="fas fa-infinity me-1"></i>
                                                    Illimité
                                                </span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('partner.subscriptions.edit', $subscription->id) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#deleteModal{{ $subscription->id }}">
                                                    <i class="fas fa-pause"></i>
                                                </button>
                                                
                                                <a href="#" class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>

                                            <!-- Modal de confirmation de suppression -->
                                            <div class="modal fade" id="deleteModal{{ $subscription->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title">
                                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                                Confirmer la suspension
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Êtes-vous sûr de vouloir suspendre cet abonnement ?</p>
                                                            <div class="alert alert-warning">
                                                                <i class="fas fa-info-circle me-2"></i>
                                                                <strong>Plan :</strong> {{ $subscription->plan->name ?? 'N/A' }}<br>
                                                                <strong>ID Stripe :</strong> {{ $subscription->stripe_id }}
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                <i class="fas fa-times me-1"></i>Annuler
                                                            </button>
                                                            <form action="{{ route('partner.subscriptions.destroy', $subscription->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">
                                                                    <i class="fas fa-pause me-1"></i>Suspendre
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <!-- État vide -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-credit-card fa-4x text-muted"></i>
                            </div>
                            <h5 class="text-muted">Aucune souscription trouvée</h5>
                            <p class="text-muted mb-4">
                                Vous n'avez pas encore d'abonnement actif. 
                                Commencez par souscrire à un forfait pour accéder à nos services.
                            </p>
                            <a href="{{route('partner.subscriptions.create')}}" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus me-2"></i>
                                Souscrire à un forfait
                            </a>
                        </div>
                    @endif
                </div>
                
                @if($subscriptions->count() > 0)
                <!-- Pagination améliorée -->
                <div class="card-footer bg-light">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <p class="text-muted mb-0">
                                Affichage de {{ $subscriptions->firstItem() }} à {{ $subscriptions->lastItem() }} 
                                sur {{ $subscriptions->total() }} résultats
                            </p>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end">
                                {{ $subscriptions->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>



@endsection