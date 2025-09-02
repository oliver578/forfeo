@extends('partner.layouts.layout')
@section('title', 'Liste des ventes')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Liste </h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th class="text-nowrap">Vente </th>
                            <th class="text-nowrap">Date</th>
                            <th>Client</th>
                            <th>Statut</th>
                            <th>Prix</th>
                            <th>Montant net</th>
                            <th class="text-center text-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                        <tr class="align-middle">
                            <td class="text-nowrap">#{{ $order->ref }}</td>
                            <td class="text-nowrap">{{ date('d-m-Y', strtotime($order->created_at)) }}</td>
                            <td>{{ $order->client ? $order->client->name : $order->name }}</td>
                            <td>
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
                            </td>
                            <td>{{ amount(extractPartnerAmountFromOrder($order, auth('partners')->user()->id)) }}</td>
                            <td>{{ amount(extractPartnerAmountFromOrder($order, auth('partners')->user()->id) - extractForfeoCommissionForPartnerFromOrder($order, auth('partners')->user()->id)) }}</td>

                            <td class="text-center text-nowrap">
                                <a href="{{ route('partner.orders.show', $order->id) }}" class="btn btn-info btn-sm me-1" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                {{--<a href="{{ route('partner.orders.edit', $order->id) }}" class="btn btn-primary btn-sm me-1" title="Modifier">
                                <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('partner.orders.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>--}}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Aucune commande trouvée.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
            <div class="card-footer clearfix">
                {{ $orders->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection