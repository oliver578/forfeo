@extends('admin.layouts.layout')
@section('title', 'Editer la page A propos')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">A propos</div>
    </div>
    <form action="{{ route('dashboard.about.post') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label  class="form-label">Contenu</label>
                <textarea
                    class="form-control content"
                    name="about_text">{{ $parameter->about_text }}</textarea>
                <span class="text-danger">@error('about_text'){{ $message }}@enderror</span>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection