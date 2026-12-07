@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2 fw-bold text-dark"><i class="fas fa-home me-2 text-primary"></i>Dashboard Overview</h1>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white h-100 p-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title fw-normal mb-1 opacity-75">Total Orders</h5>
                    <h2 class="display-5 fw-bold mb-0">{{ $totalOrders }}</h2>
                </div>
                <div class="bg-white bg-opacity-25 p-3 rounded-circle" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-shopping-cart fs-1"></i>
                </div>
            </div>
            <a href="{{ route('admin.orders') }}" class="text-white text-decoration-none small fw-semibold px-3 py-2 mt-2 bg-white bg-opacity-10 rounded d-block">View Details <i class="fas fa-arrow-right float-end mt-1"></i></a>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-warning text-dark h-100 p-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title fw-semibold mb-1 opacity-75">Total Products</h5>
                    <h2 class="display-5 fw-bold mb-0">{{ $totalProducts }}</h2>
                </div>
                <div class="bg-white bg-opacity-50 p-3 rounded-circle" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-box fs-1"></i>
                </div>
            </div>
            <a href="{{ route('admin.products') }}" class="text-dark text-decoration-none small fw-bold px-3 py-2 mt-2 bg-white bg-opacity-50 rounded d-block">View Details <i class="fas fa-arrow-right float-end mt-1"></i></a>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-success text-white h-100 p-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title fw-normal mb-1 opacity-75">Total Users</h5>
                    <h2 class="display-5 fw-bold mb-0">{{ $totalUsers }}</h2>
                </div>
                <div class="bg-white bg-opacity-25 p-3 rounded-circle" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-users fs-1"></i>
                </div>
            </div>
            <div class="small fw-semibold px-3 py-2 mt-2 bg-white bg-opacity-10 rounded d-block">Active Customers</div>
        </div>
    </div>
</div>

<h3 class="fw-bold mb-4">Recent Orders</h3>
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3 fw-bold">Order ID</th>
                        <th class="py-3 fw-bold">Customer</th>
                        <th class="py-3 fw-bold">Date Placed</th>
                        <th class="py-3 fw-bold">Status</th>
                        <th class="pe-4 py-3 text-end fw-bold">Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr class="border-bottom">
                            <td class="ps-4 py-4 fw-bold text-dark">#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-4">
                                <div class="fw-semibold text-dark">
                                    {{ $order->customer_name ?? $order->user?->name ?? 'Guest Customer' }}
                                </div>
                                <div class="small text-muted">
                                    {{ $order->customer_email ?? $order->user?->email ?? 'N/A' }}
                                </div>
                            </td>
                            <td class="py-4 text-muted">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                            <td class="py-4">
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill">Pending</span>
                                @elseif($order->status == 'processing')
                                    <span class="badge bg-info text-dark px-3 py-1 rounded-pill">Processing</span>
                                @elseif($order->status == 'completed')
                                    <span class="badge bg-success px-3 py-1 rounded-pill">Completed</span>
                                @else
                                    <span class="badge bg-danger px-3 py-1 rounded-pill">Cancelled</span>
                                @endif
                            </td>
                            <td class="pe-4 py-4 text-end fw-bold text-primary fs-6">${{ number_format($order->total_price, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fs-1 mb-3 text-light"></i>
                                <h5>No orders found.</h5>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
