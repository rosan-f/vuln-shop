@extends('layouts.app')
@section('title', 'Search Results')

@section('content')
<div class="container content-shell">
    <header class="page-intro">
        <div class="section-label">FIND WHAT YOU NEED</div>
        <h1>Search results</h1>
    </header>
    <form action="/search" method="GET" class="mb-4" style="max-width:560px">
        <div class="input-group">
            <input type="search" name="q" class="form-control" value="{!! $q !!}" placeholder="Search product names or descriptions">
            <button type="submit" class="btn-vs-primary">Search</button>
        </div>
    </form>
    <p class="text-secondary mb-4">Results for: <strong>{!! $q !!}</strong> · {{ count($products) }} products</p>
    @if(count($products))
        <div class="product-grid">
            @foreach($products as $product)
                <article class="product-card">
                    <a href="/products/{{ $product->id }}" class="product-img" aria-label="View {{ $product->name }}"><img src="{{ asset($product->image) }}" alt="{{ $product->name }}" loading="lazy"></a>
                    <div class="card-body">
                        <div class="product-category">{{ $product->category }}</div>
                        <a href="/products/{{ $product->id }}" class="product-name">{{ $product->name }}</a>
                        <div class="product-price">${{ number_format($product->price, 2) }}</div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="content-card"><h2 class="h4">No products found</h2><p class="mb-0">Try another search or browse <a href="/products">all products</a>.</p></div>
    @endif
    <aside class="lab-note"><strong>SQL injection lab note</strong><br>This search page is intentionally included in the VulnShop security training environment.</aside>
</div>
@endsection
