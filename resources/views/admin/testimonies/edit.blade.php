@extends('admin.layouts.layout')
@section('title', 'Editer un témoignage')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire d'édition</div>
    </div>
    <form action="{{ route('dashboard.testimonies.update', $testimony->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label">Nom  <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    value="{{ $testimony->name }}"
                    aria-describedby="nameHelp" />
                    <span class="text-danger">@error('name'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="job" class="form-label">Fonction  <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="job"
                    name="job"
                    value="{{ $testimony->job }}"
                    aria-describedby="jobHelp" />
                    <span class="text-danger">@error('job'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="star" class="form-label">Nb. Etoiles <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="star"
                    name="star"
                    value="{{ $testimony->star }}"
                    aria-describedby="starHelp" />
                    <span class="text-danger">@error('star'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Témoignage <span class="text-danger">*</span></label>
                <textarea
                    class="form-control content"
                    name="content">{{$testimony->content}}</textarea>
                <span class="text-danger">@error('content'){{ $message }}@enderror</span>
            </div>
        </div>
            <div class="input-group mb-3">
                <input name="image" type="file" class="form-control" accept="image/*" id="image" />
                <label class="input-group-text" for="image">Importer</label>

                <span class="text-danger">@error('image'){{ $message }}@enderror</span>
            </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection