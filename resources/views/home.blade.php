@extends('layouts.app')
@section('title', 'Everyday pieces, made to last')

@section('content')
<section class="hero">
    <div class="container">
        <h1>Everyday pieces, made to <span class="text-accent">last.</span></h1>
        <p>Thoughtfully chosen technology for work, home, and everything in between.</p>
        <div class="hero-actions">
            <a href="/products" class="btn-vs-primary">Shop all products</a>
            <a href="/posts" class="hero-link">Read the journal</a>
        </div>
    </div>
</section>

<section class="container section-block">
    <div class="section-head">
        <div><div class="section-label">THE LIFESTYLE EDIT</div><h2 class="section-title">Pieces we keep reaching for</h2></div>
        <a class="section-more" href="/products">View all</a>
    </div>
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
</section>

<section class="container story-band">
    <div class="story-panel">
        <div class="story-copy">
            <div class="section-label">MADE TO BE USED</div>
            <h2>Less, but better.</h2>
            <p>Thoughtful essentials for your everyday setup, selected for comfort, function, and lasting design.</p>
            <a href="/products" class="btn-vs-primary mt-2">Explore the collection</a>
        </div>
        <div class="story-image"><img src="{{ asset('images/products/monitor.png') }}" alt="Minimal monitor displayed in a soft studio setting" loading="lazy"></div>
    </div>
</section>

<section class="container section-block">
    <div class="section-head">
        <div><div class="section-label">FROM THE JOURNAL</div><h2 class="section-title">Notes from our desk</h2></div>
        <a class="section-more" href="/posts">Read all stories</a>
    </div>
    <div class="row g-3">
        @foreach($posts as $post)
            <div class="col-md-4">
                <article class="post-card">
                    <div class="section-label">THE LATEST</div>
                    <div class="post-meta">{{ $post->user->name ?? 'VulnShop' }} · {{ $post->created_at?->diffForHumans() ?? 'Just now' }}</div>
                    <h2>{{ $post->title }}</h2>
                    <a class="section-more" href="/posts/{{ $post->id }}">Read more</a>
                </article>
            </div>
        @endforeach
    </div>
</section>
@endsection
