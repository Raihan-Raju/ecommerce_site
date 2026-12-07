@extends('layouts.app')

@section('content')
<div class="container py-5 mt-3">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Categories</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <a href="{{ route('shop') }}" class="text-decoration-none {{ !request('category') ? 'text-primary fw-bold' : 'text-muted' }}"><i class="fas fa-angle-right me-2"></i> All Categories</a>
                        </li>
                        @foreach($categories as $category)
                        <li class="mb-2">
                            <a href="{{ route('shop', array_merge(request()->all(), ['category' => $category->slug])) }}" class="text-decoration-none {{ request('category') == $category->slug ? 'text-primary fw-bold' : 'text-muted' }}"><i class="fas fa-angle-right me-2"></i> {{ $category->name }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Product Grid -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h4 class="fw-bold m-0 text-dark ds-flex align-items-center">Shop Products</h4>
                <div class="d-flex gap-3">
                    <form action="{{ route('shop') }}" method="GET" class="d-flex">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <input type="text" name="search" class="form-control rounded-start-pill bg-white shadow-sm border-0 px-4" placeholder="Search..." value="{{ request('search') }}">
                        <button class="btn btn-primary rounded-end-pill px-4 shadow-sm" type="submit"><i class="fas fa-search"></i></button>
                    </form>
                    
                    <form action="{{ route('shop') }}" method="GET">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        <select name="sort" class="form-select bg-white shadow-sm border-0 rounded-pill px-4" onchange="this.form.submit()">
                            <option value="">Sort By</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </form>
                </div>
            </div>

            <div class="row g-4 mb-5">
                @forelse($products as $product)
                <div class="col-md-4 col-sm-6">
                    <div class="card product-card h-100 position-relative shadow-sm border-0 rounded-4">
                        @if($product->discount_percent > 0)
                        <div class="position-absolute top-0 start-0 p-3 z-1">
                            <span class="badge bg-danger text-white px-2 py-1 rounded-pill fw-bold shadow-sm"><i class="fas fa-tag"></i> {{ $product->discount_percent }}% OFF</span>
                        </div>
                        @endif
                        <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                            <div class="product-img-wrapper bg-white py-4 rounded-top-4">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <img src="https://via.placeholder.com/300x300?text=No+Image" alt="{{ $product->name }}">
                                @endif
                            </div>
                        </a>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted small mb-1 fw-semibold text-uppercase">{{ $product->category->name }}</p>
                            <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none text-dark">
                                <h5 class="card-title fw-bold text-truncate mb-3">{{ $product->name }}</h5>
                            </a>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    @if($product->discount_price)
                                        <span class="fs-5 fw-bold text-danger">${{ number_format($product->discount_price, 2) }}</span>
                                        <div class="text-muted text-decoration-line-through small" style="line-height:1;">${{ number_format($product->price, 2) }}</div>
                                    @else
                                        <span class="fs-5 fw-bold text-primary">${{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
                                <div class="d-flex gap-2">
                                    <form action="{{ route('wishlist.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger rounded-circle shadow-sm" style="width: 42px; height: 42px;" title="Add to Wishlist">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-light rounded-circle shadow-sm hover-primary-bg" style="width: 42px; height: 42px;" {{ $product->stock < 1 ? 'disabled' : '' }} title="Add to Cart">
                                            <i class="fas fa-cart-plus text-primary"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <div class="bg-white p-5 rounded-4 shadow-sm d-inline-block mt-4">
                        <i class="fas fa-box-open fs-1 text-muted mb-3 d-block"></i>
                        <h4 class="fw-bold">No products found.</h4>
                        <p class="text-muted mb-0">Try adjusting your filters or search query.</p>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
