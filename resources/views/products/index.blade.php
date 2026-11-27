@extends('layouts.app')
@section('title', 'All Products')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h1 style="font-size: 32px; font-weight: 700;">All Products</h1>
        <p class="text-muted">Browse our complete collection</p>
    </div>

    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-md-3 d-none d-md-block">
            <div class="mb-4">
                <h6 class="fw-bold d-flex justify-content-between align-items-center">
                    Categories <span>▾</span>
                </h6>
                <ul class="list-unstyled" style="font-size: 14px;">
                    <li class="mb-1"><a href="/products" class="text-accent">All</a></li>
                    <li class="mb-1"><a href="/products">Electronics</a></li>
                    <li class="mb-1"><a href="/products">Accessories</a></li>
                    <li class="mb-1"><a href="/products">Storage</a></li>
                    <li class="mb-1"><a href="/products">Home</a></li>
                </ul>
            </div>
            <hr>
            <div class="mb-4">
                <h6 class="fw-bold d-flex justify-content-between align-items-center">
                    Price <span>▾</span>
                </h6>
                <div style="font-size: 14px;">
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" checked>
                        <label class="form-check-label">All Prices</label>
                    </div>
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox">
                        <label class="form-check-label">Under $50</label>
                    </div>
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox">
                        <label class="form-check-label">$50 - $100</label>
                    </div>
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox">
                        <label class="form-check-label">$100+</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="col-md-9">
            <div class="d-flex gap-3 mb-4" style="font-size: 14px;">
                <span class="text-muted">Sort by:</span>
                <a href="#" class="fw-bold">Featured</a>
                <a href="#">Newest</a>
                <a href="#">Price: Low to High</a>
                <a href="#">Price: High to Low</a>
                <a href="#">Name: A-Z</a>
            </div>
            <div class="row g-4">
                @foreach($products as $i => $product)
                <div class="col-6 col-lg-4">
                    <div class="product-card">
                        <a href="/products/{{ $product->id }}">
                            <div class="product-img gradient-{{ ($i % 10) + 1 }}">
                                <span>{{ ['🎧','🔌','⌨️','🖥️','💾','📷','🖱️','💻','💡','🔋'][$i % 10] }}</span>
                            </div>
                        </a>
                        <div class="card-body">
                            <a href="/products/{{ $product->id }}" class="product-name">{{ $product->name }}</a>
                            <div class="product-price">${{ number_format($product->price, 2) }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
