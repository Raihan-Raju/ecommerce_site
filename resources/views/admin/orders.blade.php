@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">

    <h1 class="h2 fw-bold">
        <i class="fas fa-shopping-bag me-2 text-primary"></i>
        Manage Orders
    </h1>

</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0 text-nowrap">

                <thead class="table-light text-muted small text-uppercase">

                    <tr>
                        <th class="ps-4 py-3 fw-bold">Order ID</th>
                        <th class="py-3 fw-bold">Customer Info</th>
                        <th class="py-3 fw-bold">Total Amount</th>
                        <th class="py-3 fw-bold">Date Placed</th>
                        <th class="py-3 fw-bold">Mng. Status</th>
                        <th class="pe-4 py-3 text-end fw-bold">Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($orders as $order)

                        @php
                            $customerName = $order->customer_name
                                ?? $order->user?->name
                                ?? 'Guest Customer';

                            $customerEmail = $order->customer_email
                                ?? $order->user?->email;

                            $customerPhone = $order->phone
                                ?? $order->user?->phone;

                            $totalAmount = $order->total_amount
                                ?? $order->total_price
                                ?? 0;

                            $isGuest = is_null($order->user_id);
                        @endphp

                        {{-- Order Row --}}
                        <tr class="border-bottom {{ $order->status == 'pending' ? 'bg-light' : '' }}">

                            <td class="ps-4 py-4 fw-bold text-dark fs-5">

                                #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}

                            </td>

                            {{-- Customer Information --}}
                            <td class="py-4">

                                <div class="d-flex align-items-center gap-2 mb-1">

                                    <span class="fw-bold text-dark fs-6">
                                        {{ $customerName }}
                                    </span>

                                    @if($isGuest)

                                        <span class="badge bg-warning text-dark">
                                            Guest
                                        </span>

                                    @else

                                        <span class="badge bg-success">
                                            Registered
                                        </span>

                                    @endif

                                </div>

                                <div class="text-muted mb-1">

                                    {{ $customerEmail ?: 'No email provided' }}

                                </div>

                                <div class="text-secondary small fw-semibold">

                                    <i class="fas fa-phone-alt me-1"></i>
                                    {{ $customerPhone ?: 'No phone provided' }}

                                </div>

                            </td>

                            {{-- Amount --}}
                            <td class="py-4 fw-bold fs-5 text-primary">

                                ৳{{ number_format($totalAmount, 2) }}

                            </td>

                            {{-- Date --}}
                            <td class="py-4 text-muted fw-semibold">

                                {{ $order->created_at?->format('M d, Y h:i A') }}

                            </td>

                            {{-- Status --}}
                            <td class="py-4">

                                <form
                                    action="{{ route('admin.orders.status', $order->id) }}"
                                    method="POST"
                                    class="d-flex align-items-center gap-2 m-0 p-0"
                                >

                                    @csrf
                                    @method('PUT')

                                    <select
                                        name="status"
                                        class="form-select form-select-sm border shadow-sm fw-semibold text-secondary rounded-pill px-3"
                                        style="width: 140px;"
                                        onchange="this.form.submit()"
                                    >

                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                            Processing
                                        </option>

                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                                            Completed
                                        </option>

                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>

                                    </select>

                                </form>

                            </td>

                            {{-- Action --}}
                            <td class="pe-4 py-4 text-end">

                                <a
                                    class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-bold shadow-sm"
                                    data-bs-toggle="collapse"
                                    href="#orderDetails{{ $order->id }}"
                                >

                                    Details
                                    <i class="fas fa-chevron-down ms-1"></i>

                                </a>

                            </td>

                        </tr>

                        {{-- Order Details --}}
                        <tr class="collapse bg-white" id="orderDetails{{ $order->id }}">

                            <td colspan="6" class="p-0 border-0">

                                <div class="p-4 m-3 bg-light rounded-4 shadow-sm border border-secondary border-opacity-25">

                                    <h5 class="fw-bold mb-3 border-bottom border-secondary border-opacity-25 pb-3">

                                        <i class="fas fa-list-ul me-2 text-primary"></i>
                                        Order Items Overview

                                    </h5>

                                    <div class="row g-4">

                                        {{-- Products --}}
                                        <div class="col-md-7">

                                            <ul class="list-unstyled mb-0 pe-md-4 border-end border-secondary border-opacity-25">

                                                @forelse($order->items as $item)

                                                    <li class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-secondary border-opacity-10">

                                                        <div class="d-flex align-items-center">

                                                            <div
                                                                class="bg-white rounded p-1 border shadow-sm me-3 d-flex align-items-center justify-content-center"
                                                                style="width: 50px; height: 50px;"
                                                            >

                                                                @if($item->product?->image)

                                                                    <img
                                                                        src="{{ asset('storage/' . $item->product->image) }}"
                                                                        class="img-fluid object-fit-contain h-100"
                                                                        alt="{{ $item->product->name }}"
                                                                    >

                                                                @else

                                                                    <img
                                                                        src="https://via.placeholder.com/50?text=NA"
                                                                        class="img-fluid object-fit-contain h-100"
                                                                        alt="No Image"
                                                                    >

                                                                @endif

                                                            </div>

                                                            <div>

                                                                <h6 class="mb-0 fw-bold text-dark">

                                                                    {{ $item->product?->name ?? 'Unknown Product' }}

                                                                </h6>

                                                                <small class="text-muted fw-semibold">

                                                                    Quantity: {{ $item->quantity }}

                                                                </small>

                                                            </div>

                                                        </div>

                                                        <span class="fw-bold fs-5 text-dark">

                                                            ৳{{ number_format($item->price * $item->quantity, 2) }}

                                                        </span>

                                                    </li>

                                                @empty

                                                    <li class="text-muted py-3">
                                                        No order items found.
                                                    </li>

                                                @endforelse

                                            </ul>

                                        </div>

                                        {{-- Shipping Details --}}
                                        <div class="col-md-5">

                                            <div class="bg-white p-4 rounded-3 shadow-sm h-100 border border-secondary border-opacity-10">

                                                <h6 class="text-muted fw-bold text-uppercase mb-3">

                                                    <i class="fas fa-truck me-2"></i>
                                                    Shipping Details

                                                </h6>

                                                <p class="mb-2 text-dark fw-semibold fs-6 lh-base">

                                                    {{ $order->shipping_address ?? $order->address ?? 'No address provided' }}

                                                </p>

                                                <hr class="text-secondary opacity-25 my-3">

                                                <div class="mb-2">

                                                    <span class="text-muted">Customer Phone:</span>

                                                    <div class="fw-semibold text-dark">
                                                        {{ $customerPhone ?: 'Not provided' }}
                                                    </div>

                                                </div>

                                                <div class="mb-3">

                                                    <span class="text-muted">Customer Email:</span>

                                                    <div class="fw-semibold text-dark">
                                                        {{ $customerEmail ?: 'Not provided' }}
                                                    </div>

                                                </div>

                                                <hr class="text-secondary opacity-25 my-3">

                                                <div class="d-flex justify-content-between mb-2">

                                                    <span class="text-muted">Subtotal</span>

                                                    <span class="fw-semibold text-dark">
                                                        ৳{{ number_format($totalAmount, 2) }}
                                                    </span>

                                                </div>

                                                <div class="d-flex justify-content-between">

                                                    <span class="text-muted">Shipping Fee</span>

                                                    <span class="fw-bold text-success">
                                                        Free
                                                    </span>

                                                </div>

                                                <hr class="text-secondary opacity-25 my-3">

                                                <div class="d-flex justify-content-between">

                                                    <span class="fw-bold text-dark">Total</span>

                                                    <span class="fw-bold text-primary">
                                                        ৳{{ number_format($totalAmount, 2) }}
                                                    </span>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center py-5 text-muted">

                                <i class="fas fa-box-open fs-1 mb-3 text-light"></i>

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
