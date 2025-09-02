@extends('admin.layouts.layout')
@section('title', 'Créer une page')



@section('content')
<!-- Ajouter cette section pour les styles CSS supplémentaires -->

<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire de création</div>
    </div>
    <form action="{{ route('dashboard.pages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    aria-describedby="titleHelp" />
                <span class="text-danger">@error('title'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="menu" class="form-label">Menu <span class="text-danger">*</span></label>
                <select name="menu_id" class="form-select" id="menu" aria-label="Default select example">
                    <option value="">Choisir une menu</option>
                    @foreach ($menus as $menu)
                    <option value="{{$menu->id}}">{{$menu->name}}</option>
                    @endforeach
                </select>
                <span class="text-danger">@error('menu_id'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label  class="form-label">Contenu <span class="text-danger">*</span></label>
                <textarea name="content" class="form-control content" >{{ old('content') }}</textarea>
                <span class="text-danger">@error('content'){{ $message }}@enderror</span>
            </div>
            <div class="input-group mb-3">
                <input name="image" type="file" class="form-control" accept="image/*" id="image" />
                <label class="input-group-text" for="image">Importer</label>
                <span class="text-danger">@error('image'){{ $message }}@enderror</span>
            </div>
            
            @if(old('image'))
            <div class="mb-3">
                <p>Image précédemment sélectionnée: {{ old('image') }}</p>
            </div>
            @endif
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('dashboard.pages.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

@endsection
