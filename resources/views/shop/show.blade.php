@extends('layouts.app')

@section('content')
<div class="container py-5 mt-3">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-white p-3 rounded-pill shadow-sm d-inline-flex px-4">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fas fa-home me-1"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop') }}" class="text-decoration-none text-muted">Shop</a></li>
            <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="row g-0">
            <div class="col-md-6 bg-white p-5 d-flex align-items-center justify-content-center border-end">
                <div class="product-img-wrapper" style="height: 400px; width: 100%;">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}" style="max-height: 100%; object-fit: contain;">
                    @else
                        <img src="https://via.placeholder.com/500x500?text=No+Image" class="img-fluid rounded" alt="{{ $product->name }}">
                    @endif
                </div>
            </div>
            <div class="col-md-6 p-5 bg-light d-flex flex-column justify-content-center">
                <div>
                    <span class="badge bg-primary px-3 py-2 rounded-pill mb-3 fs-6">{{ $product->category->name }}</span>
                    <h2 class="fw-bold mb-3 display-6">{{ $product->name }}</h2>
                    <h3 class="fw-bold text-primary mb-4 display-5">${{ number_format($product->price, 2) }}</h3>
                    
                    <p class="text-muted mb-4 pb-4 border-bottom lh-lg fs-5">
                        {{ $product->description }}
                    </p>
                    
                    <div class="d-flex align-items-center mb-4 pb-2">
                        <span class="me-3 fw-semibold text-dark fs-5">Availability:</span>
                        @if($product->stock > 0)
                            <span class="badge bg-success px-3 py-2 fs-6"><i class="fas fa-check-circle me-1"></i> In Stock ({{ $product->stock }})</span>
                        @else
                            <span class="badge bg-danger px-3 py-2 fs-6"><i class="fas fa-times-circle me-1"></i> Out of Stock</span>
                        @endif
                    </div>

                    <div class="d-flex gap-3 align-items-stretch mb-4">
                        <form action="{{ route('cart.add') }}" method="POST" class="d-flex gap-3 align-items-stretch flex-grow-1">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="input-group" style="width: 150px;">
                                <span class="input-group-text bg-white border-0 fw-bold fs-5 shadow-sm text-muted px-3">Qty</span>
                                <input type="number" name="quantity" class="form-control border-0 text-center fw-bold fs-5 shadow-sm" value="1" min="1" max="{{ $product->stock }}">
                            </div>
                            <button type="submit" class="btn btn-gradient btn-lg px-5 shadow flex-grow-1 fw-bold fs-5 rounded-3" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                            </button>
                        </form>
                        <form action="{{ route('wishlist.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-lg px-4 shadow rounded-3 h-100 bg-white" title="Add to Wishlist">
                                <i class="fas fa-heart fs-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($relatedProducts->count() > 0)
    <div class="mt-5 pt-4 border-top border-light">
        <h3 class="fw-bold mb-4"><i class="fas fa-link text-primary me-2"></i> Related Products</h3>
        <div class="row g-4">
            @foreach($relatedProducts as $related)
            <div class="col-md-3 col-sm-6">
                <div class="card product-card h-100 position-relative border-0 shadow-sm rounded-4">
                    <a href="{{ route('product.show', $related->slug) }}" class="text-decoration-none">
                        <div class="product-img-wrapper bg-white py-4">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}">
                            @else
                                <img src="https://via.placeholder.com/300x300?text=No+Image" alt="{{ $related->name }}">
                            @endif
                        </div>
                    </a>
                    <div class="card-body px-4 pb-4">
                        <a href="{{ route('product.show', $related->slug) }}" class="text-decoration-none text-dark">
                            <h5 class="card-title fw-bold text-truncate mb-3">{{ $related->name }}</h5>
                        </a>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="fs-5 fw-bold text-primary">${{ number_format($related->price, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
