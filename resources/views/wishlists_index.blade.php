@extends('app')

@section('title', 'My Wishlist - E-Store')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0">
        <i class="bi bi-heart"></i> My Wishlist
    </h1>
    <p class="text-secondary">Items you've saved</p>
</div>

@forelse($wishlistItems as $item)
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h5 class="card-title mb-2">{{ $item->product->name }}</h5>
                    <p class="card-text text-secondary small mb-2">
                        {{ Str::limit($item->product->description, 100) }}
                    </p>
                    <p class="card-text mb-2">
                        <strong class="text-primary" style="font-size: 1.2rem;">
                            ${{ number_format($item->product->price, 2) }}
                        </strong>
                    </p>
                    <p class="card-text mb-0">
                        @if($item->product->stock > 0)
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> In Stock
                            </span>
                        @else
                            <span class="badge bg-danger">
                                <i class="bi bi-exclamation-circle"></i> Out of Stock
                            </span>
                        @endif
                    </p>
                </div>
                <div class="col-lg-4 text-end">
                    <a href="{{ route('products.show', $item->product->slug) }}" class="btn btn-sm btn-primary mb-2">
                        <i class="bi bi-eye"></i> View Details
                    </a>
                    <form method="POST" action="{{ route('wishlists.toggle', $item->product) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card text-center py-5">
        <div class="card-body">
            <i class="bi bi-heart" style="font-size: 3rem; color: #ccc;"></i>
            <h4 class="mt-4 mb-3">Your Wishlist is Empty</h4>
            <p class="text-secondary mb-4">Save items you love for later!</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="bi bi-box"></i> Browse Products
            </a>
        </div>
    </div>
@endforelse

<!-- Pagination -->
@if($wishlistItems->count() > 0)
    <div class="d-flex justify-content-center mt-5">
        {{ $wishlistItems->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
