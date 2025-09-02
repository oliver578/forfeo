<section id="business" class="py-5 px-3 bg-light">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1200">
            <h2 class="display-5 fw-bold text-dark mb-3">Nos Forfaits</h2>
            <p class="lead text-muted col-lg-6 mx-auto">{{dtrans('messages.packages.subtitle')}}</p>
        </div>

        <!-- Plans Grid -->
        <div class="row g-4 justify-content-center">
            @foreach($plans as $plan)
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm position-relative @if($plan->is_popular) border border-primary border-3 @endif" 
                     style="border-radius: 15px;">
                    
                    @if($plan->is_popular)
                    <div class="position-absolute top-0 start-50 translate-middle">
                        <span class="badge bg-primary px-3 py-2 rounded-pill shadow">
                            <i class="fas fa-star me-1"></i>{{ dtrans('messages.packages.popular') }}
                        </span>
                    </div>
                    @endif

                    <div class="card-body text-center p-4 @if($plan->is_popular) pt-5 @else pt-4 @endif">
                        <!-- Plan Icon -->
                        <div class="mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 70px; height: 70px;">
                                <i class="fas fa-rocket fs-3 text-primary"></i>
                            </div>
                        </div>

                        <!-- Plan Name -->
                        <h4 class="fw-bold text-dark mb-3">{{ $plan->name }}</h4>

                        <!-- Price -->
                        <div class="mb-4">
                            <h2 class="display-6 fw-bold text-primary mb-0">{{ $plan->monthly_price }}</h2>
                            <small class="text-muted">CAD {{ dtrans('messages.packages.per_month') }}</small>
                        </div>

                        <!-- Features -->
                        <ul class="list-unstyled text-start mb-4">
                            @foreach($plan->items as $item)
                            <li class="mb-2 d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2 flex-shrink-0"></i>
                                <span class="text-dark">{{$item->name}}</span>
                            </li>
                            @endforeach
                        </ul>

                        <!-- CTA Button -->
                        <div class="d-grid">
                            <a href="{{route('subscription.checkout', ['plan' => $plan->id])}}" 
                               class="btn @if($plan->is_popular) btn-primary @else btn-outline-primary @endif btn-lg py-3 rounded-pill fw-semibold">
                                {{ dtrans('messages.packages.choose') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Trust Section -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <div class="d-flex justify-content-center align-items-center flex-wrap gap-4 text-muted">
                    <span class="d-flex align-items-center">
                        <i class="fas fa-shield-alt text-success me-2"></i>
                        Sécurisé SSL
                    </span>
                    <span class="d-flex align-items-center">
                        <i class="fas fa-sync-alt text-primary me-2"></i>
                        Annulation libre
                    </span>
                    <span class="d-flex align-items-center">
                        <i class="fas fa-headset text-info me-2"></i>
                        Support 24/7
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Minimal custom styles - mostly Bootstrap utilities */
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}
</style>