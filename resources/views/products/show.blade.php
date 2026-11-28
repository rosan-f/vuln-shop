@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container">
    <nav aria-label="Breadcrumb" class="pt-4">
        <ol class="breadcrumb"><li class="breadcrumb-item"><a href="/">Home</a></li><li class="breadcrumb-item"><a href="/products">Products</a></li><li class="breadcrumb-item active">{{ $product->name }}</li></ol>
    </nav>
    <section class="detail-layout">
        <div class="detail-image"><img src="{{ asset($product->image) }}" alt="{{ $product->name }}"></div>
        <div class="detail-copy">
            <div class="section-label">{{ $product->category ?? 'COLLECTION' }}</div>
            <h1>{{ $product->name }}</h1>
            <div class="detail-price">${{ number_format($product->price, 2) }}</div>
            <p class="detail-description">{{ $product->description }}</p>
            <hr class="my-4">
            <form method="POST" action="/orders">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input id="quantity" type="number" name="qty" value="1" class="form-control">
                        <small class="text-secondary">Select quantity</small>
                    </div>
                    <div class="col-8">
                        <label for="coupon" class="form-label">Coupon code</label>
                        <input id="coupon" type="text" name="coupon" class="form-control" placeholder="Enter a code">
                        <small class="text-secondary">Example: HEMAT50</small>
                    </div>
                </div>
                <button type="submit" class="btn-vs-primary w-100">Add to cart · ${{ number_format($product->price, 2) }}</button>
            </form>
            <aside class="lab-note">
                <strong>Learning environment note</strong>
                <ul class="mb-0 mt-2">
                    <li>Quantity and stock validation are part of the training material.</li>
                    <li>The sample coupon code is HEMAT50.</li>
                </ul>
            </aside>
        </div>
    </section>
    @if($related->count())
        <section class="section-block border-top">
            <div class="section-head"><div><div class="section-label">YOU MAY ALSO LIKE</div><h2 class="section-title">More to explore</h2></div><a class="section-more" href="/products">View all</a></div>
            <div class="product-grid">
                @foreach($related as $rel)
                    <article class="product-card">
                        <a href="/products/{{ $rel->id }}" class="product-img" aria-label="View {{ $rel->name }}"><img src="{{ asset($rel->image) }}" alt="{{ $rel->name }}" loading="lazy"></a>
                        <div class="card-body"><div class="product-category">{{ $rel->category }}</div><a href="/products/{{ $rel->id }}" class="product-name">{{ $rel->name }}</a><div class="product-price">${{ number_format($rel->price, 2) }}</div></div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
