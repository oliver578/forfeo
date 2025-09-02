@extends('partner.layouts.layout')
@section('title', 'Editer un forfait')
@section('content')
<div class="row">
    <div class="col-md-5">
        <div class="card card-primary card-outline mb-4">
            <div class="card-header">
                <div class="card-title">Formulaire d'édition</div>
            </div>
            <form action="{{ route('partner.subscriptions.update', $plansubscription->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('put')

                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="{{ $plansubscription->name }}" />
                        <span class="text-danger">@error('name'){{ $message }}@enderror</span>
                    </div>
                    <div class="mb-3">
                        <label for="monthly_price" class="form-label">Prix mensuel <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            class="form-control"
                            id="monthly_price"
                            name="monthly_price"
                            value="{{ $plansubscription->monthly_price }}" />
                        <span class="text-danger">@error('monthly_price'){{ $message }}@enderror</span>
                    </div>
                    <div class="mb-3">
                        <label for="yearly_price" class="form-label">Prix annuel <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            class="form-control"
                            id="yearly_price"
                            name="yearly_price"
                            value="{{ $plansubscription->yearly_price }}" />
                        <span class="text-danger">@error('yearly_price'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card card-primary card-outline mb-4">
            <div class="card-header">
                <div class="card-title">Services</div>
            </div>
            <div class="card-header">
                <form method="post" action="{{ $plansubscriptionItem?->id ? route('dashboard.subscriptions.items.update', $plansubscriptionItem->id) : route('dashboard.subscriptions.items.store') }}">
                    @csrf
                    @if($plansubscriptionItem->id)
                    @method('put')
                    @endif
                    <input type="hidden" name="plansubscription_id" value="{{$plansubscription->id}}">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    value="{{ $plansubscriptionItem->name }}" />
                                <span class="text-danger">@error('name'){{ $message }}@enderror</span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label for="name" class="form-label text-white">-</label>
                            <button class="btn btn-primary form-control" type="submit">{{$plansubscriptionItem?->id ? 'Modifier' : 'Ajouter'}}</button>
                        </div>
                        <div class="col-md-2">
                            <label for="name" class="form-label text-white">-</label>
                            <a class="btn btn-warning form-control" href="{{ route('dashboard.subscriptions.edit', $plansubscription->id) }}">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($plansubscription->items as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td class="text-center">
                                <a href="{{ route('dashboard.subscriptions.edit', [$plansubscription->id, 'plansubscriptionItemId' => $item->id]) }}" class="btn btn-primary btn-sm">Modifier</a>
                                <form action="{{ route('dashboard.subscriptions.items.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach

                </table>
            </div>
        </div>
    </div>
</div>
@endsection