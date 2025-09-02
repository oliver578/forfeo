@extends('client.layouts.layout')
@section('title', 'Liste des forfaits cadeaux')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Liste </h3>
                <a class="btn btn-sm btn-primary float-end" href="{{route('client.giftcards.create')}}">Ajouter</a>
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
                            <td><img width="60px" src="{{ bucket($giftcard->image) }}" alt=""></td>
                            <td>{{ $giftcard->title }}</td>
                            <td>{{ $giftcard->old_price }}</td>
                            <td>{{ $giftcard->price }}</td>
                            <td>{{ $giftcard->quantity }}</td>
                            <td>{{ date('d-m-Y', strtotime($giftcard->expires_at)) }}</td>
                            <td class="text-center">
                                <a href="{{ route('client.giftcards.show', $giftcard->id) }}" class="btn btn-default btn-sm">Voir</a>
                                <a href="{{ route('client.giftcards.edit', $giftcard->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                                <form action="{{ route('client.giftcards.destroy', $giftcard->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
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