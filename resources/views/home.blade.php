@extends('layouts.app')

@section('content')
<!-- Discount Slider Hero -->
@if($discountedProducts->count() > 0)
<div id="discountCarousel" class="carousel slide carousel-fade mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        @foreach($discountedProducts as $index => $dp)
            <button type="button" data-bs-target="#discountCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}" aria-current="{{ $index == 0 ? 'true' : 'false' }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($discountedProducts as $index => $dp)
        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}" data-bs-interval="5000">
            <div class="hero-section" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.85), rgba(13, 202, 240, 0.75)), url('{{ $dp->image ? asset('storage/' . $dp->image) : 'https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80' }}') center/cover; background-blend-mode: overlay;">
                <div class="container text-center text-white pb-5">
                    <span class="badge bg-warning text-dark px-4 py-2 rounded-pill mb-4 fw-bold fs-6 shadow slider-badge"><i class="fas fa-bolt text-danger me-1"></i> HOT DEAL - {{ $dp->discount_percent }}% OFF</span>
                    <h1 class="display-3 mb-4 fw-bolder drop-shadow slider-title">{{ $dp->name }}</h1>
                    <p class="lead mb-5 fs-4 mx-auto slider-desc" style="max-width: 600px;">Now only <strong class="text-warning fs-2 fw-bold">${{ number_format($dp->discount_price, 2) }}</strong> <span class="text-white-50 text-decoration-line-through ms-2 fs-5">${{ number_format($dp->price, 2) }}</span></p>
                    <a href="{{ route('product.show', $dp->slug) }}" class="btn btn-warning btn-lg rounded-pill px-5 py-3 shadow-lg fw-bold text-dark hover-scale slider-btn">Flash Sale <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#discountCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#discountCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
@else
<!-- Hero Section -->
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-3 mb-4 fw-bolder">The Future of Tech is Here</h1>
        <p class="lead mb-4 fs-4 text-white-50 mx-auto" style="max-width: 600px;">Discover premium gadgets and modern electronics at unbeatable prices.</p>
        <a href="{{ route('shop') }}" class="btn btn-gradient btn-lg rounded-pill px-5 py-3 shadow">Shop Now <i class="fas fa-arrow-right ms-2"></i></a>
    </div>
</div>
@endif

<!-- Categories -->
<div class="container py-5 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fas fa-layer-group text-primary me-2"></i> Shop by Category</h2>
        <a href="{{ route('shop') }}" class="text-primary text-decoration-none fw-semibold">View All <i class="fas fa-angle-right ms-1"></i></a>
    </div>
    <div class="row g-4">
        @foreach($categories as $category)
        <div class="col-md-3 col-6">
            <a href="{{ route('shop', ['category' => $category->slug]) }}" class="text-decoration-none">
                <div class="card bg-white border-0 shadow-sm text-center py-4 product-card rounded-4 h-100 d-flex flex-column justify-content-center align-items-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-bolt fs-3 text-warning"></i>
                    </div>
                    <h5 class="fw-bold text-dark m-0">{{ $category->name }}</h5>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

<!-- Latest Products -->
<div class="container py-5 mb-5 border-top">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2">
        <h2 class="fw-bold m-0"><i class="fas fa-fire text-danger me-2"></i> Trending Electronics</h2>
    </div>
    
    <div class="row g-4 mt-2">
        @foreach($products as $product)
        <div class="col-6 col-md-4 product-grid-item">
            <div class="card product-card h-100 position-relative shadow-sm border-0 rounded-3">

                @if($product->discount_percent > 0)
                    <div class="position-absolute top-0 start-0 p-2 z-1">
                        <span class="badge bg-danger rounded-pill">
                            {{ $product->discount_percent }}% OFF
                        </span>
                    </div>
                @endif

                <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                    <div class="product-img-wrapper bg-white">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <img src="https://via.placeholder.com/300x300?text=No+Image" alt="{{ $product->name }}">
                        @endif
                    </div>
                </a>

                <div class="card-body p-3 d-flex flex-column">

                    <p class="text-muted small mb-1">
                        {{ $product->category->name ?? 'General' }}
                    </p>

                    <a href="{{ route('product.show', $product->slug) }}"
                        class="text-decoration-none text-dark">
                        <h6 class="fw-bold product-card-name mb-2">
                            {{ $product->name }}
                        </h6>
                    </a>

                    <p class="product-card-description text-muted mb-2">
                        {{ \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 100) }}
                    </p>

                    <div class="mt-auto">
                        <div class="product-card-price mb-2">
                            @if($product->discount_price && $product->discount_price < $product->price)
                                <div class="fw-bold text-danger">
                                    ৳{{ number_format($product->discount_price, 2) }}
                                </div>
                                <div class="text-muted text-decoration-line-through small">
                                    ৳{{ number_format($product->price, 2) }}
                                </div>
                            @else
                                <div class="fw-bold text-success">
                                    ৳{{ number_format($product->price, 2) }}
                                </div>
                            @endif
                        </div>

                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">

                            <button type="submit"
                                class="btn btn-success w-100 rounded-pill product-add-cart"
                                {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <i class="fas fa-shopping-cart me-1"></i>
                                {{ $product->stock < 1 ? 'Out of Stock' : 'Add to Cart' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    
    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>


@endsection
