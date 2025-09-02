@php
$parameter = \App\Models\Parameter::first();
@endphp
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 1050; min-width: 300px;">
    <i class="bx bx-check-circle me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<!-- Header Section Start -->
<header class="header-wrap">
    <div class="header-top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-6 col-md-6">
                    <div class="header-top-left">
                        <ul class="contact-info list-style">
                            <li>
                                <i class="bx bx-phone-call"></i>
                                <a href="tel:{{$parameter->contact_phone}}">{{$parameter->contact_phone}}</a>
                            </li>
                            <li>
                                <i class="bx bx-envelope"></i>
                                <a href="mailto:{{$parameter->contact_email}}">{{$parameter->contact_email}}</a>
                            </li>
                            <li>
                                <i class="bx bx-location-plus"></i>
                                <p>{{$parameter->contact_address}}</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6 col-md-6">
                    <div class="header-top-right">
                        <ul class="social-profile list-style style1">
                            <li>
                                <a href="{{$parameter->facebook_social}}">
                                    <i class="ri-facebook-fill"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{$parameter->x_social}}">
                                    <i class="ri-twitter-fill"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{$parameter->instagram_social}}">
                                    <i class="ri-instagram-line"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{$parameter->linkedin_social}}">
                                    <i class="ri-linkedin-fill"></i>
                                </a>
                            </li>
                        </ul>
                        @php
                        $languages = [
                        'fr' => 'Fra',
                        'en' => 'Eng',
                        'es' => 'Spa',
                        ];
                        $currentLang = app()->getLocale();
                        @endphp

                        <div class="select-lang">
                            <div class="navbar-option-item navbar-language dropdown language-option">
                                <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <img src="{{ asset('assets/img/flag/' . $currentLang . '.jpg') }}" alt="flag" style="width:20px;">
                                    <span class="mx-1">{{ $languages[$currentLang] ?? strtoupper($currentLang) }}</span>
                                </button>

                                <div class="dropdown-menu language-dropdown-menu">
                                    @foreach ($languages as $code => $label)
                                    @if ($code !== $currentLang)
                                    <a class="dropdown-item" href="{{ route('lang.switch', $code) }}">
                                        <img src="{{ asset('assets/img/flag/' . $code . '.jpg') }}" alt="flag" style="width:20px;">
                                        {{ $label }}
                                    </a>
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>


                        <!-- Section Compte et Panier améliorée -->
                        <div class="d-flex align-items-center gap-3 ms-3">

                            <!-- Panier -->
                            <div class="dropdown">
                                <button class="btn btn-outline-success btn-sm rounded-circle position-relative"
                                    type="button"
                                    id="cartDropdown"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    style="width: 40px; height: 40px; overflow: visible;">

                                    <i class="bx bx-shopping-bag fs-5"></i>

                                    @if(($totalItems ?? 0) > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle 
                                badge rounded-pill bg-danger text-white"
                                        style="min-width: 18px; height: 18px; font-size: 10px; display: flex; align-items: center; justify-content: center;">
                                        {{ $totalItems }}
                                    </span>
                                    @endif

                                </button>

                                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 p-0"
                                    aria-labelledby="cartDropdown"
                                    style="min-width: 350px; margin-top: 10px;">

                                    <div class="px-3 py-3 bg-light rounded-top d-flex align-items-center justify-content-between">
                                        <h6 class="mb-0 fw-bold">
                                            <i class="bx bx-shopping-bag me-2 text-success"></i>
                                            Mon Panier
                                        </h6>
                                        @if (isset($cart) && is_array($cart) )
                                        <span class="badge bg-success rounded-pill">{{ count($cart) }}</span>
                                        @endif
                                    </div>

                                    <div class="px-3 py-2" style="max-height: 300px; overflow-y: auto;">
                                        @if(($cartTotalQuantity ?? 0) > 0)
                                        <!-- Articles du panier -->
                                        @foreach(session('cart', []) as $id => $item)
                                        <div class="d-flex align-items-center py-2 border-bottom">
                                            <div class="me-3">
                                                @if(!empty($item['image']))
                                                <img src="{{ bucket($item['image']) }}"
                                                    alt="{{ $item['title'] }}"
                                                    class="rounded-2 shadow-sm"
                                                    style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                <div class="bg-light rounded-2 d-flex align-items-center justify-content-center"
                                                    style="width: 50px; height: 50px;">
                                                    <i class="bx bx-image text-muted"></i>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 fw-semibold" style="font-size: 13px;">{{ $item['title'] }}</h6>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <span class="text-success fw-bold small">
                                                        {{ number_format($item['price'], 2, ',', ' ') }}
                                                        <span class="text-muted">x{{ $item['quantity'] }}</span>
                                                    </span>
                                                    <form action="{{ route('cart.destroy', $id) }}" method="POST" class="d-inline"
                                                        onsubmit="return confirm('Supprimer cet article ?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-1"
                                                            style="width: 24px; height: 24px;" title="Supprimer">
                                                            <i class="bx bx-trash" style="font-size: 12px;"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach

                                        <!-- Total et Actions -->
                                        <div class="py-3">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span class="fw-bold">Total:</span>
                                                <span class="fw-bold text-danger fs-5">
                                                    {{ number_format(collect(session('cart', []))->sum(function($item) { return $item['price'] * $item['quantity']; }), 2, ',', ' ') }}
                                                </span>
                                            </div>
                                            <div class="d-grid gap-2">
                                                <div class="row g-1">
                                                    <div class="col-6">
                                                        <a href="{{ route('cart.index') }}" class="btn btn-success btn-sm w-100">
                                                            <i class="bx bx-shopping-bag me-1"></i>
                                                            Voir
                                                        </a>
                                                    </div>
                                                    <div class="col-6">
                                                        <form action="{{ route('cart.empty') }}" method="POST" class="w-100"
                                                            onsubmit="return confirm('Vider le panier ?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                                                <i class="bx bx-trash me-1"></i>
                                                                Vider
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @else
                                        <!-- Panier vide -->
                                        <div class="text-center py-4">
                                            <i class="bx bx-shopping-bag text-muted" style="font-size: 3rem;"></i>
                                            <h6 class="text-muted mt-2 mb-1">Panier vide</h6>
                                            <p class="text-muted small mb-3">Ajoutez des articles à votre panier</p>
                                            <a href="{{ route('client.giftcards.index') }}" class="btn btn-primary btn-sm">
                                                <i class="bx bx-arrow-back me-1"></i>
                                                Continuer les achats
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <!-- Compte -->
                            <div class="dropdown">
                                <button class="btn btn-outline-primary btn-sm rounded-circle p-2 position-relative"
                                    type="button"
                                    id="accountDropdown"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    style="width: 40px; height: 40px;">
                                    <i class="bx bx-user fs-5"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3"
                                    aria-labelledby="accountDropdown"
                                    style="min-width: 200px; margin-top: 10px;">
                                    @if(isset($authUser) && $authUser)
                                    <li class="px-3 py-2 bg-light rounded-top">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                <i class="bx bx-user text-white"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">{{ $authUser->name }}</h6>
                                                <small class="text-muted">Connecté</small>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider my-0">
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ 
                                            Auth::guard('partners')->check() ? route('partner.index') : 
                                            (Auth::guard('clients')->check() ? route('client.index') : 
                                            (Auth::guard('web')->check() ? route('dashboard.index') : '#'))
                                        }}">
                                            <i class="bx bx-user-circle me-2 text-primary"></i>
                                            Mon Compte
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider my-1">
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="bx bx-log-out me-2"></i>
                                            Déconnexion
                                        </a>
                                    </li>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                        <input type="hidden" name="type" value="{{ 
                                                Auth::guard('web')->check() ? 'user' : (Auth::guard('clients')->check() ? 'client' : 'partner') 
                                            }}">
                                    </form>
                                    @else
                                    <li class="px-3 py-2 text-center">
                                        <i class="bx bx-user-circle fs-1 text-muted mb-2"></i>
                                        <p class="mb-0 text-muted small">Non connecté</p>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider my-1">
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('register') }}">
                                            <i class="bx bx-user-plus me-2 text-primary"></i>
                                            Inscription
                                        </a>
                                    </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-bottom">
        <div class="container">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="{{route('home')}}">
                    <img width="150px" class="logo-light" src="{{bucket($parameter->logo)}}" alt="logo">
                </a>
                <div class="collapse navbar-collapse main-menu-wrap" id="navbarSupportedContent">
                    <div class="menu-close d-lg-none">
                        <a href="javascript:void(0)"> <i class="ri-close-line"></i></a>
                    </div>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a href="{{route('home')}}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                                {{ dtrans('messages.home') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('howitsworks')}}" class="nav-link {{ request()->routeIs('howitsworks') ? 'active' : '' }}">
                                {{ dtrans('messages.how_its_works') }}
                            </a>
                        </li>
                        @guest()
                        <li class="nav-item">
                            <a href="{{route('login')}}" class="nav-link">
                                {{ dtrans('messages.for_companies') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('login')}}" class="nav-link">
                                {{ dtrans('messages.for_employees') }}
                            </a>
                        </li>
                        @endguest
                        <li class="nav-item">
                            <a href="{{route('contact')}}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                                {{ dtrans('messages.contacts.title') }}
                            </a>
                        </li>
                        <li class="nav-item d-lg-none">
                            <a href="/login" class="nav-link btn style1">{{ dtrans('messages.login') }}</a>
                        </li>
                    </ul>
                    <div class="other-options md-none">
                        <div class="option-item">
                            @if(isset($authUser) && $authUser)
                            <a class="dropdown-item py-2 btn style1" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                                Déconnexion
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                                <input type="hidden" name="type" value="{{ 
                                        Auth::guard('web')->check() ? 'user' : (Auth::guard('clients')->check() ? 'client' : 'partner') 
                                    }}">
                            </form>
                            @else
                            <a href="/login" class="btn style1">{{ dtrans('messages.login') }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            </nav>
            <div class="search-area">
                <form action="#" method="post">
                    <input type="search" placeholder="Search...">
                    <a href="#"><i class="ri-search-line"></i></a>
                </form>
            </div>
            <div class="mobile-bar-wrap">
                <button class="searchbtn d-lg-none"><i class="ri-search-line"></i></button>
                <div class="mobile-menu d-lg-none">
                    <a href="javascript:void(0)"><i class="ri-menu-line"></i></a>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
    /* Animation pour les dropdowns */
    .dropdown-menu {
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        display: block;
        visibility: hidden;
    }

    .dropdown-menu.show {
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
    }

    /* Effet hover sur les boutons */
    .btn-outline-primary:hover,
    .btn-outline-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    /* Style pour les items du dropdown */
    .dropdown-item {
        transition: all 0.2s ease;
        border-radius: 6px;
        margin: 2px 6px;
    }

    .dropdown-item:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }

    /* Badge animation */
    .badge {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    /* Alerte de succès */
    .alert {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* Bouton supprimer dans le panier */
    .btn-outline-danger:hover {
        background-color: #000 !important;
        border-color: #000 !important;
        color: #fff !important;
    }
</style>