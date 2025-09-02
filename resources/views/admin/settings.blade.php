@extends('admin.layouts.layout')
@section('title', 'Editer les paramètres du site')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Paramètres du site</div>
    </div>
    <form action="{{ route('dashboard.settings.post') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label for="contact_phone" class="form-label">Téléphone de contact <span class="text-danger">*</span></label>
                <input
                    type="tel"
                    class="form-control"
                    id="contact_phone"
                    name="contact_phone"
                    value="{{ $parameter->contact_phone }}" />
                <span class="text-danger">@error('contact_phone'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="contact_email" class="form-label">Courriel de contact <span class="text-danger">*</span></label>
                <input
                    type="email"
                    class="form-control"
                    id="contact_email"
                    name="contact_email"
                    value="{{ $parameter->contact_email }}" />
                <span class="text-danger">@error('contact_email'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="contact_address" class="form-label">Adresse <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="contact_address"
                    name="contact_address"
                    value="{{ $parameter->contact_address }}" />
                <span class="text-danger">@error('contact_address'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="x_social" class="form-label">Lien X <span class="text-danger">*</span></label>
                <input
                    type="url"
                    class="form-control"
                    id="x_social"
                    name="x_social"
                    value="{{ $parameter->x_social }}" />
                <span class="text-danger">@error('x_social'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="facebook_social" class="form-label">Lien Facebook <span class="text-danger">*</span></label>
                <input
                    type="url"
                    class="form-control"
                    id="facebook_social"
                    name="facebook_social"
                    value="{{ $parameter->facebook_social }}" />
                <span class="text-danger">@error('facebook_social'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="instagram_social" class="form-label">Lien Instagram <span class="text-danger">*</span></label>
                <input
                    type="url"
                    class="form-control"
                    id="instagram_social"
                    name="instagram_social"
                    value="{{ $parameter->instagram_social }}" />
                <span class="text-danger">@error('instagram_social'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="linkedin_social" class="form-label">Lien LinkedIn <span class="text-danger">*</span></label>
                <input
                    type="url"
                    class="form-control"
                    id="linkedin_social"
                    name="linkedin_social"
                    value="{{ $parameter->linkedin_social }}" />
                <span class="text-danger">@error('linkedin_social'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="youtube_social" class="form-label">Lien YouTube <span class="text-danger">*</span></label>
                <input
                    type="url"
                    class="form-control"
                    id="youtube_social"
                    name="youtube_social"
                    value="{{ $parameter->youtube_social }}" />
                <span class="text-danger">@error('youtube_social'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="tiktok_social" class="form-label">Lien TikTok <span class="text-danger">*</span></label>
                <input
                    type="url"
                    class="form-control"
                    id="tiktok_social"
                    name="tiktok_social"
                    value="{{ $parameter->tiktok_social }}" />
                <span class="text-danger">@error('tiktok_social'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="whatsapp_social" class="form-label">WhatsApp Social <span class="text-danger">*</span></label>
                <input
                    type="url"
                    class="form-control"
                    id="whatsapp_social"
                    name="whatsapp_social"
                    value="{{ $parameter->whatsapp_social }}" />
                <span class="text-danger">@error('whatsapp_social'){{ $message }}@enderror</span>
            </div>

        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection