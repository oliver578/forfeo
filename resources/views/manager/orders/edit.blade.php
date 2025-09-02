@extends('manager.layouts.layout')
@section('title', 'Editer une commande')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire d'édition</div>
    </div>
    <form action="{{ route('manager.orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="{{ $order->name  }}"
                            aria-describedby="nameHelp" />
                        <span class="text-danger">@error('name'){{ $message }}@enderror</span>
                    </div>
                    <div class="mb-3">
                        <label for="contact" class="form-label">Contact <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control"
                            id="contact"
                            name="contact"
                            value="{{ $order->contact }}"
                            aria-describedby="contactHelp" />
                        <span class="text-danger">@error('contact'){{ $message }}@enderror</span>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Adresse <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control"
                            id="address"
                            name="address"
                            value="{{ $order->address }}"
                            aria-describedby="addressHelp" />
                        <span class="text-danger">@error('address'){{ $message }}@enderror</span>
                    </div>
                    <div class="mb-3">
                        <label for="client" class="form-label">Client</label>
                        <select name="client_id" class="form-select" id="client" aria-label="Default select example">
                            <option value="">Choisir une catégorie</option>
                            @foreach ($clients as $client)
                            @if ($client->id == $order->client_id)
                            <option value="{{$client->id}}" selected>{{$client->name}}</option>
                            @else
                            <option value="{{$client->id}}">{{$client->name}}</option>
                            @endif
                            @endforeach
                        </select>
                        <span class="text-danger">@error('client_id'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="col-md-8">

                </div>
            </div>
        </div>
</div>
<div class="card-footer">
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</div>
</form>
</div>
@endsection