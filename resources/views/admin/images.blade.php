@extends('admin.layouts.layout')
@section('title', 'Editer un membre')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire d'édition</div>
    </div>
    <form action="{{ route('dashboard.images.post') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class=" mb-3 row">
                <div class="col-md-8">
                    <div class="input-group">
                        <input name="logo" type="file" class="form-control" accept="image/*" id="logo" />
                        <label class="input-group-text" for="logo">Logo</label>
                        <span class="text-danger">@error('logo'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <img class="float-end" height="100px" src="{{ bucket($parameter->logo) }}" alt="">
                </div>
            </div>
            <div class=" mb-3 row">
                <div class="col-md-8">
                    <div class="input-group">
                        <input name="footer_logo" type="file" class="form-control" accept="image/*" id="footer_logo" />
                        <label class="input-group-text" for="footer_logo">Footer Logo</label>
                        <span class="text-danger">@error('footer_logo'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <img class="float-end" height="100px" src="{{ bucket($parameter->footer_logo) }}" alt="">
                </div>
            </div>


            <div class=" mb-3 row">
                <div class="col-md-8">
                    <div class="input-group">
                        <input name="favicon" type="file" class="form-control" accept="image/x-icon" id="favicon" />
                        <label class="input-group-text" for="favicon">Favicon</label>
                        <span class="text-danger">@error('favicon'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <img class="float-end" height="100px" src="{{ bucket($parameter->favicon) }}" alt="">
                </div>
            </div>

            <div class=" mb-3 row">
                <div class="col-md-8">
                    <div class="input-group">
                        <input name="banner_image1" type="file" class="form-control" accept="image/*" id="banner_image1" />
                        <label class="input-group-text" for="banner_image1">Bannière 1</label>
                        <span class="text-danger">@error('banner_image1'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <img class="float-end" height="100px" src="{{ bucket($parameter->banner_image1) }}" alt="">
                </div>
            </div>
            
            <div class=" mb-3 row">
                <div class="col-md-8">
                    <div class="input-group">
                        <input name="banner_image2" type="file" class="form-control" accept="image/*" id="banner_image2" />
                        <label class="input-group-text" for="banner_image2">Bannière 2</label>
                        <span class="text-danger">@error('banner_image2'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <img class="float-end" height="100px" src="{{ bucket($parameter->banner_image2) }}" alt="">
                </div>
            </div>
            
            <div class=" mb-3 row">
                <div class="col-md-8">
                    <div class="input-group">
                        <input name="banner_image3" type="file" class="form-control" accept="image/*" id="banner_image3" />
                        <label class="input-group-text" for="banner_image3">Bannière 3</label>
                        <span class="text-danger">@error('banner_image3'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <img class="float-end" height="100px" src="{{ bucket($parameter->banner_image3) }}" alt="">
                </div>
            </div>

            <div class=" mb-3 row">
                <div class="col-md-8">
                    <div class="input-group">
                        <input name="pages_image" type="file" class="form-control" accept="image/*" id="pages_image" />
                        <label class="input-group-text" for="pages_image">Image de de la page Contact</label>
                        <span class="text-danger">@error('pages_image'){{ $message }}@enderror</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <img class="float-end" height="100px" src="{{ bucket($parameter->pages_image) }}" alt="">
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection