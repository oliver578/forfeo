@extends('layouts.site.layout')

@section('content')
<section class="breadscrumb-section ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>{{ dtrans('messages.terms') }}</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ url('/') }}"> {{-- Or use route('home') if defined --}}
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ dtrans('messages.terms') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="about-area ptb-60">
    <div class="container">
        <div class="about-content-two mb-0">
            <p>{!! $terms !!}</p>
        </div>
    </div>
</section>
@endsection