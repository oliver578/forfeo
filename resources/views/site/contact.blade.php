@extends('layouts.site.layout')

@section('content')

<section class="contact-form-area ptb-60">
    <div class="container">
        <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
            <h2>{{ dtrans('messages.contact') }}</h2>
            <p>{{ dtrans('messages.contacts.subtitle') }}</p>
        </div>

        <div class="row align-items-end">
            <div class="col-lg-6" data-aos="fade-up" data-aos-duration="1200">
                <form class="contact__form contact-form" method="post" action="{{ route('contact.send') }}">
                    @csrf
                    <h3>{{ dtrans('messages.contacts.heading') }}</h3>

                    <div class="row">
                        <div class="col-lg-6 col-sm-6">
                            <div class="form-group">
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                       placeholder="{{ dtrans('messages.contacts.name') }}" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-6">
                            <div class="form-group">
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                       placeholder="{{ dtrans('messages.contacts.email') }}" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-6">
                            <div class="form-group">
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       placeholder="{{ dtrans('messages.contacts.phone') }}" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-6">
                            <div class="form-group">
                                <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" 
                                       placeholder="{{ dtrans('messages.contacts.subject') }}" value="{{ old('subject') }}" required>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @csrf
                        <div class="col-12">
                            <div class="form-group">
                                <textarea name="message" class="form-control @error('message') is-invalid @enderror" id="message" 
                                          cols="30" rows="6" placeholder="{{ dtrans('messages.contacts.message') }}" required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12">
                            <button type="submit" class="btn style1 col-md-12 col-lg-12">
                                {{ dtrans('messages.contacts.submit') }}
                                <i class="bx bx-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-duration="1600">
                <div class="contact-img">
                    <img height="100px" src="{{ bucket($parameter->pages_image) }}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

@endsection