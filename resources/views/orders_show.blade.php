@extends('app')

@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="mb-4">
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Orders
    </a>
</div>

<!-- Order Header Stats -->
<div class="row g-3 mb-5">
    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-receipt"></i> Order Number</h6>
            <div class="stat-value text-primary">#{{ $order->order_number }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-info-circle"></i> Status</h6>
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
            <div>
                <span class="badge bg-{{ $color }} p-2">
                    <i class="bi bi-circle-fill"></i> {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-calendar"></i> Order Date</h6>
            <div class="stat-value" style="font-size: 1.3rem;">{{ $order->created_at->format('M d, Y') }}</div>
            <small class="text-secondary">{{ $order->created_at->format('H:i') }}</small>
        </div>
    </div>
</div>

<!-- Order Items Table -->
<div class="card mb-4">
    <div class="card-header bg-light border-bottom">
        <h5 class="mb-0"><i class="bi bi-box-seam"></i> Order Items</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th><i class="bi bi-box"></i> Product</th>
                    <th class="text-center"><i class="bi bi-stack"></i> Qty</th>
                    <th class="text-end"><i class="bi bi-cash-coin"></i> Unit Price</th>
                    <th class="text-end"><i class="bi bi-calculator"></i> Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">${{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-end fw-bold">${{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Order Summary and Shipping -->
<div class="row g-4">
    <!-- Order Summary -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0"><i class="bi bi-receipt"></i> Order Summary</h5>
            </div>
            <div class="card-body">
                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong>${{ number_format($order->subtotal, 2) }}</strong>
                    </div>
                    
                    @if($order->discount_amount > 0)
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="bi bi-ticket text-success"></i> Discount ({{ $order->discount_percentage }}%):</span>
                        <strong class="text-success">-${{ number_format($order->discount_amount, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small text-secondary">
                        <span>Coupon Code:</span>
                        <span class="badge bg-success">{{ $order->coupon_code }}</span>
                    </div>
                    @endif
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <strong>${{ number_format($order->shipping_cost, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Tax:</span>
                        <strong>${{ number_format($order->tax_amount, 2) }}</strong>
                    </div>
                </div>
                <div class="d-flex justify-content-between" style="font-size: 1.2rem;">
                    <strong>Total:</strong>
                    <strong class="text-primary">${{ number_format($order->total_amount, 2) }}</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Shipping Address -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Shipping Address</h5>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $order->shipping_address }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Order -->
@if($order->status === 'pending')
    <div class="mt-4">
        <form method="POST" action="{{ route('orders.cancel', $order) }}" 
              onsubmit="return confirm('Are you sure you want to cancel this order?');">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-x-circle"></i> Cancel Order
            </button>
        </form>
    </div>
@endif
@endsection
