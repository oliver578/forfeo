@extends('admin.layouts.layout')
@section('title', 'Editer une actualité')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire d'édition</div>
    </div>
    <form action="{{ route('dashboard.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="title"
                    name="title"
                    value="{{$post->title}}" />
                    <span class="text-danger">@error('title'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Catégorie</label>
                <select name="category_id" class="form-select" id="category" aria-label="Default select example">
                    <option selected>Choisir une catégorie</option>
                    @foreach ($categories as $category)
                    @if ($category->id == $post->category_id)
                    <option value="{{$category->id}}" selected>{{$category->name}}</option>
                    @else
                    <option value="{{$category->id}}">{{$category->name}}</option>
                    @endif
                    @endforeach
                </select>
                <span class="text-danger">@error('category_id'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label  class="form-label">Contenu <span class="text-danger">*</span></label>
                <textarea name="content" class="form-control content" rows="3">{{ $post->content }}</textarea>
                <span class="text-danger">@error('content'){{ $message }}@enderror</span>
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