
<div class="room-area ptb-60">
    <div class="container">
        <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
            <h2>{{ dtrans('messages.giftcards.explore_title') }}</h2>
            <p>{{ dtrans('messages.giftcards.explore_subtitle') }}</p>
        </div>
        <div class="row justify-content-center g-4 d-flex align-items-stretch">
            @foreach($giftCards as $giftCard)
            <div class="col-lg-4 col-md-6 col-sm-6 d-flex">
                    <div class="room-item shadow rounded overflow-hidden d-flex flex-column w-100">
                        <div class="position-relative">
                            <a href="{{ route('giftcards.show', $giftCard->id) }}"><img class="img-fluid" src="{{ bucket($giftCard->image) }}" alt="{{ dtrans('messages.giftcards.image_alt') }}" style="width: 100%; height: auto;"></a>
                            <small class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-1 px-3 ms-4" style="font-size: 1rem;">
                                🎁 {{ dtrans('messages.giftcards.label') }}
                            </small>
                        </div>
                        <div class="p-4 mt-2 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h5 class="mb-0 text-truncate" style="height: 3rem; line-height: 1.5rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                    <a class="text-black" href="{{ route('giftcards.show', $giftCard->id) }}">{{ $giftCard->title }}</a>
                                </h5>
                                <div class="ps-2 d-flex align-items-center" style="min-width: 100px; gap: 2px;">
                                    <small class="bx bxs-star text-primary"></small>
                                    <small class="bx bxs-star text-primary"></small>
                                    <small class="bx bxs-star text-primary"></small>
                                    <small class="bx bxs-star text-primary"></small>
                                    <small class="bx bxs-star text-primary"></small>
                                </div>
                            </div>
                            <div class="mb-2 d-flex align-items-center gap-2">
                                @if($giftCard->old_price > $giftCard->price)
                                <span class="text-decoration-line-through text-muted small">
                                    {{ number_format($giftCard->old_price, 2) }}
                                </span>
                                @endif
                                <span class="fw-bold text-primary px-2 py-1 rounded">
                                    {{ number_format($giftCard->price, 2) }}
                                </span>
                            </div>
                            <div class="features d-flex mb-3 flex-wrap gap-3">
                                <span class="border-end pe-3"><i class="bx bx-package text-primary me-2"></i> Disponible: {{ $giftCard->quantity }}</span>
                         
                            </div>
                            <p class="text-body mb-3" style="height: 2.5rem; line-height: 1.25rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical;">
                                {{ $giftCard->description }}
                            </p>
                            <div class="d-flex justify-content-between gap-5 mt-auto">
                                <a href="{{ route('giftcards.customize', $giftCard->id) }}" class="btn style1 rounded">
                                    <i class="bx bx-edit"></i> {{ dtrans('messages.giftcards.customize') }}
                                </a>
                                
                                <a href="{{route('cart.add', $giftCard->id)}}" class="btn style1 rounded">
                                    <i class="ri-shopping-cart-fill"></i> {{ dtrans('messages.giftcards.buy') }}
                                </a>
                            </div>
                        </div>
                    </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4 pt-4" data-aos="fade-up" data-aos-duration="1200">
            <a href="{{ route('giftcards.index') }}" class="style1 rounded py-2 px-5">
                <i class="bx bx-store me-2"></i> {{ dtrans('messages.giftcards.view_all') }}
            </a>
        </div>
    </div>
</div>
