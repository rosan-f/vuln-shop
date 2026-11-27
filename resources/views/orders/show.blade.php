@extends('layouts.app')
@section('title', 'Order #' . $order->id)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb" style="font-size: 14px;">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active">Order #{{ $order->id }}</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 style="font-weight: 700;">Order #{{ $order->id }}</h2>
                        <span class="badge {{ $order->status == 'completed' ? 'bg-success' : ($order->status == 'shipped' ? 'bg-info' : 'bg-warning') }}" style="font-size: 14px; padding: 8px 16px;">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6 class="text-muted" style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Customer</h6>
                            <p class="fw-medium">{{ $order->user->name ?? 'N/A' }}</p>
                            <p class="text-muted" style="font-size: 14px;">{{ $order->user->email ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted" style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Order Date</h6>
                            <p>{{ $order->created_at?->format('F d, Y H:i') ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h5 class="mb-1">{{ $order->product->name ?? 'Unknown Product' }}</h5>
                            <span class="text-muted" style="font-size: 14px;">Quantity: {{ $order->qty }}</span>
                        </div>
                        <div style="font-size: 20px; font-weight: 700;">
                            ${{ number_format($order->total, 2) }}
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between pt-2">
                        <strong>Total</strong>
                        <strong style="font-size: 20px; color: var(--vs-accent);">${{ number_format($order->total, 2) }}</strong>
                    </div>
                </div>
            </div>

            <div class="mt-3 p-3" style="background: #fef2f2; border-radius: 8px; font-size: 13px;">
                <strong>⚠️ IDOR:</strong> Change the order ID in the URL to view other users' orders: <code>/orders/1</code>, <code>/orders/2</code>, etc.
            </div>
        </div>
    </div>
</div>
@endsection
