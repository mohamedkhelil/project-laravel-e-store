@extends('app')

@section('title', 'Shopping Cart - E-Store')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0">
        <i class="bi bi-cart"></i> Shopping Cart
    </h1>
</div>

@if($cartItems->count() > 0)
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">Cart Items (<span id="item-count">{{ $cartItems->count() }}</span>)</h5>
                </div>
                <div class="card-body p-0">
                    @foreach($cartItems as $item)
                        <div class="d-flex gap-4 p-4 border-bottom align-items-center">
                            <div class="bg-light flex-shrink-0 d-flex align-items-center justify-content-center rounded" style="width: 100px; height: 100px;">
                                <i class="bi bi-box" style="font-size: 2rem; color: #ccc;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2">{{ $item->product->name }}</h5>
                                <p class="text-secondary mb-1 small">SKU: #{{ $item->product->id }}</p>
                                <p class="text-primary fw-bold" style="font-size: 1.2rem;">
                                    ${{ number_format($item->product->price, 2) }}
                                </p>
                            </div>
                            <div class="text-end">
                                <div class="input-group input-group-sm mb-2" style="max-width: 120px;">
                                    <button class="btn btn-outline-secondary" type="button" 
                                            onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="text" class="form-control text-center" value="{{ $item->quantity }}" disabled>
                                    <button class="btn btn-outline-secondary" type="button"
                                            onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <p class="fw-bold mb-2" style="font-size: 1.1rem;">
                                    ${{ number_format($item->subtotal, 2) }}
                                </p>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        onclick="removeFromCart({{ $item->id }})">
                                    <i class="bi bi-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-3">
                <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Clear entire cart?')">
                        <i class="bi bi-trash"></i> Clear Cart
                    </button>
                </form>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary ms-2">
                    <i class="bi bi-arrow-left"></i> Continue Shopping
                </a>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 100px;">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="cart-subtotal">${{ number_format($total, 2) }}</span>
                        </div>
                        
                        <div id="discount-section" class="d-none">
                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="bi bi-ticket text-success"></i> Discount (<span id="discount-percent">0</span>%):</span>
                                <strong class="text-success">-$<span id="discount-amount">0.00</span></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small text-secondary">
                                <span>Coupon:</span>
                                <span class="badge bg-success" id="coupon-badge"></span>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span class="text-success" id="shipping-cost">Free</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Tax (10%):</span>
                            <span id="cart-tax">${{ number_format($total * 0.1, 2) }}</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-4" style="font-size: 1.2rem;">
                        <strong>Total:</strong>
                        <strong class="text-primary" id="cart-total">${{ number_format($total * 1.1, 2) }}</strong>
                    </div>

                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mb-2">
                            <i class="bi bi-lock"></i> Proceed to Checkout
                        </button>
                    </form>

                    <button type="button" class="btn btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#applyCoupon">
                        <i class="bi bi-ticket"></i> Apply Coupon
                    </button>
                </div>
            </div>

            <!-- Order Info -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="bi bi-shield-check"></i> Why choose us?
                    </h6>
                    <ul class="list-unstyled small mb-0">
                        <li><i class="bi bi-check text-success"></i> Fast & free shipping</li>
                        <li><i class="bi bi-check text-success"></i> Secure checkout</li>
                        <li><i class="bi bi-check text-success"></i> 30-day returns</li>
                        <li><i class="bi bi-check text-success"></i> 24/7 support</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Apply Coupon Modal -->
    <div class="modal fade" id="applyCoupon" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-ticket"></i> Apply Coupon Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="couponForm">
                        <div class="mb-3">
                            <label class="form-label">Coupon Code</label>
                            <input type="text" class="form-control" id="couponCode" placeholder="Enter coupon code" required>
                            <small class="text-secondary d-block mt-2">
                                <i class="bi bi-info-circle"></i> Try: SAVE10, SAVE20, WELCOME
                            </small>
                        </div>
                    </form>
                    <div id="couponMessage"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="applyCoupon()">
                        <i class="bi bi-check"></i> Apply Coupon
                    </button>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="card text-center py-5">
        <div class="card-body">
            <i class="bi bi-cart-x" style="font-size: 3rem; color: #ccc;"></i>
            <h4 class="mt-4 mb-3">Your Cart is Empty</h4>
            <p class="text-secondary mb-4">Add some items to get started!</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-box"></i> Start Shopping
            </a>
        </div>
    </div>
