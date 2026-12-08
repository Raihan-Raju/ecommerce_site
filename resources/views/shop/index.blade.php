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
