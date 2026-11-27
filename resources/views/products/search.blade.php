@extends('layouts.app')
@section('title', 'Search Results')

@section('content')
<div class="container py-5">
    <h1 style="font-size: 28px; font-weight: 700;">Search Results</h1>

    <form action="/search" method="GET" class="mb-4">
        <div class="input-group" style="max-width: 500px;">
            <input type="text" name="q" class="form-control" style="border-radius: 8px 0 0 8px; padding: 10px 14px;" value="{!! $q !!}" placeholder="Search products...">
            <button type="submit" class="btn btn-vs-primary" style="border-radius: 0 8px 8px 0;">Search</button>
        </div>
    </form>

    <p class="text-muted mb-4">
        Showing results for: <strong>{!! $q !!}</strong>
        — {{ count($products) }} product(s) found
    </p>

    @if(count($products) > 0)
        <div class="row g-4">
            @foreach($products as $i => $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <a href="/products/{{ $product->id }}">
                        <div class="product-img gradient-{{ ($product->id % 10) + 1 }}" style="height: 180px;">
                            <span style="font-size: 36px;">{{ ['🎧','🔌','⌨️','🖥️','💾','📷','🖱️','💻','💡','🔋'][($product->id - 1) % 10] }}</span>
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
    @else
        <div class="text-center py-5">
            <h4 class="text-muted">No products found</h4>
            <p>Try a different search term or <a href="/products">browse all products</a>.</p>
        </div>
    @endif

    <div class="mt-4 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
        <strong>⚠️ SQLi Vuln:</strong> Try: <code>' OR '1'='1</code> or <code>' UNION SELECT 1,2,3,4,5,6,7-- -</code>
    </div>
</div>
@endsection
