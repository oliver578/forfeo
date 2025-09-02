@extends('admin.layouts.layout')
@section('title', 'Editer la page Conditions générales')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Conditions générales</div>
    </div>
    <form action="{{ route('dashboard.terms.post') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label  class="form-label">Contenu</label>
                <textarea
                    class="form-control content"
                    name="terms_text">{{ $parameter->terms_text }}</textarea>
                <span class="text-danger">@error('terms_text'){{ $message }}@enderror</span>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection