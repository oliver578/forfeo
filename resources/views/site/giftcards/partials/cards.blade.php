{{-- resources/views/site/giftcards/partials/cards.blade.php --}}
@if($giftCards->count() > 0)
    @foreach($giftCards->take(6) as $giftCard)
    <div class="col-lg-6 col-md-6 col-sm-12 d-flex giftcard-item show">
        <div class="room-item shadow rounded overflow-hidden d-flex flex-column w-100">
            <div class="position-relative">
                <img class="img-fluid" 
                     src="{{ bucket($giftCard->image) }}" 
                     alt="{{ dtrans('messages.giftcards.image_alt') }}" 
                     style="width: 100%; height: 280px; object-fit: cover;">
                <div class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-2 px-3 ms-4 d-flex align-items-center gap-2" style="font-size: 1rem;">
                    <div class="d-flex align-items-center gap-1">
                        @if($giftCard->old_price > $giftCard->price)
                        <span class="text-decoration-line-through" style="font-size: 0.8rem;">
                            {{ number_format($giftCard->old_price, 2) }}CAD
                        </span>
                        @endif
                        <span class="fw-bold">
                            {{ number_format($giftCard->price, 2) }}CAD
                        </span>
                    </div>
                </div>
                @if($giftCard->partner->category)
                    <span class="position-absolute top-0 end-0 bg-secondary text-white rounded-bottom-start py-1 px-2" 
                          style="font-size: 0.9rem; font-weight: 600;">
                        {{ $giftCard->partner->category->name }}
                    </span>
                @endif
            </div>
            <div class="p-4 mt-2 d-flex flex-column flex-grow-1">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <h5 class="mb-0 text-truncate" style="height: 3rem; line-height: 1.5rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                        {{ $giftCard->title }}
                    </h5>
                    <div class="ps-2 d-flex align-items-center" style="min-width: 100px; gap: 2px;">
                        <small class="bx bxs-star text-warning"></small>
                        <small class="bx bxs-star text-warning"></small>
                        <small class="bx bxs-star text-warning"></small>
                        <small class="bx bxs-star text-warning"></small>
                        <small class="bx bxs-star text-warning"></small>
                    </div>
                </div>
                <div class="mb-2 d-flex align-items-center gap-2">
                    <div class="features d-flex flex-wrap gap-3">
                        @if($giftCard->expires_at)
                        <span class="text-danger fst-italic d-flex align-items-center gap-1">
                            <i class="bx bx-time text-primary"></i>
                            {{ ucfirst(\Carbon\Carbon::parse($giftCard->expires_at)->locale(app()->getLocale())->translatedFormat('j F Y')) }}
                        </span>
                        @endif
                    </div>
                </div>
                <p class="text-body mb-3" style="height: 2.5rem; line-height: 1.25rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical;">
                    {{ $giftCard->description }}
                </p>
                <div class="d-flex justify-content-between gap-2 mt-auto">
                    <a href="{{ route('giftcards.show', $giftCard->id) }}" class="btn style1 rounded py-2 px-3 flex-fill text-center">
                        <i class="bx bx-info-circle me-1"></i> {{ dtrans('messages.giftcards.view_more') }}
                    </a>
                    <a href="booking-form.html" class="btn style1 rounded py-2 px-3 flex-fill text-center">
                        <i class="bx bx-shopping-cart me-1"></i> {{ dtrans('messages.giftcards.buy') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@else
    <div class="col-12">
        <div class="no-results text-center py-5">
            <div class="alert alert-info">
                <i class="bx bx-gift bx-lg mb-3"></i>
                <h4>Aucune forfait cadeau trouvée</h4>
                <p>Essayez de modifier vos critères de recherche ou explorez toutes nos catégories.</p>
                <a href="{{ route('giftcards.index') }}" class="btn btn-primary btn-rounded">
                    Voir toutes les forfaits cadeaux
                </a>
            </div>
        </div>
    </div>
@endif