@extends('partner.layouts.layout')
@section('title', 'Créer un forfait')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire de création</div>
    </div>
    <form action="{{ route('partner.subscriptions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    value="{{ old('name') }}" />
                <span class="text-danger">@error('name'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="monthly_price" class="form-label">Prix mensuel <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="monthly_price"
                    name="monthly_price"
                    value="{{ old('monthly_price') }}" />
                <span class="text-danger">@error('monthly_price'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="yearly_price" class="form-label">Prix annuel <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control"
                    id="yearly_price"
                    name="yearly_price"
                    value="{{ old('yearly_price') }}" />
                <span class="text-danger">@error('yearly_price'){{ $message }}@enderror</span>
            </div>

        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection