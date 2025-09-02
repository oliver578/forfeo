@extends('admin.layouts.layout')
@section('title', 'Editer une traduction')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire d'édition</div>
    </div>
    <form action="{{ route('dashboard.translations.update', $translation->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label for="key" class="form-label">Clé <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="key"
                    name="key"
                    value="{{$translation->key}}" />
                    <span class="text-danger">@error('key'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="key" class="form-label">Valeur <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="value"
                    name="value"
                    value="{{$translation->value}}" />
                    <span class="text-danger">@error('value'){{ $message }}@enderror</span>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection