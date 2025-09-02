@extends('client.layouts.layout')
@section('title', 'Editer un client corporatif')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire d'édition</div>
    </div>
    <form action="{{ route('client.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="title"
                    name="name"
                    value="{{$client->name}}" />
                    <span class="text-danger">@error('name'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="{{$client->email}}" />>
                <span class="text-danger">@error('email'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="phone"
                    name="phone"
                    value="{{$client->phone}}" />
                    <span class="text-danger">@error('phone'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Adresse <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="address"
                    name="address"
                    value="{{$client->address}}" />
                    <span class="text-danger">@error('address'){{ $message }}@enderror</span>
            </div>
            <div class="input-group mb-3">
                <input name="image" type="file" class="form-control" accept="image/*" id="image" />
                <label class="input-group-text" for="image">Importer</label>

                <span class="text-danger">@error('image'){{ $message }}@enderror</span>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection