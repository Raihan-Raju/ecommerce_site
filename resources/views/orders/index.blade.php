@extends('layouts.app')

@section('content')
<div class="container py-5 mt-3">
    <div class="d-flex justify-content-between align-items-center mb-5 pb-3 border-bottom">
        <h2 class="fw-bold m-0"><i class="fas fa-box text-primary me-2"></i> My Recent Orders</h2>
        <a href="{{ route('shop') }}" class="btn btn-outline-primary rounded-pill px-4 shadow-sm fw-bold">Keep Shopping</a>
    </div>

    @if($orders->count() > 0)
        <div class="row g-5">
            @foreach($orders as $order)
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom py-4 px-md-5 d-flex justify-content-between align-items-center flex-wrap gap-4 text-center text-md-start">
                            <div class="flex-grow-1 flex-md-grow-0">
                                <span class="text-muted small fw-bold text-uppercase d-block mb-1">Order ID</span>
                                <strong class="fs-5 text-dark">#ORD-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong>
                            </div>
                            <div class="flex-grow-1 flex-md-grow-0">
                                <span class="text-muted small fw-bold text-uppercase d-block mb-1">Date Placed</span>
                                <strong class="text-dark">{{ $order->created_at->format('M d, Y h:i A') }}</strong>
                            </div>
                            <div class="flex-grow-1 flex-md-grow-0">
                                <span class="text-muted small fw-bold text-uppercase d-block mb-1">Total Amount</span>
                                <strong class="text-primary fs-4">${{ number_format($order->total_price, 2) }}</strong>
                            </div>
                            <div class="flex-grow-1 flex-md-grow-0 text-md-end">
                                <span class="text-muted small fw-bold text-uppercase d-block mb-2">Status</span>
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning text-dark px-4 py-2 text-uppercase fw-bold rounded-pill shadow-sm"><i class="fas fa-clock me-1"></i> Pending</span>
                                @elseif($order->status == 'processing')
                                    <span class="badge bg-info text-dark px-4 py-2 text-uppercase fw-bold rounded-pill shadow-sm"><i class="fas fa-spinner me-1"></i> Processing</span>
                                @elseif($order->status == 'completed')
                                    <span class="badge bg-success px-4 py-2 text-uppercase fw-bold rounded-pill shadow-sm"><i class="fas fa-check-double me-1"></i> Delivered</span>
                                @else
                                    <span class="badge bg-danger px-4 py-2 text-uppercase fw-bold rounded-pill shadow-sm"><i class="fas fa-times me-1"></i> Cancelled</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0 text-nowrap">
                                    <thead class="bg-light text-muted small text-uppercase">
                                        <tr>
                                            <th class="ps-md-5 py-3 fw-bold">Product Item</th>
                                            <th class="py-3 text-center fw-bold">Price</th>
                                            <th class="py-3 text-center fw-bold">Quantity</th>
                                            <th class="pe-md-5 py-3 text-end fw-bold">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                            <tr class="border-bottom">
                                                <td class="ps-md-5 py-4">
                                                    <div class="d-flex align-items-center gap-4">
                                                        <div class="bg-light border rounded p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px;">
                                                            @if($item->product->image)
                                                                <img src="{{ asset('storage/' . $item->product->image) }}" class="img-fluid object-fit-contain h-100">
                                                            @else
                                                                <img src="https://via.placeholder.com/60?text=No+Img" class="img-fluid object-fit-contain h-100">
                                                            @endif
                                                        </div>
                                                        <a href="{{ route('product.show', $item->product->slug) }}" class="text-dark fw-bold fs-6 text-decoration-none">{{ $item->product->name }}</a>
                                                    </div>
                                                </td>
                                                <td class="py-4 text-center text-muted fw-semibold">${{ number_format($item->price, 2) }}</td>
                                                <td class="py-4 text-center align-middle">
                                                    <span class="bg-light fw-bold px-3 py-1 rounded text-dark">{{ $item->quantity }}</span>
                                                </td>
                                                <td class="pe-md-5 py-4 text-end fw-bold text-dark fs-6">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-light border-0 px-md-5 py-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-start text-dark">
                                <div class="bg-white p-2 rounded-circle shadow-sm me-3 mt-1">
                                    <i class="fas fa-map-marker-alt fs-5 text-primary" style="width: 25px; text-align: center;"></i>
                                </div>
                                <div>
                                    <span class="d-block text-muted small fw-bold text-uppercase mb-1">Delivery Address</span>
                                    <span class="fw-semibold">{{ $order->address }}</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-start text-dark">
                                <div class="bg-white p-2 rounded-circle shadow-sm me-3 mt-1">
                                    <i class="fas fa-phone-alt fs-5 text-primary" style="width: 25px; text-align: center;"></i>
                                </div>
                                <div>
                                    <span class="d-block text-muted small fw-bold text-uppercase mb-1">Contact Details</span>
                                    <span class="fw-semibold">{{ $order->phone }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 text-center py-5 mt-4">
            <div class="card-body p-5 my-3">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 120px; height: 120px;">
                    <i class="fas fa-box-open text-muted" style="font-size: 3rem;"></i>
                </div>
                <h3 class="fw-bold mb-3">No Orders Yet</h3>
                <p class="text-muted mb-5 mx-auto fs-5" style="max-width: 500px;">You haven't placed any orders yet. Once you do, your complete order history will appear here.</p>
                <a href="{{ route('shop') }}" class="btn btn-gradient btn-lg rounded-pill px-5 py-3 shadow">Explore Products Now</a>
            </div>
        </div>
    @endif
</div>
@endsection
