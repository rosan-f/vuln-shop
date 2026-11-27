@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="font-size: 14px;">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/products">Products</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-6">
            <div class="product-img gradient-{{ ($product->id % 10) + 1 }}" style="height: 400px; border-radius: 16px;">
                <span style="font-size: 80px;">{{ ['🎧','🔌','⌨️','🖥️','💾','📷','🖱️','💻','💡','🔋'][($product->id - 1) % 10] }}</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="section-label">{{ $product->category ?? 'PRODUCTS' }}</div>
            <h1 style="font-size: 28px; font-weight: 700; margin-bottom: 8px;">{{ $product->name }}</h1>
            <div style="font-size: 28px; font-weight: 700; color: var(--vs-accent); margin-bottom: 24px;">
                ${{ number_format($product->price, 2) }}
            </div>
            <p style="color: var(--vs-muted); line-height: 1.7;">{{ $product->description }}</p>

            <hr class="my-4">

            <!-- Order Form - accepts negative qty -->
            <form method="POST" action="/orders">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <label class="form-label fw-medium" style="font-size: 14px;">Quantity</label>
                        <input type="number" name="qty" value="1" class="form-control" style="border-radius: 8px;">
                        <small class="text-muted">Try negative values!</small>
                    </div>
                    <div class="col-8">
                        <label class="form-label fw-medium" style="font-size: 14px;">Coupon Code</label>
                        <input type="text" name="coupon" class="form-control" placeholder="Enter coupon" style="border-radius: 8px;">
                        <small class="text-muted">Try: HEMAT50 (reusable!)</small>
                    </div>
                </div>
                <button type="submit" class="btn btn-vs-primary w-100 py-3">
                    Add to Cart — ${{ number_format($product->price, 2) }}
                </button>
            </form>

            <div class="mt-4 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
                <strong>⚠️ Vuln Notes:</strong>
                <ul class="mb-0 mt-1">
                    <li>Negative quantity accepted → negative total</li>
                    <li>Coupon HEMAT50 can be reused unlimited times</li>
                    <li>No stock validation</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($related->count() > 0)
    <section class="mt-5 pt-5" style="border-top: 1px solid var(--vs-border);">
        <h3 class="section-title">Related Products</h3>
        <div class="row g-4">
            @foreach($related as $i => $rel)
            <div class="col-6 col-md-3">
                <div class="product-card">
                    <a href="/products/{{ $rel->id }}">
                        <div class="product-img gradient-{{ ($rel->id % 10) + 1 }}" style="height: 160px;">
                            <span style="font-size: 32px;">{{ ['🎧','🔌','⌨️','🖥️','💾','📷','🖱️','💻','💡','🔋'][($rel->id - 1) % 10] }}</span>
                        </div>
                    </a>
                    <div class="card-body">
                        <a href="/products/{{ $rel->id }}" class="product-name">{{ $rel->name }}</a>
                        <div class="product-price">${{ number_format($rel->price, 2) }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