@endif

<script>
async function applyCoupon() {
    const code = document.getElementById('couponCode').value.trim();
    const messageDiv = document.getElementById('couponMessage');
    
    if (!code) {
        messageDiv.innerHTML = '<div class="alert alert-warning">Please enter a coupon code</div>';
        return;
    }

    try {
        const response = await fetch('/api/coupon/apply', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ code: code })
        });

        const data = await response.json();
        
        if (data.success) {
            messageDiv.innerHTML = `<div class="alert alert-success"><i class="bi bi-check-circle"></i> ${data.message}</div>`;
            
            // Update cart display with discount
            updateCartDisplay(data.discount, data.code);
            
            setTimeout(() => {
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('applyCoupon'));
                modal.hide();
                document.getElementById('couponCode').value = '';
                messageDiv.innerHTML = '';
            }, 1500);
        } else {
            messageDiv.innerHTML = `<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> ${data.message || 'Invalid coupon code'}</div>`;
        }
    } catch (error) {
        console.error('Error:', error);
        messageDiv.innerHTML = '<div class="alert alert-danger">Error applying coupon. Please try again.</div>';
    }
}

function updateCartDisplay(discountPercent, couponCode) {
    const subtotal = parseFloat(document.getElementById('cart-subtotal').textContent.replace('$', ''));
    const discountAmount = (subtotal * discountPercent) / 100;
    const subtotalAfterDiscount = subtotal - discountAmount;
    const tax = subtotalAfterDiscount * 0.10;
    const shipping = subtotalAfterDiscount >= 50 ? 0 : 10;
    const total = subtotalAfterDiscount + tax + shipping;
    
    // Show discount section
    document.getElementById('discount-section').classList.remove('d-none');
    document.getElementById('discount-percent').textContent = discountPercent;
    document.getElementById('discount-amount').textContent = discountAmount.toFixed(2);
    document.getElementById('coupon-badge').textContent = couponCode;
    
    // Update totals
    document.getElementById('shipping-cost').textContent = shipping > 0 ? '$' + shipping.toFixed(2) : 'Free';
    document.getElementById('cart-tax').textContent = '$' + tax.toFixed(2);
    document.getElementById('cart-total').textContent = '$' + total.toFixed(2);
}

function showToast(title, message, type = 'success') {
    const toastHtml = `
        <div class="toast align-items-center text-white bg-${type}" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    const toastContainer = document.createElement('div');
    toastContainer.className = 'position-fixed bottom-0 end-0 p-3';
    toastContainer.style.zIndex = '1100';
    toastContainer.innerHTML = toastHtml;
    document.body.appendChild(toastContainer);
    
    const toast = new bootstrap.Toast(toastContainer.querySelector('.toast'));
    toast.show();
}
async function updateQuantity(cartId, newQuantity) {
    if (newQuantity <= 0) {
        removeFromCart(cartId);
        return;
    }

    try {
        const response = await fetch(`/cart/${cartId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ quantity: newQuantity })
        });

        if (response.ok) {
            location.reload();
        } else {
            showToast('Error', 'Error updating cart', 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error', 'Failed to update cart', 'danger');
    }
}

async function removeFromCart(cartId) {
    if (!confirm('Remove this item from cart?')) return;

    try {
        const response = await fetch(`/cart/${cartId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        });

        if (response.ok) {
            location.reload();
        } else {
            showToast('Error', 'Error removing item', 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error', 'Failed to remove item', 'danger');
    }
}
</script>
@endsection
