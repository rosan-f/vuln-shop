@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 style="font-size: 28px; font-weight: 700;">Admin Dashboard</h1>
            <p class="text-muted mb-0">Manage your store</p>
        </div>
        <span class="badge bg-danger" style="font-size: 13px; padding: 8px 16px;">⚠️ No Auth Required</span>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="text-muted" style="font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Users</div>
                    <div style="font-size: 32px; font-weight: 700;">{{ $stats['users'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="text-muted" style="font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Products</div>
                    <div style="font-size: 32px; font-weight: 700;">{{ $stats['products'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="text-muted" style="font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Orders</div>
                    <div style="font-size: 32px; font-weight: 700;">{{ $stats['orders'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="text-muted" style="font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Revenue</div>
                    <div style="font-size: 32px; font-weight: 700;">${{ number_format($stats['revenue'], 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <a href="/admin/users" class="card border-0 shadow-sm text-decoration-none" style="border-radius: 12px;">
                <div class="card-body p-4 text-center">
                    <div style="font-size: 36px;">👥</div>
                    <h5 class="mt-2 fw-bold">Manage Users</h5>
                    <p class="text-muted mb-0" style="font-size: 14px;">View all users and passwords</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="/debug" class="card border-0 shadow-sm text-decoration-none" style="border-radius: 12px;">
                <div class="card-body p-4 text-center">
                    <div style="font-size: 36px;">🔧</div>
                    <h5 class="mt-2 fw-bold">Debug Info</h5>
                    <p class="text-muted mb-0" style="font-size: 14px;">View .env and configuration</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="/logs" class="card border-0 shadow-sm text-decoration-none" style="border-radius: 12px;">
                <div class="card-body p-4 text-center">
                    <div style="font-size: 36px;">📋</div>
                    <h5 class="mt-2 fw-bold">View Logs</h5>
                    <p class="text-muted mb-0" style="font-size: 14px;">Application log files</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Orders -->
    <h3 class="fw-bold mb-3">Recent Orders</h3>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                    <td>{{ $order->product->name ?? 'N/A' }}</td>
                    <td>{{ $order->qty }}</td>
                    <td>${{ number_format($order->total, 2) }}</td>
                    <td>
                        <span class="badge {{ $order->status == 'completed' ? 'bg-success' : ($order->status == 'shipped' ? 'bg-info' : 'bg-warning') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
