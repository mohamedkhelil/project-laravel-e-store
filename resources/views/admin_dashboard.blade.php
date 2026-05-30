@extends('app')

@section('title', 'Admin Dashboard - E-Store')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0">
        <i class="bi bi-shield-lock"></i> Admin Dashboard
    </h1>
    <p class="text-secondary">Manage your store and users</p>
</div>

<!-- Statistics -->
<div class="row g-4 mb-5">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-people"></i> Total Users</h6>
            <div class="stat-value text-primary">{{ $totalUsers }}</div>
            <small class="text-secondary">Registered accounts</small>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-shield-check"></i> Admin Users</h6>
            <div class="stat-value text-danger">{{ $adminUsers }}</div>
            <small class="text-secondary">Administrator accounts</small>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-person-check"></i> Regular Users</h6>
            <div class="stat-value text-success">{{ $regularUsers }}</div>
            <small class="text-secondary">Buyer accounts</small>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <h6 class="text-muted mb-2"><i class="bi bi-bag"></i> Total Orders</h6>
            <div class="stat-value text-info">{{ $totalOrders }}</div>
            <small class="text-secondary">All orders</small>
        </div>
    </div>
</div>

<!-- Admin Actions -->
<div class="card mb-5">
    <div class="card-header bg-light border-bottom">
        <h5 class="mb-0"><i class="bi bi-tools"></i> Admin Actions</h5>
    </div>
    <div class="card-body">
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.users') }}" class="btn btn-primary">
                <i class="bi bi-people-fill me-2"></i> Manage Users
            </a>
            <a href="{{ route('admin.products') }}" class="btn btn-info">
                <i class="bi bi-box-seam me-2"></i> Manage Products
            </a>
            <a href="{{ route('admin.reviews') }}" class="btn btn-warning">
                <i class="bi bi-chat-left-star me-2"></i> Manage Reviews
            </a>
            <a href="{{ route('admin.create-product') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-2"></i> Add Product
            </a>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="card">
    <div class="card-header bg-light border-bottom">
        <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Quick Statistics</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="ps-3 border-start border-5 border-primary">
                    <p class="text-muted mb-1">Total Revenue</p>
                    <h3 class="text-primary mb-0">${{ number_format($totalRevenue, 2) }}</h3>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="ps-3 border-start border-5 border-success">
                    <p class="text-muted mb-1">Avg Orders/User</p>
                    <h3 class="text-success mb-0">{{ $totalUsers > 0 ? round($totalOrders / $totalUsers, 2) : 0 }}</h3>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="ps-3 border-start border-5 border-danger">
                    <p class="text-muted mb-1">Admin Percentage</p>
                    <h3 class="text-danger mb-0">{{ $totalUsers > 0 ? round(($adminUsers / $totalUsers) * 100, 1) : 0 }}%</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Info -->
<div class="card mt-4">
    <div class="card-header bg-light border-bottom">
        <h5 class="mb-0"><i class="bi bi-info-circle"></i> System Information</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Total Products:</strong> <span class="badge bg-secondary">TBD</span></p>
                <p><strong>Platform Version:</strong> <span class="badge bg-secondary">1.0</span></p>
            </div>
            <div class="col-md-6">
                <p><strong>Last Updated:</strong> <span class="badge bg-info">{{ now()->format('M d, Y') }}</span></p>
                <p><strong>System Status:</strong> <span class="badge bg-success">Operational</span></p>
            </div>
        </div>
    </div>
</div>
@endsection
