@extends('layouts.site.layout')

@section('content')
<section class="breadscrumb-section ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>{{ dtrans('messages.business_page.breadcrumb_title') }}</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ dtrans('messages.business_page.breadcrumb_active') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
@include('site.fragments.solutions')

@include('site.fragments.tarifs', compact('plans'))

@endsection