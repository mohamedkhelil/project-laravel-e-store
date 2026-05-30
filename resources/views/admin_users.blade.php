@extends('app')

@section('title', 'Manage Users - Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title mb-0">
            <i class="bi bi-people"></i> Manage Users
        </h1>
        <p class="text-secondary">View and manage all user accounts</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
    </a>
</div>

<!-- Alerts -->
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        <strong>Errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Users Table -->
<div class="card">
    <div class="card-header bg-light border-bottom">
        <h5 class="mb-0"><i class="bi bi-table"></i> All Users</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th><i class="bi bi-hash"></i> ID</th>
                        <th><i class="bi bi-person"></i> Name</th>
                        <th><i class="bi bi-envelope"></i> Email</th>
                        <th><i class="bi bi-badge"></i> Role</th>
                        <th><i class="bi bi-calendar"></i> Joined</th>
                        <th><i class="bi bi-gear"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if ($user->id === auth()->id())
                                    <span class="badge bg-warning ms-2">You</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->isAdmin())
                                    <span class="badge bg-danger">
                                        <i class="bi bi-shield-check"></i> Admin
                                    </span>
                                @else
                                    <span class="badge bg-primary">
                                        <i class="bi bi-person-check"></i> Buyer
                                    </span>
                                @endif
                            </td>
                            <td><small class="text-secondary">{{ $user->created_at->format('M d, Y') }}</small></td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.edit', $user) }}" class="btn btn-outline-primary" title="Edit user">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    
                                    @if ($user->isAdmin() && $user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.remove-admin', $user) }}" class="d-inline" 
                                              onsubmit="return confirm('Remove admin role from {{ addslashes($user->name) }}?')">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-warning btn-sm" title="Remove admin role">
                                                <i class="bi bi-shield-x"></i> Remove
                                            </button>
                                        </form>
                                    @elseif (!$user->isAdmin())
                                        <form method="POST" action="{{ route('admin.make-admin', $user) }}" class="d-inline"
                                              onsubmit="return confirm('Make {{ addslashes($user->name) }} an admin?')">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Make admin">
                                                <i class="bi bi-shield-plus"></i> Promote
                                            </button>
                                        </form>
                                    @endif

                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.delete', $user) }}" class="d-inline"
                                              onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete user">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-5">
                                <i class="bi bi-inbox"></i> No users found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
@if ($users->count() > 0)
    <div class="d-flex justify-content-center mt-4">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
