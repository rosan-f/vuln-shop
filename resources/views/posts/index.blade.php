@extends('layouts.app')
@section('title', 'Blog')

@section('content')
<div class="container py-5">
    <h1 style="font-size: 32px; font-weight: 700;">Blog</h1>
    <p class="text-muted mb-4">Stories, tips, and updates from VulnShop</p>

    <div class="row g-4">
        @foreach($posts as $post)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                <div class="gradient-{{ ($loop->index % 5) + 1 }}" style="height: 180px;"></div>
                <div class="card-body p-4">
                    <small class="text-muted">{{ $post->user->name ?? 'Unknown' }} • {{ $post->created_at?->format('M d, Y') ?? 'Recently' }}</small>
                    <h4 class="mt-2 mb-2" style="font-weight: 600;">{{ $post->title }}</h4>
                    <p class="text-muted" style="font-size: 14px;">{{ Str::limit(strip_tags($post->body), 120) }}</p>
                    <a href="/posts/{{ $post->id }}" class="text-accent" style="font-size: 14px; font-weight: 500;">Read more →</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
