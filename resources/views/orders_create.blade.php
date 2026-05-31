@extends('app')

@section('title', 'Create Order')

@section('content')
<!-- Page Header -->
<div class="mb-5">
    <div class="d-flex align-items-center gap-3 mb-3">
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
    <h1 class="display-5 fw-bold mb-2">
        <i class="bi bi-cart-check"></i> Create Order
    </h1>
    <p class="text-secondary">Select products and enter delivery details to place your order</p>
</div>

<div class="row g-4">
    <!-- Order Items Form -->
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-box-seam"></i> Select Products
                </h5>
                
                <form id="orderForm" method="POST" action="{{ route('orders.store') }}">
                    @csrf
                    
                    <!-- Items Container -->
                    <div id="items-container" class="mb-4">
                        <div class="item-row row g-3 align-items-end mb-4">
                            <div class="col-md-7">
                                <label class="form-label fw-semibold">Product</label>
                                <select name="items[0][product_id]" class="form-select form-select-lg" required>
                                    <option value="">-- Select a Product --</option>
                                    @foreach($availableProducts as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                                            {{ $product->name }} - ${{ number_format($product->price, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Quantity</label>
                                <input type="number" name="items[0][quantity]" placeholder="Qty" min="1" value="1" class="form-control form-control-lg quantity-input" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" onclick="removeItem(this)" class="btn btn-outline-danger w-100 btn-lg" style="visibility: hidden;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Add More Products Button -->
                    <div class="mb-4">
                        <button type="button" onclick="addItemRow()" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-plus-circle"></i> Add Another Product
                        </button>
                    </div>

                    <!-- Shipping Address Section -->
                    <div class="border-top pt-4 mt-5 mb-5">
                        <h5 class="mb-3">
                            <i class="bi bi-geo-alt"></i> Shipping Address
                        </h5>
                        <div class="mb-3">
                            <textarea name="shipping_address" rows="5" required class="form-control form-control-lg" 
                                      placeholder="Enter your complete shipping address (Street, City, State, ZIP Code, Country)..."></textarea>
                            @error('shipping_address')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Special Instructions Section -->
                    <div class="border-top pt-4">
                        <h5 class="mb-3">
                            <i class="bi bi-chat-left-text"></i> Special Instructions
                        </h5>
                        <div class="mb-3">
                            <textarea name="notes" rows="3" class="form-control form-control-lg" 
                                      placeholder="Add any special requests or delivery instructions (optional)..."></textarea>
                            @error('notes')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Order Summary Sidebar -->
    <div class="col-lg-4">
        <div class="card shadow-sm position-sticky" style="top: 20px;">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-receipt"></i> Order Summary
                </h5>
                
                <!-- Items Summary -->
                <div class="mb-4">
                    <h6 class="fw-semibold text-secondary mb-3">Items:</h6>
                    <div id="items-summary" class="list-group list-group-flush">
                        <!-- Items will be populated here -->
                    </div>
                </div>

                <!-- Price Breakdown -->
                <div class="border-top pt-3 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Subtotal:</span>
                        <span id="subtotal" class="fw-semibold">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3" id="discount-row" style="display:none;">
                        <span class="text-secondary">Discount (<span id="discount-percentage">0</span>%):</span>
                        <span id="discount-amount" class="fw-semibold text-danger">-$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" id="coupon-code-row" style="display:none;">
                        <small class="text-muted">Coupon: <span id="coupon-code-display" class="fw-bold"></span></small>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Tax (10%):</span>
                        <span id="tax" class="fw-semibold">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Shipping:</span>
                        <span id="shipping" class="fw-semibold">$10.00</span>
                    </div>
                </div>

                <!-- Total -->
                <div class="border-top border-bottom py-3 mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 mb-0">Total:</span>
                        <span id="total" class="h4 mb-0" style="color: var(--primary-color); font-weight: 700;">$10.00</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    <button type="button" onclick="submitOrder()" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-circle"></i> Place Order
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-arrow-left"></i> Continue Shopping
                    </a>
                </div>

                <!-- Info Alert -->
                <div class="alert alert-info mt-4 mb-0">
                    <small>
                        <i class="bi bi-info-circle"></i>
                        <strong>Free shipping</strong> on orders over $50. Standard delivery 3-5 business days.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let itemCount = 1;
    const products = {!! json_encode($availableProducts->toArray()) !!};
    const initialCartItems = {!! json_encode($cartItems ?? []) !!};
    const initialCoupon = {!! json_encode($appliedCoupon ?? null) !!};

    function renderRow(index, productId = '', quantity = 1) {
        const productOptions = products.map(p => `
            <option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}" ${p.id == productId ? 'selected' : ''}>
                ${p.name} - $${Number(p.price).toFixed(2)}
            </option>`).join('');

        return `
            <div class="item-row row g-3 align-items-end mb-4">
                <div class="col-md-7">
                    <label class="form-label fw-semibold">Product</label>
                    <select name="items[${index}][product_id]" class="form-select form-select-lg product-select" required>
                        <option value="">-- Select a Product --</option>
                        ${productOptions}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Quantity</label>
                    <input type="number" name="items[${index}][quantity]" placeholder="Qty" min="1" value="${quantity}" class="form-control form-control-lg quantity-input" required>
                </div>
                <div class="col-md-2">
                    <button type="button" onclick="removeItem(this)" class="btn btn-outline-danger w-100 btn-lg">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
    }

    function addItemRow() {
        const container = document.getElementById('items-container');
        const newIndex = itemCount;
        container.insertAdjacentHTML('beforeend', renderRow(newIndex));
        itemCount++;

        // Attach event listeners to new elements
        container.querySelectorAll('.product-select, .quantity-input').forEach(el => {
            el.addEventListener('change', calculateTotal);
            el.addEventListener('input', calculateTotal);
        });
    }

    function removeItem(btn) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            btn.closest('.item-row').remove();
            calculateTotal();
        } else {
            alert('You must select at least one product');
        }
    }

    function calculateTotal() {
        let subtotal = 0;
        const items = document.querySelectorAll('.item-row');
        const itemsSummary = [];
        
        items.forEach(row => {
            const select = row.querySelector('select');
            const qty = row.querySelector('input[type="number"]');
            
            if (select && select.value && qty && qty.value) {
                const option = select.querySelector(`option[value="${select.value}"]`);
                const price = parseFloat(option.dataset.price) || 0;
                const quantity = parseInt(qty.value) || 0;
                const itemTotal = price * quantity;
                
                subtotal += itemTotal;
                itemsSummary.push({
                    name: option.text.split(' - ')[0],
                    quantity: quantity,
                    price: price,
                    total: itemTotal
                });
            }
        });

        // Update items summary
        const summaryDiv = document.getElementById('items-summary');
        summaryDiv.innerHTML = '';
        itemsSummary.forEach(item => {
            const html = `
                <div class="list-group-item px-0 py-2 border-0">
                    <div class="d-flex justify-content-between small">
                        <span>${item.quantity}x ${item.name}</span>
                        <span class="fw-semibold">$${item.total.toFixed(2)}</span>
                    </div>
                </div>
            `;
            summaryDiv.insertAdjacentHTML('beforeend', html);
        });

        // Apply coupon discount if available
        let discountAmount = 0;
        let discountPercentage = 0;
        let couponCode = null;
        
        if (initialCoupon && initialCoupon.discount) {
            discountPercentage = initialCoupon.discount;
            couponCode = initialCoupon.code;
            discountAmount = (subtotal * discountPercentage) / 100;
        }

        // Apply discount to subtotal before calculating tax and shipping
        const subtotalAfterDiscount = subtotal - discountAmount;
        const tax = subtotalAfterDiscount * 0.10;
        const shipping = subtotalAfterDiscount >= 50 ? 0 : 10;
        const total = subtotalAfterDiscount + tax + shipping;

        document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
        
        // Show/hide discount row
        const discountRow = document.getElementById('discount-row');
        const couponCodeRow = document.getElementById('coupon-code-row');
        if (discountPercentage > 0) {
            discountRow.style.display = 'flex';
            couponCodeRow.style.display = 'block';
            document.getElementById('discount-percentage').textContent = discountPercentage;
            document.getElementById('discount-amount').textContent = '-$' + discountAmount.toFixed(2);
            document.getElementById('coupon-code-display').textContent = couponCode || '';
        } else {
            discountRow.style.display = 'none';
            couponCodeRow.style.display = 'none';
        }
        
        document.getElementById('tax').textContent = '$' + tax.toFixed(2);
        document.getElementById('shipping').textContent = shipping === 0 ? 'FREE' : '$' + shipping.toFixed(2);
        document.getElementById('total').textContent = '$' + total.toFixed(2);
    }

    function submitOrder() {
        const items = document.querySelectorAll('.item-row');
        let hasValidItems = false;

        items.forEach(row => {
            const select = row.querySelector('select');
            const qty = row.querySelector('input[type="number"]');
            if (select && select.value && qty && qty.value) {
                hasValidItems = true;
            }
        });

        if (!hasValidItems) {
            alert('Please select at least one product');
            return;
        }

        const address = document.querySelector('textarea[name="shipping_address"]').value.trim();
        if (!address) {
            alert('Please enter a shipping address');
            return;
        }

        document.getElementById('orderForm').submit();
    }

    // Initialize from session cart items if available
    const container = document.getElementById('items-container');
    if (initialCartItems && initialCartItems.length > 0) {
        container.innerHTML = '';
        itemCount = 0;
        initialCartItems.forEach((it, i) => {
            const qty = it.quantity || 1;
            const pid = it.product_id || (it.product && it.product.id) || '';
            container.insertAdjacentHTML('beforeend', renderRow(i, pid, qty));
            itemCount++;
        });
    }

    // Attach listeners and calculate totals
    container.querySelectorAll('.product-select, .quantity-input').forEach(el => {
        el.addEventListener('change', calculateTotal);
        el.addEventListener('input', calculateTotal);
    });

    // Calculate on page load
    calculateTotal();
</script>
@endsection
