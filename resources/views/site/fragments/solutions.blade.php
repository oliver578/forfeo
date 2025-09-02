<section id="business" class="py-5 px-3 bg-white">
    <div class="container">
        <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
            <h2>{{ dtrans('messages.business.title') }}</h2>
            <p>{{ dtrans('messages.business.subtitle') }}</p>
        </div>

        <div class="py-5">
            <div class="row g-4">
                <!-- Bloc entreprises locales -->
                <div class="col-md-6">
                    <div class="bg-white rounded-4 p-4 h-100 shadow border border-light-subtle">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="bg-primary bg-gradient text-white d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 56px; height: 56px;">
                                <i class="ri-building-line"></i>
                            </div>
                            <h3 class="h5 fw-semibold m-0">
                                {{ dtrans('messages.business.local_establishments.title') }}
                            </h3>
                        </div>
                        <p class="text-muted fs-6 mb-4">
                            {{ dtrans('messages.business.local_establishments.description') }}
                        </p>
                        <ul class="list-unstyled fs-6 mb-4">
                            <li class="d-flex align-items-start mb-2">
                                <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                <span>{{ dtrans('messages.business.local_establishments.benefits.extra_revenue') }}</span>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                <span>{{ dtrans('messages.business.local_establishments.benefits.increased_visibility') }}</span>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                <span>{{ dtrans('messages.business.local_establishments.benefits.management_tools') }}</span>
                            </li>
                        </ul>
                        <a href="/register" class="btn btn-outline-primary rounded-pill fw-semibold">{{ dtrans('messages.business.local_establishments.cta') }}</a>
                    </div>
                </div>

                <!-- Bloc clients corporatifs -->
                <div class="col-md-6">
                    <div class="bg-white rounded-4 p-4 h-100 shadow border border-light-subtle">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="bg-primary bg-gradient text-white d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 56px; height: 56px;">
                                <i class="ri-store-2-line"></i>
                            </div>
                            <h3 class="h5 fw-semibold m-0">
                                {{ dtrans('messages.business.client_companies.title') }}
                            </h3>
                        </div>
                        <p class="text-muted fs-6 mb-4">
                            {{ dtrans('messages.business.client_companies.description') }}
                        </p>
                        <ul class="list-unstyled fs-6 mb-4">
                            <li class="d-flex align-items-start mb-2">
                                <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                <span>{{ dtrans('messages.business.client_companies.benefits.custom_programs') }}</span>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                <span>{{ dtrans('messages.business.client_companies.benefits.personalization') }}</span>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                <span>{{ dtrans('messages.business.client_companies.benefits.bulk_orders') }}</span>
                            </li>
                        </ul>
                        <a href="/register" class="btn btn-outline-primary rounded-pill fw-semibold">{{ dtrans('messages.business.client_companies.cta') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- SECTION FORFAITS -->
<section id="forfaits" class="py-5">
<div class="container">
<h2 class="text-center mb-4">Nos Forfaits Vedettes</h2>
<div class="row">
<div class="col-md-4 mb-4">
<div class="card h-100 shadow-sm">
<img src="{{asset('assets/img/about.png')}}" class="card-img-top" alt="Spa & détente">
<div class="card-body">
<h5 class="card-title">Spa & Détente</h5>
<p class="card-text">Accès spa + massage 60 min + tisane offerte</p>
<p class="text-primary fw-bold">129,00 $</p>
<a href="#" class="btn btn-outline-primary w-100">Voir le forfait</a>
</div>
</div>
</div>
<!-- Répéter la carte pour d’autres forfaits -->
</div>
</div>
</section>