@php
$parameter = \App\Models\Parameter::first();
@endphp
<section class="banner-slider owl-carousel">
    <div class="single-banner-part">
        <img src="{{ $parameter && $parameter->banner_image1 ? bucket($parameter->banner_image1) : asset('assets/img/slider/slider-1.jpg') }}" alt="Banner" class="banner-bg-image">
        <div class="banner-overlay"></div>
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-8">
                    <div class="banner-iner">
                        <h2>{{ dtrans('messages.banner.experience_offer') }}</h2>
                        <a href="{{route('giftcards.index')}}" class="banner-btn">{{ dtrans('messages.banner.buy_card') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="single-banner-part">
        <img src="{{ $parameter && $parameter->banner_image2 ? bucket($parameter->banner_image2) : asset('assets/img/slider/slider-2.jpg') }}" alt="Banner" class="banner-bg-image">
        <div class="banner-overlay"></div>
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-8">
                    <div class="banner-iner">
                        <h2>{{ dtrans('messages.banner.join_network') }}</h2>
                        <a href="{{route('register')}}" class="banner-btn">{{ dtrans('messages.banner.become_partner') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="single-banner-part">
        <img src="{{ $parameter && $parameter->banner_image3 ? bucket($parameter->banner_image3) : asset('assets/img/slider/slider-3.jpg') }}" alt="Banner" class="banner-bg-image">
        <div class="banner-overlay"></div>
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-8">
                    <div class="banner-iner">
                        <h2>{{ dtrans('messages.banner.contact_question') }}</h2>
                        <a href="{{ route('contact') }}" class="banner-btn">{{ dtrans('messages.banner.contact_us') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Nouveau style pour l'image */
.banner-slider .single-banner-part {
  position: relative;
  z-index: 2;
  height: 600px;
  display: flex;
  align-items: center;
  overflow: hidden; /* Important pour contenir l'image */
}

.banner-slider .single-banner-part .banner-bg-image {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  z-index: -2;
}

.banner-slider .single-banner-part:after {
  position: absolute;
  content: "";
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: #0b1c39;
  opacity: 0.5;
  z-index: -1;
}

.banner-slider .single-banner-part .banner-iner {
  text-align: center;
  position: relative;
  z-index: 3;
}

.banner-slider .single-banner-part .banner-iner h5 {
  font-size: 16px;
  text-transform: uppercase;
  letter-spacing: 4.5px;
  color: #fff;
  font-weight: 400;
}

.banner-slider .single-banner-part .banner-iner h2 {
  font-size: 60px;
  font-weight: 700;
  color: #fff;
  line-height: 70px;
  margin: 19px 0 36px;
}

.banner-slider .owl-nav button.owl-next, 
.banner-slider .owl-nav button.owl-prev {
  border: 2px solid #d4d7dc;
  height: 50px;
  width: 50px;
  line-height: 50px;
  text-align: center;
  font-size: 20px;
  color: #d4d7dc;
  background-color: transparent;
  position: absolute;
  left: 50px;
  top: 47%;
  display: inline-block;
  border-radius: 50%;
  -webkit-transition: 0.5s;
  transition: 0.5s;
  z-index: 4; /* Au-dessus de tout */
}

.banner-slider .owl-nav button.owl-next i, 
.banner-slider .owl-nav button.owl-prev i {
  font-size: 25px;
  font-weight: 600;
  position: relative;
  top: 4px;
  left: 11px;
  color: #fff;
}

.banner-slider .owl-nav button.owl-next:hover, 
.banner-slider .owl-nav button.owl-prev:hover {
  background-color: var(--mainColor);
  border: 2px solid var(--mainColor);
  color: #fff;
}

.banner-slider .owl-nav button.owl-next {
  left: auto;
  right: 50px;
}

.banner-slider .owl-item.active .banner-iner h5,
.banner-slider .owl-item.active .banner-iner h2,
.banner-slider .owl-item.active .banner-iner .banner-btn {
  -webkit-animation: animmate_In_Left 1s ease 0s both;
  animation: animmate_In_Left 1s ease 0s both;
}

.banner-slider .owl-item.active .banner-iner h5 {
  -webkit-animation-delay: 0.3s;
  animation-delay: 0.3s;
}

.banner-slider .owl-item.active .banner-iner h2 {
  -webkit-animation-delay: 0.5s;
  animation-delay: 0.5s;
}

.banner-slider .owl-item.active .banner-iner .banner-btn {
  -webkit-animation-delay: 0.7s;
  animation-delay: 0.7s;
}
</style>