@extends('layouts.app')
@section('title', 'VulnShop Journal')

@section('content')
<div class="container content-shell">
    <header class="page-intro">
        <div class="section-label">THE VULNSHOP JOURNAL</div>
        <h1>Notes for better everyday living.</h1>
        <p>Product ideas, thoughtful picks, and stories from our workspace.</p>
    </header>
    <div class="row g-3">
        @foreach($posts as $post)
            <div class="col-md-6 col-lg-4">
                <article class="post-card">
                    <div class="section-label">EDITOR'S NOTES</div>
                    <div class="post-meta">{{ $post->user->name ?? 'VulnShop' }} · {{ $post->created_at?->format('M d, Y') ?? 'Just now' }}</div>
                    <h2>{{ $post->title }}</h2>
                    <p class="text-secondary">{{ Str::limit(strip_tags($post->body), 150) }}</p>
                    <a class="section-more" href="/posts/{{ $post->id }}">Read more</a>
                </article>
            </div>
        @endforeach
    </div>
</div>
@endsection
