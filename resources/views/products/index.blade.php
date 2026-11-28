@extends('layouts.app')
@section('title', 'All Products')

@section('content')
<div class="container">
    <header class="page-intro">
        <div class="section-label">THE VULNSHOP COLLECTION</div>
        <h1>All products</h1>
        <p>Considered essentials for your workspace and everyday routine.</p>
    </header>
    <div class="catalog-layout">
        <aside>
            <div class="section-label mb-3">CATEGORIES</div>
            <nav class="filter-list">
                <a class="{{ !$category ? 'active' : '' }}" href="/products">All products</a>
                @foreach($categories as $item)
                    <a class="{{ $category === $item ? 'active' : '' }}" href="/products?category={{ urlencode($item) }}">{{ $item }}</a>
                @endforeach
            </nav>
        </aside>
        <section>
            <div class="catalog-toolbar">
                <span>{{ $products->count() }} products</span>
                <form method="GET" action="/products">
                    @if($category)<input type="hidden" name="category" value="{{ $category }}">@endif
                    <select name="sort" aria-label="Sort products" onchange="this.form.submit()">
                        <option value="featured" {{ $sort === 'featured' ? 'selected' : '' }}>Featured</option>
                        <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: low to high</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: high to low</option>
                        <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>Name: A–Z</option>
                    </select>
                </form>
            </div>
            <div class="product-grid">
                @forelse($products as $product)
                    <article class="product-card">
                        <a href="/products/{{ $product->id }}" class="product-img" aria-label="View {{ $product->name }}"><img src="{{ asset($product->image) }}" alt="{{ $product->name }}" loading="lazy"></a>
                        <div class="card-body">
                            <div class="product-category">{{ $product->category }}</div>
                            <a href="/products/{{ $product->id }}" class="product-name">{{ $product->name }}</a>
                            <div class="product-price">${{ number_format($product->price, 2) }}</div>
                        </div>
                    </article>
                @empty
                    <p>There are no products in this category yet.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
