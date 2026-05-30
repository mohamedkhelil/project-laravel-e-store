@extends('app')

@section('title', $product->name)

@section('content')
<!-- Product Header -->
<div class="row g-5 mb-5">
    <!-- Product Image -->
    <div class="col-lg-5">
        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center overflow-hidden" style="height: 500px; background-color: #f8f9fa;">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="img-fluid"
                     style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <div class="text-center">
                    <i class="bi bi-image" style="font-size: 4rem; color: #ccc;"></i>
                    <p class="text-secondary mt-3">No Image Available</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Product Details -->
    <div class="col-lg-7">
        <h1 class="page-title mb-2">{{ $product->name }}</h1>
        <p class="text-secondary mb-4">
            <i class="bi bi-tag"></i> Category: 
            <a href="#" class="text-decoration-none">{{ $product->category->name }}</a>
        </p>
        
        <p class="mb-4" style="font-size: 2.5rem; color: var(--primary-color); font-weight: 700;">
            ${{ number_format($product->price, 2) }}
        </p>

        <!-- Stock Status -->
        <div class="mb-4">
            @if($product->stock > 0)
                <span class="badge bg-success p-2">
                    <i class="bi bi-check-circle"></i> In Stock ({{ $product->stock }} available)
                </span>
            @else
                <span class="badge bg-danger p-2">
                    <i class="bi bi-exclamation-circle"></i> Out of Stock
                </span>
            @endif
        </div>

        <!-- Description -->
        <p class="text-secondary mb-5" style="line-height: 1.8;">{{ $product->description }}</p>

        <!-- Action Buttons -->
        <div class="d-flex gap-3 mb-5">
            @auth
                <button type="button" onclick="addToCart({{ $product->id }})" class="btn btn-primary btn-lg flex-grow-1">
                    <i class="bi bi-cart-plus"></i> Add to Cart
                </button>
                <button type="button" onclick="toggleWishlist({{ $product->id }}, this)" class="btn btn-outline-danger btn-lg">
                    <i class="bi bi-heart"></i>
                </button>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Login to Shop
                </a>
            @endauth
        </div>

        <!-- Product Stats -->
        <div class="row text-center border-top pt-4">
            <div class="col-6">
                <p class="text-secondary mb-1 small"><i class="bi bi-eye"></i> Views</p>
                <p class="fw-bold">{{ $product->views }}</p>
            </div>
            <div class="col-6">
                <p class="text-secondary mb-1 small"><i class="bi bi-cart-check"></i> Sold</p>
                <p class="fw-bold">{{ $product->sales }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
    <div class="mt-5 border-top pt-5">
        <h2 class="page-title mb-4">
            <i class="bi bi-link-45deg"></i> Related Products
        </h2>
        <div class="row g-4">
            @foreach($relatedProducts as $related)
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        <div class="bg-light d-flex align-items-center justify-content-center overflow-hidden" style="height: 150px; background-color: #f8f9fa;">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" 
                                     alt="{{ $related->name }}" 
                                     class="img-fluid"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i class="bi bi-image" style="font-size: 2rem; color: #ccc;"></i>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title" title="{{ $related->name }}">
                                {{ Str::limit($related->name, 30) }}
                            </h5>
                            <p class="card-text text-primary fw-bold mb-3" style="font-size: 1.3rem;">
                                ${{ number_format($related->price, 2) }}
                            </p>
                            <a href="{{ route('products.show', $related->slug) }}" class="btn btn-sm btn-primary mt-auto">
                                <i class="bi bi-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Reviews Section -->
<div class="mt-5 border-top pt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">
            <i class="bi bi-star"></i> Reviews ({{ $product->reviews->count() }})
        </h2>
        @if($product->reviews->count() > 0)
            <div class="text-end">
                <p class="mb-0">
                    <span class="text-warning fw-bold" style="font-size: 1.5rem;">
                        {{ number_format($averageRating, 1) }}
                        <i class="bi bi-star-fill"></i>
                    </span>
                </p>
                <small class="text-secondary">Average Rating</small>
            </div>
        @endif
    </div>
    
    <!-- Review Form -->
    @auth
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Leave a Review</h5>
                <form method="POST" action="{{ route('reviews.store', $product) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="rating" class="form-label fw-semibold">
                            Rating <span class="text-danger">*</span>
                        </label>
                        <select name="rating" id="rating" class="form-select" required>
                            <option value="">-- Select Rating --</option>
                            <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                            <option value="4">⭐⭐⭐⭐ Good</option>
                            <option value="3">⭐⭐⭐ Average</option>
                            <option value="2">⭐⭐ Poor</option>
                            <option value="1">⭐ Terrible</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="comment" class="form-label fw-semibold">Comment</label>
                        <textarea name="comment" id="comment" rows="4" class="form-control" 
                                  placeholder="Share your experience with this product..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Post Review
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            <a href="{{ route('login') }}" class="alert-link">Login</a> to leave a review.
        </div>
    @endauth

    <!-- Reviews List -->
    <div class="space-y-3">
        @forelse($reviews as $review)
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="mb-1">{{ $review->user->name }}</h6>
                            <p class="text-warning small mb-0">
                                {{ str_repeat('⭐', $review->rating) }}{{ str_repeat('☆', 5-$review->rating) }}
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-secondary">{{ $review->created_at->format('M d, Y') }}</small>
                            @auth
                                @if(auth()->id() === $review->user_id)
                                    <form method="POST" action="{{ route('reviews.destroy', $review) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Delete this review?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                    <p class="card-text text-secondary mb-0">{{ $review->comment }}</p>
                </div>
            </div>
        @empty
            <div class="alert alert-info mb-0">
                <i class="bi bi-info-circle"></i> No reviews yet. Be the first to review this product!
            </div>
        @endforelse
    </div>
</div>
@endsection
