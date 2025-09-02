@extends('admin.layouts.layout')
@section('title', 'Liste des forfaits cadeaux')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Liste </h3>
                <a class="btn btn-sm btn-primary float-end" href="{{route('dashboard.giftcards.create')}}">Ajouter</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form method="GET" class="row g-3 mb-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Rechercher par mot-clé" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="partner_id" class="form-select">
                            <option value="">-- Tous les partenaires --</option>
                            @foreach($partners as $partner)
                            <option value="{{ $partner->id }}" {{ request('partner_id') == $partner->id ? 'selected' : '' }}>
                                {{ $partner->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="is_active" class="form-select">
                            <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Actif</option>
                            <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Inactif</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Filtrer</button>
                        <a href="{{ route('dashboard.giftcards.index') }}" class="btn btn-secondary">Réinitialiser</a>
                    </div>
                </form>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Parténaire</th>
                            <th>Titre</th>
                            <th>Ancien prix</th>
                            <th>Prix</th>
                            <th>Quantité</th>
                            <th>Expire le</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($giftcards as $giftcard)
                        <tr>
                            <td><img width="60px" src="{{ bucket($giftcard->image) }}" alt=""></td>
                            <td>{{ $giftcard->partner ? $giftcard->partner->name : '' }}</td>
                            <td>{{ $giftcard->title }}</td>
                            <td>{{ $giftcard->old_price }}</td>
                            <td>{{ $giftcard->price }}</td>
                            <td>{{ $giftcard->quantity }}</td>
                            <td>{{ date('d-m-Y', strtotime($giftcard->expires_at)) }}</td>
                            <td>
                                <select class="form-select form-select-sm"
                                    onchange="window.location.href='{{ route('dashboard.giftcards.changeStatus', $giftcard->id) }}?status=' + this.value">
                                    <option value="1" {{ $giftcard->is_active == '1' ? 'selected' : '' }}>Actif</option>
                                    <option value="0" {{ $giftcard->is_active == '0' ? 'selected' : '' }}>Inactif</option>
                                </select>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('dashboard.giftcards.show', $giftcard->id) }}"
                                    class="btn btn-light btn-sm"
                                    title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('dashboard.giftcards.edit', $giftcard->id) }}"
                                    class="btn btn-primary btn-sm ms-1"
                                    title="Modifier">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('dashboard.giftcards.destroy', $giftcard->id) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Confirmer la suppression ?');">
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
            <div class="card-footer clearfix">
                {{ $giftcards->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection