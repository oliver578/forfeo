@extends('manager.layouts.layout')
@section('title', 'Créer une entreprise locale')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire de création</div>
    </div>
    <form action="{{ route('manager.partners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    value="{{ old('name') }}" />
                <span class="text-danger">@error('name'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="{{ old('email') }}" />
                <span class="text-danger">@error('email'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}" />
                    <span class="text-danger">@error('phone'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Adresse <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="address"
                    name="address"
                    value="{{ old('address') }}" />
                    <span class="text-danger">@error('address'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="website" class="form-label">Site Web <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="website"
                    name="website"
                    value="{{ old('website') }}" />
                <span class="text-danger">@error('website'){{ $message }}@enderror</span>
            </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Client</label>
                        <select name="category_id" class="form-select" id="category" aria-label="Default select example">
                            <option value="">Choisir une catégorie</option>
                            @foreach ($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                            @endforeach
                        </select>
                        <span class="text-danger">@error('category_id'){{ $message }}@enderror</span>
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