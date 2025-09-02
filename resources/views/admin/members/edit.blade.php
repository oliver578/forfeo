@extends('admin.layouts.layout')
@section('title', 'Editer un membre')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire d'édition</div>
    </div>
    <form action="{{ route('dashboard.members.update', $member->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="{{ $member->name }}" />
                        <span class="text-danger">@error('name'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="position" class="form-label">Titre <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control"
                            id="position"
                            name="position"
                            value="{{ $member->position }}" />
                        <span class="text-danger">@error('position'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="col-md-6">
            <div class="mb-3">
                <label for="email" class="form-label">Courriel</label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="{{$member->email}}" />
                    <span class="text-danger">@error('email'){{ $message }}@enderror</span>
            </div>
                </div>
                <div class="col-md-6">
            <div class="mb-3">
                <label for="phone" class="form-label">Téléphone</label>
                <input
                    type="tel"
                    class="form-control"
                    id="phone"
                    name="phone"
                    value="{{$member->phone}}" />
                    <span class="text-danger">@error('phone'){{ $message }}@enderror</span>
            </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="linkedin" class="form-label">Lien Linkedin</label>
                <input
                    type="url"
                    class="form-control"
                    id="linkedin"
                    name="linkedin"
                    value="{{$member->linkedin}}" />
                    <span class="text-danger">@error('linkedin'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label  class="form-label">Description</label>
                <textarea
                    class="form-control content"
                    name="description"
                    value="{{ old('description') }}">{{$member->description}}</textarea>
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