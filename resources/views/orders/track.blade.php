@extends('layouts.app')

@section('content')

<div class="container py-5 mt-3">

    <div class="row justify-content-center">

        <div class="col-lg-9">

            {{-- Page Heading --}}
            <div class="text-center mb-5">

                <div class="mb-3">
                    <i class="fas fa-shipping-fast text-primary" style="font-size: 55px;"></i>
                </div>

                <h2 class="fw-bold">Track Your Order</h2>

                <p class="text-muted">
                    Enter your Order ID and Mobile Number to check your order status.
                </p>

            </div>

            {{-- Success Message --}}
            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show rounded-3">

                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                </div>

            @endif

            {{-- Error Message --}}
            @if(session('error'))

                <div class="alert alert-danger alert-dismissible fade show rounded-3">

                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                </div>

            @endif

            {{-- Tracking Form --}}
            <div class="card border-0 shadow-sm rounded-4 mb-5">

                <div class="card-body p-4 p-md-5">

                    <form action="{{ route('orders.track.submit') }}" method="POST">

                        @csrf

                        <div class="row g-4">

                            {{-- Order ID --}}
                            <div class="col-md-6">

                                <label class="form-label fw-bold text-dark">
                                    Order ID <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="order_id"
                                    class="form-control form-control-lg @error('order_id') is-invalid @enderror"
                                    placeholder="Example: 15"
                                    min="1"
                                    required
                                    value="{{ old('order_id') }}"
                                >

                                @error('order_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted">
                                    Enter the numeric Order ID from your order confirmation.
                                </small>

                            </div>

                            {{-- Mobile Number --}}
                            <div class="col-md-6">

                                <label class="form-label fw-bold text-dark">
                                    Mobile Number <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="tel"
                                    name="phone"
                                    class="form-control form-control-lg @error('phone') is-invalid @enderror"
                                    placeholder="Enter your order mobile number"
                                    maxlength="20"
                                    required
                                    value="{{ old('phone') }}"
                                >

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted">
                                    Use the same mobile number provided during checkout.
                                </small>

                            </div>

                            {{-- Submit --}}
                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="btn btn-primary btn-lg w-100 rounded-3 fw-bold py-3"
                                >

                                    <i class="fas fa-search me-2"></i>
                                    Track My Order

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

            {{-- Order Result --}}
            @if(isset($order) && $order)

                @php

                    $totalAmount = $order->total_amount
                        ?? $order->total_price
                        ?? 0;

                    $statusClasses = [
                        'pending' => 'warning',
                        'processing' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                    ];

                    $statusClass = $statusClasses[$order->status] ?? 'secondary';

                @endphp

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    <div class="card-header bg-light border-0 p-4">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                            <div>

                                <h4 class="fw-bold mb-1">
                                    Order Details
                                </h4>

                                <span class="text-muted">
                                    Order #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                </span>

                            </div>

                            <span class="badge bg-{{ $statusClass }} text-dark fs-6 px-3 py-2">

                                {{ ucfirst($order->status) }}

                            </span>

                        </div>

                    </div>

                    <div class="card-body p-4">

                        {{-- Customer Information --}}
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-user text-primary me-2"></i>
                            Customer Information
                        </h5>

                        <div class="row g-3 mb-4">

                            <div class="col-md-6">

                                <small class="text-muted d-block">Customer Name</small>

                                <strong>
                                    {{ $order->customer_name ?? $order->user?->name ?? 'Customer' }}
                                </strong>

                            </div>

                            <div class="col-md-6">

                                <small class="text-muted d-block">Mobile Number</small>

                                <strong>{{ $order->phone }}</strong>

                            </div>

                            <div class="col-md-6">

                                <small class="text-muted d-block">Email Address</small>

                                <strong>
                                    {{ $order->customer_email ?? $order->user?->email ?? 'Not provided' }}
                                </strong>

                            </div>

                            <div class="col-md-6">

                                <small class="text-muted d-block">Order Date</small>

                                <strong>
                                    {{ $order->created_at?->format('d M Y, h:i A') }}
                                </strong>

                            </div>

                        </div>

                        <hr>

                        {{-- Delivery Address --}}
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            Delivery Address
                        </h5>

                        <p class="text-muted mb-4">
                            {{ $order->shipping_address ?? $order->address ?? 'No address available' }}
                        </p>

                        <hr>

                        {{-- Ordered Products --}}
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-shopping-bag text-primary me-2"></i>
                            Ordered Products
                        </h5>

                        <div class="table-responsive">

                            <table class="table align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($order->items as $item)

                                        <tr>

                                            <td>
                                                {{ $item->product?->name ?? 'Product no longer available' }}
                                            </td>

                                            <td>
                                                ৳{{ number_format($item->price, 2) }}
                                            </td>

                                            <td>
                                                {{ $item->quantity }}
                                            </td>

                                            <td class="text-end fw-semibold">
                                                ৳{{ number_format($item->price * $item->quantity, 2) }}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                        {{-- Total --}}
                        <div class="bg-light rounded-3 p-3 mt-3">

                            <div class="d-flex justify-content-between mb-2">

                                <span class="text-muted">Shipping Fee</span>

                                <span class="fw-bold text-success">FREE</span>

                            </div>

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="fw-bold fs-5">Total Amount</span>

                                <span class="fw-bold fs-3 text-primary">
                                    ৳{{ number_format($totalAmount, 2) }}
                                </span>

                            </div>

                        </div>

                        {{-- Payment Status --}}
                        <div class="mt-4">

                            <span class="text-muted">Payment Status:</span>

                            <span class="badge bg-secondary ms-2">
                                {{ ucfirst($order->payment_status ?? 'unpaid') }}
                            </span>

                        </div>

                    </div>

                </div>

            @endif

            {{-- Back to Shop --}}
            <div class="text-center mt-4">

                <a href="{{ route('shop') }}" class="btn btn-outline-primary rounded-pill px-4">

                    <i class="fas fa-shopping-cart me-2"></i>
                    Continue Shopping

                </a>

            </div>

        </div>

    </div>

</div>

@endsection
