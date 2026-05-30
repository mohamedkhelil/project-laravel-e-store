@extends('app')

@section('title', 'Products')

@section('content')
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title mb-0">
            <i class="bi bi-box"></i> Products
        </h1>
    </div>
    
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}" 
               class="form-control" style="max-width: 400px;">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search"></i> Search
        </button>
        @if(request('search'))
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle"></i> Clear
            </a>
        @endif
    </form>
</div>

<!-- Products Grid -->
<div class="row g-4">
    @forelse($products as $product)
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="position-relative overflow-hidden bg-light d-flex align-items-center justify-content-center" style="height: 250px; background-color: #f8f9fa;">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}" 
                             class="img-fluid"
                             style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                    @else
                        <div class="text-center text-secondary">
                            <i class="bi bi-image" style="font-size: 3rem;"></i>
                            <p class="mt-2">No Image</p>
                        </div>
                    @endif
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title" title="{{ $product->name }}">
                        {{ Str::limit($product->name, 30) }}
                    </h5>
                    <p class="card-text text-secondary small flex-grow-1">
                        {{ Str::limit($product->description, 60) }}
                    </p>
                    <p class="card-text my-3">
                        <strong class="text-primary" style="font-size: 1.5rem;">
                            ${{ number_format($product->price, 2) }}
                        </strong>
                    </p>
                    <p class="card-text mb-3">
                        @if($product->stock > 0)
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> In Stock ({{ $product->stock }})
                            </span>
                        @else
                            <span class="badge bg-danger">
                                <i class="bi bi-exclamation-circle"></i> Out of Stock
                            </span>
                        @endif
                    </p>
                    <div class="d-flex gap-2 mt-auto">
                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-primary flex-grow-1">
                            <i class="bi bi-eye"></i> View Details
                        </a>
                        @auth
                            <button type="button" onclick="toggleWishlist({{ $product->id }}, this)" 
                                    class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-heart"></i>
                            </button>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center py-5">
                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                <p class="mt-3 mb-0">No products found</p>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($products->count() > 0)
    <div class="d-flex justify-content-center mt-5">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
