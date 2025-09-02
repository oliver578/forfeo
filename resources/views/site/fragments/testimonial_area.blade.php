<div class="testimonial-area pb-60">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up" data-aos-duration="1200">
            <h2 class="display-5 fw-bold mb-3">{{ dtrans('messages.testimonials.title') }}</h2>
            <p class="lead text-muted">{{ dtrans('messages.testimonials.subtitle') }}</p>
        </div>
        
        <div class="testimonial-slider owl-carousel owl-theme">
            @foreach($testimonies as $testimony)
            <div class="single-testimonial-box aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200">
                <div class="content-bg mb-4">
                    <ul>
                        <li>
                            <i class="bx bxs-star"></i>
                        </li>
                        <li>
                            <i class="bx bxs-star"></i>
                        </li>
                        <li>
                            <i class="bx bxs-star"></i>
                        </li>
                        <li>
                            <i class="bx bxs-star"></i>
                        </li>
                        <li>
                            <i class="bx bxs-star"></i>
                        </li>
                        <li>
                            <span>({{$testimony->star}})</span>
                        </li>
                    </ul>
                    <p>{!!$testimony->content!!}</p>
                </div>
                <div class="client-info">
                    <img class="rounded-circle" src="{{ bucket($testimony->image) }}" alt="image">
                    <h3>{{$testimony->name}}</h3>
                    <span>{{$testimony->job}}</span>
                </div>
            </div>
            @endforeach
        </div>
        

    </div>
</div>
