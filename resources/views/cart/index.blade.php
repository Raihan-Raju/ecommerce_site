@extends('layouts.app')

@section('content')
<div class="container py-5 mt-3">
    <h2 class="fw-bold mb-4"><i class="fas fa-shopping-cart text-primary me-2"></i> Your Shopping Cart</h2>

    @if($cartItems->count() > 0)
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-uppercase small text-muted">
                                    <tr>
                                        <th class="ps-4 py-3">Product</th>
                                        <th class="py-3">Price</th>
                                        <th class="py-3 text-center">Quantity</th>
                                        <th class="py-3 text-end">Subtotal</th>
                                        <th class="pe-4 py-3 text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach($cartItems as $item)
                                        @php $subtotal = $item->product->price * $item->quantity; $total += $subtotal; @endphp
                                        <tr>
                                            <td class="ps-4 py-4">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="bg-light rounded p-2" style="width: 80px; height: 80px;">
                                                        @if($item->product->image)
                                                            <img src="{{ asset('storage/' . $item->product->image) }}" class="img-fluid w-100 h-100 object-fit-contain" alt="{{ $item->product->name }}">
                                                        @else
                                                            <img src="https://via.placeholder.com/80?text=No+Img" class="img-fluid w-100 h-100 object-fit-contain">
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold mb-1"><a href="{{ route('product.show', $item->product->slug) }}" class="text-dark text-decoration-none">{{ $item->product->name }}</a></h6>
                                                        <span class="badge bg-secondary">{{ $item->product->category->name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 fw-semibold text-muted">${{ number_format($item->product->price, 2) }}</td>
                                            <td class="py-4">
                                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex justify-content-center">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="input-group input-group-sm bg-white shadow-sm rounded p-1" style="width: 120px;">
                                                        <input type="number" name="quantity" class="form-control text-center fw-bold border-0" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" onchange="this.form.submit()">
                                                    </div>
                                                </form>
                                            </td>
                                            <td class="py-4 text-end fw-bold text-primary">${{ number_format($subtotal, 2) }}</td>
                                            <td class="pe-4 py-4 text-center">
                                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-light text-danger rounded-circle p-2 shadow-sm" data-bs-toggle="tooltip" title="Remove Item"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 position-sticky" style="top: 100px;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4 pb-3 border-bottom">Order Summary</h4>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-semibold">${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Shipping</span>
                            <span class="fw-semibold text-success">Free</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4 pb-3 border-bottom">
                            <span class="text-muted">Tax</span>
                            <span class="fw-semibold">$0.00</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-4 align-items-center">
                            <span class="fw-bold fs-5">Total</span>
                            <span class="fw-bold fs-3 text-primary">${{ number_format($total, 2) }}</span>
                        </div>
                        
                        <a href="{{ route('checkout') }}" class="btn btn-gradient w-100 btn-lg rounded-3 fw-bold shadow"><i class="fas fa-lock me-2"></i> Proceed to Checkout</a>
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('shop') }}" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i> Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 text-center py-5 mt-4">
            <div class="card-body p-5">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                    <i class="fas fa-shopping-cart fs-1 text-muted"></i>
                </div>
                <h3 class="fw-bold mb-3">Your cart is empty</h3>
                <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">Looks like you haven't added anything to your cart yet. Explore our top products and find what you need.</p>
                <a href="{{ route('shop') }}" class="btn btn-gradient btn-lg rounded-pill px-5 shadow">Start Shopping</a>
            </div>
        </div>
    @endif
</div>
@endsection
