@extends('admin.layouts.layout')
@section('title', 'Créer une question')
@section('content')
<div class="card card-primary card-outline mb-4">
    <div class="card-header">
        <div class="card-title">Formulaire de création</div>
    </div>
    <form action="{{ route('dashboard.faqs.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label for="question" class="form-label">Question <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="question"
                    name="question"
                    value="{{ old('question') }}"
                    aria-describedby="questionHelp" />
                    <span class="text-danger">@error('question'){{ $message }}@enderror</span>
            </div>
            <div class="mb-3">
                <label for="answer" class="form-label">Reponse <span class="text-danger">*</span></label>
                <textarea
                    class="form-control content"
                    name="answer"></textarea>
                <span class="text-danger">@error('answer'){{ $message }}@enderror</span>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection