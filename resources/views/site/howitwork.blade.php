@extends('layouts.site.layout')

@section('content')
<!-- Section Étapes -->
@include('site.fragments.how')
<!-- Section CTA optionnelle -->
<section class="section-padding">
    <div class="container text-center">
        <h2 class="mb-4">{{ dtrans('messages.how_it_works.cta_title') }}</h2>
        <p class="lead mb-4">{{ dtrans('messages.how_it_works.cta_subtitle') }}</p>
        <a href="{{ route('giftcards.index') }}" class="btn btn-primary btn-lg px-5 py-3">
            <i class="fas fa-gift me-2"></i>
            {{ dtrans('messages.how_it_works.cta_button') }}
        </a>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/comment-ca-marche.css') }}">
@endpush

@push('scripts')
<script>
    // Animation au scroll (optionnel)
    window.addEventListener('scroll', function() {
        const cards = document.querySelectorAll('.step-card');
        cards.forEach(card => {
            const cardTop = card.getBoundingClientRect().top;
            const cardVisible = 150;
            if (cardTop < window.innerHeight - cardVisible) {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }
        });
    });
    
    // Initialisation des animations
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.step-card');
        cards.forEach(card => {
            card.style.opacity = '0.8';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        });
    });
</script>
@endpush
