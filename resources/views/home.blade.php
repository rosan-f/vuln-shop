@extends('layouts.app')
@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section style="background: linear-gradient(135deg, #fdf2f8 0%, #faf5ff 50%, #f0fdf4 100%); padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 style="font-size: 52px; font-weight: 700; line-height: 1.1; margin-bottom: 20px;">
                    Everyday pieces, made to <span class="text-accent">last</span>
                </h1>
                <p style="font-size: 18px; color: var(--vs-muted); margin-bottom: 32px;">
                    Quality tech products, chosen well. Built to perform, priced to delight.
                </p>
                <div class="d-flex gap-3">
                    <a href="/products" class="btn btn-vs-primary">Shop All Products</a>
                    <a href="/posts" class="btn btn-vs-outline">Read the Blog</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; height: 320px; display: flex; align-items: center; justify-content: center;">
                    <span style="font-size: 80px;">🛍️</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="section-label">THE LIFESTYLE EDIT</div>
            <h2 class="section-title mb-0">Pieces we are wearing on repeat</h2>
        </div>
        <a href="/products" style="font-size: 14px; color: var(--vs-muted);">View all →</a>
    </div>
    <div class="row g-4">
        @foreach($products as $i => $product)
        <div class="col-6 col-md-4 col-lg-2">
            <div class="product-card">
                <a href="/products/{{ $product->id }}">
                    <div class="product-img gradient-{{ ($i % 10) + 1 }}" style="height: 180px; border-radius: 12px;">
                        <span style="font-size: 36px;">{{ ['🎧','🔌','⌨️','🖥️','💾','📷','🖱️','💻','💡','🔋'][$i % 10] }}</span>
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
</section>

<!-- Categories Section -->
<section style="background: var(--vs-bg-soft); padding: 60px 0;">
    <div class="container">
        <div class="section-label">SHOP BY CATEGORY</div>
        <h2 class="section-title">Edits picked for how they are actually used</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); border-radius: 16px; padding: 40px; height: 240px;">
                    <span class="section-label">ELECTRONICS</span>
                    <h3 style="font-size: 22px; font-weight: 600; margin-top: 12px;">Less, but better</h3>
                    <p style="font-size: 14px; color: var(--vs-muted);">Premium electronics, carefully selected for quality and performance.</p>
                    <a href="/products" class="btn btn-vs-primary btn-sm mt-2">Shop Electronics</a>
                </div>
            </div>
            <div class="col-md-4">
                <div style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); border-radius: 16px; padding: 40px; height: 240px;">
                    <span class="section-label">ACCESSORIES</span>
                    <h3 style="font-size: 22px; font-weight: 600; margin-top: 12px;">Complete your setup</h3>
                    <p style="font-size: 14px; color: var(--vs-muted);">Essential accessories that complement your tech lifestyle.</p>
                    <a href="/products" class="btn btn-vs-primary btn-sm mt-2">Shop Accessories</a>
                </div>
            </div>
            <div class="col-md-4">
                <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-radius: 16px; padding: 40px; height: 240px;">
                    <span class="section-label">HOME & OFFICE</span>
                    <h3 style="font-size: 22px; font-weight: 600; margin-top: 12px;">Work smarter</h3>
                    <p style="font-size: 14px; color: var(--vs-muted);">Smart solutions for your home office and desk setup.</p>
                    <a href="/products" class="btn btn-vs-primary btn-sm mt-2">Shop Home</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Posts -->
<section class="container py-5">
    <div class="section-label">FROM THE BLOG</div>
    <h2 class="section-title">Latest stories</h2>
    <div class="row g-4">
        @foreach($posts as $post)
        <div class="col-md-4">
            <div class="card border-0" style="border-radius: 12px;">
                <div class="gradient-{{ ($loop->index % 5) + 1 }}" style="height: 160px; border-radius: 12px 12px 0 0;"></div>
                <div class="card-body">
                    <small class="text-muted">{{ $post->user->name ?? 'Unknown' }} • {{ $post->created_at?->diffForHumans() ?? 'recently' }}</small>
                    <h5 class="mt-2 mb-2" style="font-weight: 600;">{{ $post->title }}</h5>
                    <a href="/posts/{{ $post->id }}" style="font-size: 14px;">Read more →</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endsection
