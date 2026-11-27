@extends('layouts.app')
@section('title', 'Greet')

@section('content')
<div class="container py-5 text-center">
    <h1 style="font-size: 48px; font-weight: 700;">
        Hello, {!! $name !!}! 👋
    </h1>
    <p class="text-muted mt-3">Welcome to VulnShop</p>

    <div class="mt-4 p-3 mx-auto" style="background: #fef2f2; border-radius: 8px; font-size: 13px; max-width: 500px;">
        <strong>⚠️ Reflected XSS:</strong> The name parameter is rendered without escaping.<br>
        Try: <code>/greet?name=&lt;script&gt;alert(1)&lt;/script&gt;</code>
    </div>
</div>
@endsection
