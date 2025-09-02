@extends('manager.layouts.layout')
@section('title', 'Liste des forfaits cadeaux')
@section('content')
<div>
    <h1>{{ $giftcard->title }}</h1>
    <img src="{{ bucket($giftcard->image) }}" alt="">
    <p>{{ $giftcard->description }}</p>
    <p>Prix : {{ $giftcard->price }}</p>
    <p>Expire le : {{ date('d-m-Y', strtotime($giftcard->expires_at)) }}</p>
    <a href="{{ route('partner.giftcards.edit', $giftcard->id) }}" class="btn btn-primary">Modifier</a>
    <form action="{{ route('partner.giftcards.destroy', $giftcard->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Supprimer</button>
    </form>
</div>
@endsection

