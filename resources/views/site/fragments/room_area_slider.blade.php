<div class="room-area pb-60">
    <div class="container">
        <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
            <h2>{{ dtrans('messages.partners.featured_title') }}</h2>
            <p>{{ dtrans('messages.partners.featured_subtitle') }}</p>
        </div>

        <div id="partnerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000" data-aos="fade-up" data-aos-duration="1200">
            <div class="carousel-inner">
                @foreach($partners->chunk(4) as $chunkIndex => $partnersChunk)
                    <div class="carousel-item @if($chunkIndex === 0) active @endif">
                        <div class="row justify-content-center">
                            @foreach($partnersChunk as $partner)
                                <div class="col-12 col-md-3 d-flex align-items-stretch mb-4">
                            <a href="{{ route('partners.show', $partner->id) }}">
                                    <div class="card shadow rounded overflow-hidden w-100 d-flex flex-column">
                                        <div class="position-relative">
                                            <img src="{{ bucket($partner->image) }}" class="card-img-top" alt="{{ dtrans('messages.partners.image_alt') }}">
                                            <small class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-1 px-3 ms-3" style="font-size: 0.85rem;">
                                                {{ $partner->giftCards->count() }} {{ dtrans('messages.partners.gift_card') }}{{ $partner->giftCards->count() > 1 ? 's' : '' }}
                                            </small>
                                        </div>
                                        <div class="card-body d-flex flex-column justify-content-between pt-3">
                                            <div>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <h5 class="card-title mb-0 text-truncate" style="max-width: 65%;">{{ $partner->name }}</h5>
                                                    <span class="badge bg-primary text-capitalize">{{ $partner->slug }}</span>
                                                </div>
                                                <div class="d-flex flex-wrap mb-3 text-muted small">
                                                    <div class="me-3 d-flex align-items-center text-truncate" style="max-width: 120px;">
                                                        <i class="bx bx-buildings text-primary me-1"></i>
                                                        {{ $partner->company_name ?? dtrans('messages.partners.company_default') }}
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <i class="bx bx-map text-primary me-1"></i>
                                                        {{ $partner->city->name ?? dtrans('messages.partners.city_default') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="text-center mt-4" data-aos="fade-up" data-aos-duration="1200">
            <a href="{{ route('partners.index') }}" class="style1 rounded py-2 px-5">
                <i class="bx bx-store me-2"></i> {{ dtrans('messages.partners.view_all') }}
            </a>
        </div>
    </div>
</div>


@push('styles')
<style>
    .btn.style2 {
        background-color: transparent;
        color: var(--bs-primary);
        border: 1px solid var(--bs-primary);
        transition: all 0.3s ease;
    }
    .btn.style2:hover {
        background-color: var(--bs-primary);
        color: white;
        border: 1px solid var(--bs-primary);
    }
    .btn.style2.disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .room-item {
        transition: transform 0.3s ease;
    }
    .room-item:hover {
        transform: translateY(-5px);
    }
</style>
@endpush
