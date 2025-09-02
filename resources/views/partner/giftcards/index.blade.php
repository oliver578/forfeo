@extends('partner.layouts.layout')
@section('title', 'Liste des forfaits cadeaux')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Liste </h3>
                @if(subscriptionValid(auth('partners')->user()))
                <a class="btn btn-sm btn-primary float-end" href="{{route('partner.giftcards.create')}}">Ajouter</a>
                @endif
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>titre</th>
                            <th>ancien prix</th>
                            <th>prix</th>
                            <th>quantité</th>
                            <th>Expire le</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($giftcards as $giftcard)
                        <tr>
                            <td><img width="100px" src="{{ bucket($giftcard->image) }}" alt=""></td>
                            <td>{{ $giftcard->title }}</td>
                            <td>{{ $giftcard->old_price }}</td>
                            <td>{{ $giftcard->price }}</td>
                            <td>{{ $giftcard->quantity }}</td>
                            <td>{{ date('d-m-Y', strtotime($giftcard->expires_at)) }}</td>
                 <td class="text-center">
                                <a href="{{ route('partner.giftcards.show', $giftcard->id) }}"
                                    class="btn btn-light btn-sm"
                                    title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('partner.giftcards.edit', $giftcard->id) }}"
                                    class="btn btn-primary btn-sm ms-1"
                                    title="Modifier">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('partner.giftcards.destroy', $giftcard->id) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Confirmer la suppression ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach

                </table>
            </div>
            <div class="card-footer clearfix">
                {{ $giftcards->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection