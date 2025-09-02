@extends('layouts.site.layout')

@section('content')
<section class="breadscrumb-section ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>{{ dtrans('messages.about') }}</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ dtrans('messages.whoweare') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="about-area ptb-60">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="about-content-two mb-0">
                                    <p>{!! $about !!}</p>


                                    <a href="{{route('contact')}}" class="btn style5">
                                        {{ dtrans('messages.contact') }}
                                    </a>
                                </div>
                            </div>

                           
                        </div>
                    </div>
                </section>
@endsection