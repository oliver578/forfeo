@extends('layouts.site.layout')
@section('content')
<section class="breadscrumb-section ptb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadscrumb-contain">
                    <h2>Votre Panier</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    <i class="bx bx-home-circle"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Panier</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container my-5">
    <div class="justify-content-center">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header text-center py-4 rounded-top">
                <h2 class="mb-0 fw-bold">
                    <i class="bx bx-shopping-bag me-2"></i>
                    Mon Panier
                </h2>
            </div>
            <div class="card-body p-4">
                @if(count($cart))
                <div class="row">
                    <div class="col-md-8">
                        <!-- Version Desktop -->
                        <div class="d-none d-md-block">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr class="bg-light">
                                            <th class="border-0 py-3 fw-semibold text-muted">PRODUIT</th>
                                            <th class="border-0 py-3 fw-semibold text-muted text-center">PRIX</th>
                                            <th class="border-0 py-3 fw-semibold text-muted text-center">QUANTITÉ</th>
                                            <th class="border-0 py-3 fw-semibold text-muted text-center">TOTAL</th>
                                            <th class="border-0 py-3 fw-semibold text-muted text-center">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cart as $id => $item)
                                        <tr class="border-bottom">
                                            <td class="py-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        @if(!empty($item['image']))
                                                        <img src="{{ bucket($item['image']) }}"
                                                            alt="{{ $item['title'] }}"
                                                            class="rounded-3 shadow-sm"
                                                            width="60p">
                                                        @else
                                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                                                            style="width: 80px; height: 80px;">
                                                            <i class="bx bx-image text-muted fs-2"></i>
                                                        </div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0 fw-semibold">{{ $item['title'] }}</h6>
                                                        <small class="text-muted">forfait cadeau</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center py-4">
                                                <span class="fw-bold text-primary">{{ number_format($item['price'], 2, ',', ' ') }}</span>
                                            </td>
                                            <td class="text-center py-4">
                                                <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="input-group" style="width: 120px; margin: 0 auto;">
                                                        <input type="number"
                                                            name="quantity"
                                                            value="{{ $item['quantity'] }}"
                                                            min="1"
                                                            class="form-control form-control-sm text-center border-primary"
                                                            onchange="this.form.submit()">
                                                    </div>
                                                </form>
                                            </td>
                                            <td class="text-center py-4">
                                                <span class="fw-bold fs-5 text-success">{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }}</span>
                                            </td>
                                            <td class="text-center py-2">
                                                <form action="{{ route('cart.destroy', $id) }}" method="POST"
                                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cet article ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a title="{{ dtrans('messages.giftcards.customize') }}" href="{{ route('giftcards.customize', $id) }}">
                                                        <i class="bx bx-edit me-1"></i>
                                                        
                                                    </a>
                                                    <button type="submit" class="px-3">
                                                        <i class="bx bx-trash me-1"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Version Mobile -->
                        <div class="d-block d-md-none">
                            @foreach($cart as $id => $item)
                            <div class="card mb-3 border-0 shadow-sm">
                                <div class="card-body p-3">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            @if(!empty($item['image']))
                                            <img src="{{ bucket($item['image']) }}"
                                                alt="{{ $item['title'] }}"
                                                class="img-fluid rounded-3 shadow-sm">
                                            @else
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                                                style="height: 80px;">
                                                <i class="bx bx-image text-muted fs-2"></i>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="col-8">
                                            <h6 class="mb-1 fw-semibold">{{ $item['title'] }}</h6>
                                            <p class="text-muted mb-2 small">Prix unitaire: {{ number_format($item['price'], 2, ',', ' ') }}</p>

                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="input-group" style="width: 100px;">
                                                        <input type="number"
                                                            name="quantity"
                                                            value="{{ $item['quantity'] }}"
                                                            min="1"
                                                            class="form-control form-control-sm text-center"
                                                            onchange="this.form.submit()">
                                                    </div>
                                                </form>
                                                <span class="fw-bold text-success">{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }}</span>
                                            </div>

                                            <form action="{{ route('cart.destroy', $id) }}" method="POST"
                                                onsubmit="return confirm('Voulez-vous vraiment supprimer cet article ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm w-100">
                                                    <i class="bx bx-trash me-1"></i>
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-4">
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom complet</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="contact" class="form-label">Téléphone ou email</label>
                                <input type="text" class="form-control" name="contact" required>
                            </div>
                            <hr>
                            <button type="submit" class="btn btn-success rounded-pill px-5 py-3 fw-bold shadow-sm">
                                <i class="bx bx-credit-card me-2"></i>
                                Passer au Paiement
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Total et Checkout -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card bg-light border-0 rounded-3">
                            <div class="card-body p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h4 class="mb-0 fw-bold text-primary">
                                            Total: <span class="text-danger">{{ number_format($total, 2, ',', ' ') }}</span>
                                        </h4>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="bx bx-shopping-bag text-muted" style="font-size: 5rem;"></i>
                    </div>
                    <h4 class="text-muted mb-3">Votre panier est vide</h4>
                    <p class="text-muted mb-4">Découvrez nos forfaits cadeaux et ajoutez-les à votre panier</p>
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg rounded-pill px-4">
                        <i class="bx bx-arrow-back me-2"></i>
                        Continuer mes achats
                    </a>
                </div>
                @endif
            </div>
            </form>
        </div>
    </div>
</div>

<style>
    .table th {
        font-size: 0.875rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .card {
        transition: all 0.3s ease;
    }

    .btn-danger:hover {
        background-color: #000 !important;
        border-color: #000 !important;
        color: #fff !important;
    }

    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .input-group input:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }
</style>
@endsection