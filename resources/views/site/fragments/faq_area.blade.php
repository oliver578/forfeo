<section class="accordion-area pb-60">
    <div class="container">
        <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
            <h2>{{ dtrans('messages.faq.title') }}</h2>
            <p>{{ dtrans('messages.faq.subtitle') }}</p>
        </div>
        <div class="align-items-center">
            <div class="faq-accordion" data-aos="fade-up" data-aos-duration="1200">
                <div class="row">
                    <div class="col-md-6">
                <ul class="accordion">
                    @for($i=0; $i < intval(count($faqs)/2); $i++)
                        <li class="accordion-item">
                            <a class="accordion-title {{$i == 0 ? 'active': ''}}" href="javascript:void(0)">
                                <i class="bx bx-chevron-down"></i>
                                {{$faqs[$i]->question}}
                            </a>
                            <div class="accordion-content {{$i == 0 ? 'show': ''}}">
                                <p>
                                {!! $faqs[$i]->answer !!}
                            </p>
                            </div>
                        </li>
                    @endfor
                </ul>
                    </div>
                    <div class="col-md-6">
                <ul class="accordion">
                    @for($i=intval(count($faqs)/2); $i < count($faqs); $i++)
                        <li class="accordion-item">
                            <a class="accordion-title" href="javascript:void(0)">
                                <i class="bx bx-chevron-down"></i>
                                {{$faqs[$i]->question}}
                            </a>
                            <div class="accordion-content">
                                <p>
                                {!! $faqs[$i]->answer !!}
                            </p>
                            </div>
                        </li>
                    @endfor
                </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>