@extends('client.layouts.layout')
@section('title', 'Editer une forfait cadeau')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire d'édition</div>
    </div>
    <form action="{{ route('client.giftcards.update', $giftcard->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
    
        <div class="card-body">
            <div class="mb-3">
                <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="title"
                    name="title"
                    value="{{ $giftcard->title }}" />
                <span class="text-danger">@error('title'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="old_price" class="form-label">Ancien prix <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="old_price"
                    name="old_price"
                    value="{{ $giftcard->old_price }}" />
                <span class="text-danger">@error('old_price'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Prix <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="price"
                    name="price"
                    value="{{ $giftcard->price }}" />
                <span class="text-danger">@error('price'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantité <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="quantity"
                    name="quantity"
                    value="{{ $giftcard->quantity }}" />
                <span class="text-danger">@error('quantity'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="expires_at" class="form-label">Date d'expiration <span class="text-danger">*</span></label>
                <input
                    type="date"
                    class="form-control"
                    id="expires_at"
                    name="expires_at"
                    value="{{ $giftcard->expires_at }}" />
                <span class="text-danger">@error('expires_at'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea
                    type="date"
                    class="form-control"
                    id="description"
                    name="description">{{ $giftcard->description }}</textarea>
                <span class="text-danger">@error('description'){{ $message }}@enderror</span>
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