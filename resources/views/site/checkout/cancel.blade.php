@extends('layouts.site.layout')

@section('content')
<style>
    .cancel-icon {
        font-size: 4rem;
        color: #dc3545;
    }
</style>
<section class="about-area ptb-60">
    <div class="container">
        <div class="about-content-two mb-0">
            <div class="card shadow p-4">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-x-circle-fill cancel-icon"></i>
                    </div>
                    <h1 class="text-danger">Paiement annulé</h1>
                    <p class="lead">Votre paiement n'a pas pu être finalisé.</p>
                    <a href="/" class="btn btn-success rounded-pill px-5 py-3 fw-bold shadow-sm">Retour à l'accueil</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection