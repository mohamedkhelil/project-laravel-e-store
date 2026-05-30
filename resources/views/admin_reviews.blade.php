@extends('app')
{{-- Admin Reviews Management View --}}
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2">Review Management</h1>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>User</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $review)
                                <tr>
                                    <td>{{ $review->id }}</td>
                                    <td>
                                        <a href="{{ route('products.show', $review->product->slug) }}" 
                                           class="text-decoration-none" target="_blank">
                                            <strong>{{ $review->product->name }}</strong>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.edit', $review->user) }}" class="text-decoration-none">
                                            {{ $review->user->name }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">
                                            {{ $review->getStarDisplay() }}
                                        </span>
                                    </td>
                                    <td>
                                        <span title="{{ $review->comment }}">
                                            {{ Str::limit($review->comment, 50) ?? 'No comment' }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $review->created_at->format('M d, Y H:i') }}
                                        </small>
                                    </td>
                                    <td>
                                        <form method="POST" 
                                              action="{{ route('admin.delete-review', $review) }}" 
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger" 
                                                    title="Delete Review"
                                                    onclick="return confirm('Are you sure you want to delete this review?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        No reviews found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $reviews->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
