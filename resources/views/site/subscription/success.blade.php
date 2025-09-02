@extends('layouts.site.layout')

@section('content')
<style>
    .success-icon {
        font-size: 4rem;
        color: #28a745;
    }
</style>
<section class="about-area ptb-60">
    <div class="container">
        <div class="about-content-two mb-0">
            <div class="card shadow p-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <i class="bi bi-check-circle-fill success-icon"></i>
                            </div>
                            <h1 class="text-success">{{ dtrans('messages.thank_you') }}</h1>
                            <p class="lead">{{ dtrans('messages.payment_successful') }}</p>
                            <a href="/" class="btn-success rounded-pill px-5 py-3 fw-bold shadow-sm">{{ dtrans('messages.back_home') }}</a>
                        </div>
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('assets/img/payment-success-' . app()->getLocale() . '.jpg') }}" alt="">

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection