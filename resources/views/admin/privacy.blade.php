@extends('admin.layouts.layout')
@section('title', 'Editer la page Politique de confidentialité')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Politique de confidentialité</div>
    </div>
    <form action="{{ route('dashboard.privacy.post') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label  class="form-label">Contenu</label>
                <textarea
                    class="form-control content"
                    name="privacy_text">{{ $parameter->privacy_text }}</textarea>
                <span class="text-danger">@error('privacy_text'){{ $message }}@enderror</span>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection