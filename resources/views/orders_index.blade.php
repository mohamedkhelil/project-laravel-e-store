@extends('app')

@section('title', 'My Orders - E-Store')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0">
        <i class="bi bi-bag"></i> My Orders
    </h1>
    <p class="text-secondary">Track and manage your orders</p>
</div>

@forelse($orders as $order)
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="row align-items-start">
                <div class="col-lg-4">
                    <h5 class="card-title mb-1">Order #{{ $order->order_number }}</h5>
                    <p class="card-text text-secondary small mb-0">
                        <i class="bi bi-calendar"></i> {{ $order->created_at->format('M d, Y H:i') }}
                    </p>
                </div>
                <div class="col-lg-4">
                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <p class="text-muted small mb-1">Items</p>
                            <p class="fw-bold">{{ $order->getItemCount() }}</p>
                        </div>
                        <div class="col-6">
                            <p class="text-muted small mb-1">Total</p>
                            <p class="fw-bold">${{ number_format($order->total_amount, 2) }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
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
                    <span class="badge bg-{{ $color }} mb-3">
                        <i class="bi bi-circle-fill"></i> {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3 pt-3 border-top">
                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary flex-grow-1">
                    <i class="bi bi-eye"></i> View Details
                </a>
                @if($order->status === 'pending')
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="flex-grow-1">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                                onclick="return confirm('Cancel this order?')">
                            <i class="bi bi-x-circle"></i> Cancel Order
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="card text-center py-5">
        <div class="card-body">
            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
            <h4 class="mt-4 mb-3">No Orders Yet</h4>
            <p class="text-secondary mb-4">You haven't placed any orders</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="bi bi-box"></i> Start Shopping
            </a>
        </div>
    </div>
@endforelse

<!-- Pagination -->
@if($orders->count() > 0)
    <div class="d-flex justify-content-center mt-5">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
