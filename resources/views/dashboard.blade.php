@extends('app')

@section('title', 'Dashboard - E-Store')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0">
        <i class="bi bi-speedometer2"></i> Buyer Dashboard
    </h1>
    <p class="text-secondary">Welcome back, <strong>{{ auth()->user()->name }}</strong>!</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-5">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-bag"></i> Total Orders</h6>
            <div class="stat-value text-primary">{{ $stats['total_orders'] }}</div>
            <small class="text-secondary">Since registration</small>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-cash-coin"></i> Total Spent</h6>
            <div class="stat-value text-success">${{ number_format($stats['total_spent'], 2) }}</div>
            <small class="text-secondary">All time purchases</small>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-heart"></i> Wishlist Items</h6>
            <div class="stat-value text-danger">{{ $stats['wishlist_count'] }}</div>
            <small class="text-secondary">Saved items</small>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-star"></i> Reviews</h6>
            <div class="stat-value text-warning">{{ $stats['review_count'] }}</div>
            <small class="text-secondary">Posted reviews</small>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header bg-light border-bottom">
        <h5 class="mb-0"><i class="bi bi-list-check"></i> Recent Orders</h5>
    </div>
    <div class="card-body">
        @if($stats['recent_orders']->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th><i class="bi bi-hash"></i> Order #</th>
                            <th><i class="bi bi-box"></i> Items</th>
                            <th><i class="bi bi-cash-coin"></i> Total</th>
                            <th><i class="bi bi-info-circle"></i> Status</th>
                            <th><i class="bi bi-calendar"></i> Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['recent_orders'] as $order)
                            <tr>
                                <td>
                                    <strong>#{{ $order->order_number }}</strong>
                                </td>
                                <td>{{ $order->items->count() }} item(s)</td>
                                <td><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'confirmed' => 'info',
                                            'shipped' => 'primary',
                                            'delivered' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                        $color = $statusColors[$order->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">
                                        <i class="bi bi-circle-fill"></i> {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td><small class="text-secondary">{{ $order->created_at->format('M d, Y') }}</small></td>
                                <td>
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3 text-center border-top pt-3">
                <a href="{{ route('orders.index') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-arrow-right"></i> View All Orders
                </a>
            </div>
        @else
            <div class="alert alert-info mb-0" role="alert">
                <i class="bi bi-info-circle"></i> No orders yet. 
                <a href="{{ route('products.index') }}" class="alert-link">Start shopping now!</a>
            </div>
        @endif
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mt-4">
    <div class="col-md-6">
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100 py-3">
            <i class="bi bi-box me-2"></i> Browse Products
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('wishlists.index') }}" class="btn btn-outline-danger w-100 py-3">
            <i class="bi bi-heart me-2"></i> View Wishlist
        </a>
    </div>
</div>
@endsection
