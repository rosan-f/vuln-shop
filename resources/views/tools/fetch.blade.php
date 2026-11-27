@extends('layouts.app')
@section('title', 'Fetch URL')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 style="font-size: 28px; font-weight: 700;">🌐 Fetch URL</h1>
            <p class="text-muted mb-4">Fetch and display content from a URL</p>

            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <form method="POST" action="/tools/fetch">
                        <div class="input-group mb-3">
                            <input type="text" name="url" class="form-control" style="border-radius: 8px 0 0 8px; padding: 10px 14px;" placeholder="https://example.com" value="{{ $url ?? '' }}">
                            <button type="submit" class="btn btn-vs-primary" style="border-radius: 0 8px 8px 0;">Fetch</button>
                        </div>
                    </form>

                    @if(isset($error) && $error)
                    <div class="alert alert-danger" style="border-radius: 8px;">{{ $error }}</div>
                    @endif

                    @if(isset($content) && $content)
                    <h6 class="fw-bold mt-4">Response:</h6>
                    <pre style="max-height: 400px; overflow-y: auto;">{{ $content }}</pre>
                    @endif
                </div>
            </div>

            <div class="mt-3 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
                <strong>⚠️ SSRF:</strong> Try these URLs:
                <ul class="mb-0 mt-1">
                    <li><code>http://127.0.0.1:8000</code> — access the app itself</li>
                    <li><code>http://169.254.169.254/latest/meta-data/</code> — AWS metadata</li>
                    <li><code>file:///etc/passwd</code> — read local files</li>
                    <li><code>http://db:3306</code> — access internal services</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
