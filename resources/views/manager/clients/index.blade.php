@extends('manager.layouts.layout')
@section('title', 'Liste des clients corporatifs')
@section('content')
<div class="container-fluid">
    <!-- Header Section -->


    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-white-50">Total Clients</h6>
                            <h3 class="mb-0">{{ $clients->total() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-white-50">Actifs</h6>
                            <h3 class="mb-0">{{ $clients->where('status', 'actif')->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-white-50">En attente</h6>
                            <h3 class="mb-0">{{ $clients->where('status', 'en_attente')->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-white-50">Cette semaine</h6>
                            <h3 class="mb-0">12</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-week fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th class=">
                                        <i class=" fas fa-building me-1"></i>Nom
                                    </th>
                                    <th class=">
                                        <i class=" fas fa-envelope me-1"></i>Email
                                    </th>
                                    <th class=">
                                        <i class=" fas fa-phone me-1"></i>Téléphone
                                    </th>
                                    <th class=">
                                        <i class=" fas fa-map-marker-alt me-1"></i>Adresse
                                    </th>
                                    <th class=">
                                        <i class=" fas fa-info-circle me-1"></i>Statut
                                    </th>
                                    <th class="border-0 fw-semibold text-muted text-uppercase small text-center">
                                        <i class="fas fa-cogs me-1"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clients as $client)
                                <tr class="align-middle">
                                    <td>
                                        <div>
                                            <h6 class="mb-0 fw-semibold">{{ $client->name }}</h6>
                                            <small class="text-muted">Client depuis {{ $client->created_at->diffForHumans() }}</small>
                                        </div>
                                    </td>
                                    <td>
                                            <i class="fas fa-envelope me-1 text-muted"></i>{{ $client->email }}
                                            @if($client->email_verified_at)
                                            <span class="badge bg-success"><i class="bi bi-check-circle"></i></span>
                                            @endif
                                    </td>
                                    <td>
                                            {{ $client->phone }}
                                    </td>
                                    <td>
                                        <span class="text-muted">
                                            <i class="fas fa-map-marker-alt me-1"></i>{{ Str::limit($client->address, 30) }}
                                        </span>
                                    </td>
                                    <td>
                                        @switch($client->status)
                                        @case('actif')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="fas fa-check-circle me-1"></i>Actif
                                        </span>
                                        @break
                                        @case('inactif')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                            <i class="fas fa-times-circle me-1"></i>Inactif
                                        </span>
                                        @break
                                        @case('en_attente')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                            <i class="fas fa-clock me-1"></i>En attente
                                        </span>
                                        @break
                                        @default
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                            {{ $client->status }}
                                        </span>
                                        @endswitch
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <a href="{{ route('manager.clients.show', $client->id) }}" class="btn btn-info btn-sm me-1" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('manager.clients.edit', $client->id) }}" class="btn btn-primary btn-sm me-1" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('manager.clients.destroy', $client->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-white border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Affichage de {{ $clients->firstItem() }} à {{ $clients->lastItem() }}
                            sur {{ $clients->total() }} résultats
                        </div>
                        <div>
                            {{ $clients->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection