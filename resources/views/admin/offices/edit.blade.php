@extends('admin.layouts.layout')
@section('title', 'Editer un bureau')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire d'édition</div>
    </div>
    <form action="{{ route('dashboard.offices.update', $office->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="title"
                    name="name"
                    value="{{$office->name}}" />
                    <span class="text-danger">@error('name'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Adresse <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="address"
                    name="address"
                    value="{{$office->address}}" />
                    <span class="text-danger">@error('address'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3 row">
                <div class="col-md-6">
                <label for="latitude" class="form-label">Latitude <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="latitude"
                    name="latitude"
                    value="{{$office->latitude}}" />
                     />
                    <span class="text-danger">@error('latitude'){{ $message }}@enderror</span>
        
                </div>
                <div class="col-md-6">
                <label for="longitude" class="form-label">Longitude <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="longitude"
                    name="longitude"
                    value="{{$office->longitude}}"
                    />
                    <span class="text-danger">@error('longitude'){{ $message }}@enderror</span>
             </div>
        </div>
      
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection