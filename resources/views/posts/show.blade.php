@extends('layouts.app')
@section('title', $post->title)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb" style="font-size: 14px;">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="/posts">Blog</a></li>
                    <li class="breadcrumb-item active">{{ $post->title }}</li>
                </ol>
            </nav>

            <article>
                <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 12px;">{{ $post->title }}</h1>
                <p class="text-muted mb-4">
                    By {{ $post->user->name ?? 'Unknown' }} • {{ $post->created_at?->format('F d, Y') ?? 'Recently' }}
                </p>
                <img class="post-hero-image" src="{{ asset('images/products/monitor.png') }}" alt="Minimal monitor displayed in a soft studio setting" loading="lazy">

                <div style="font-size: 16px; line-height: 1.8;">
                    {!! $post->body !!}
                </div>
            </article>

            <hr class="my-5">

            <!-- Comments Section - Stored XSS -->
            <h3 style="font-weight: 600;">Comments ({{ $post->comments->count() }})</h3>

            <!-- Add Comment Form -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <form method="POST" action="/posts/{{ $post->id }}/comment">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Leave a comment</label>
                            <textarea name="body" class="form-control" rows="3" style="border-radius: 8px;" placeholder="Write your comment..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-vs-primary">Post Comment</button>
                    </form>
                    <div class="lab-note mt-2">
                        <strong>Stored XSS lab note:</strong> This comment form is part of the security training exercise.
                    </div>
                </div>
            </div>

            <!-- Comments List -->
            @foreach($post->comments as $comment)
            <div class="d-flex gap-3 mb-4">
                <div class="profile-avatar comment-avatar">
                    {{ substr($comment->user->name ?? '?', 0, 1) }}
                </div>
                <div style="flex: 1;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <strong style="font-size: 14px;">{{ $comment->user->name ?? 'Anonymous' }}</strong>
                        <small class="text-muted">{{ $comment->created_at?->diffForHumans() ?? '' }}</small>
                    </div>
                    <!-- STORED XSS: Rendering raw HTML without escaping -->
                    <div style="font-size: 14px; color: #374151;">
                        {!! $comment->body !!}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
