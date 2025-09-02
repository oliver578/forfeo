@extends('client.layouts.layout')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid py-4">

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Vos Ventes Récentes</h5>
        </div>
        <div class="card-body">
            @if($orders->isEmpty())
                <p>Aucune commande récente.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Ventes #</th>
                                <th scope="col">Date</th>
                                <th scope="col">Montant</th>
                                <th scope="col">Statut</th>
                                <th scope="col" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td>#{{ $order->ref }}</td>
                                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                                    <td>{{ amount($order->amount) }}</td>
                                    <td>
                                        @if($order->status === 'completed')
                                            <span class="badge bg-success">Terminé</span>
                                        @elseif($order->status === 'pending')
                                            <span class="badge bg-warning text-dark">En attente</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('client.orders.show', $order->id) }}" class="btn btn-info btn-sm me-1">Voir</a>
                                        <form action="{{ route('client.orders.destroy', $order->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Confirmer la suppression ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
