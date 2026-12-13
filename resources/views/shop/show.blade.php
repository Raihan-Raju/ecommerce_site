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
            
            @php
                $galleryImages = collect([$product->image])
                    ->merge($product->gallery_images ?? [])
                    ->filter()
                    ->unique()
                    ->values();
            @endphp

            <div class="col-12 col-lg-6 bg-white p-3 p-md-4 p-lg-5 border-end">
                <div class="product-gallery">

                    <div class="product-main-image-wrapper">
                        @if($galleryImages->isNotEmpty())
                            <img
                                id="productMainImage"
                                src="{{ asset('storage/' . $galleryImages->first()) }}"
                                alt="{{ $product->name }}"
                                class="product-main-image"
                                onclick="openProductZoom()"
                            >
                        @else
                            <img
                                id="productMainImage"
                                src="https://via.placeholder.com/500x500?text=No+Image"
                                alt="{{ $product->name }}"
                                class="product-main-image"
                            >
                        @endif

                        @if($galleryImages->isNotEmpty())
                            <button type="button" class="product-zoom-trigger"
                                onclick="openProductZoom()" title="Zoom Image">
                                <i class="fas fa-search-plus"></i>
                            </button>
                        @endif
                    </div>

                    @if($galleryImages->count() > 1)
                        <div class="product-thumbnail-list">
                            @foreach($galleryImages as $image)
                                <button type="button"
                                    class="product-thumbnail {{ $loop->first ? 'active' : '' }}"
                                    onclick="changeProductImage(this, '{{ asset('storage/' . $image) }}')">
                                    <img src="{{ asset('storage/' . $image) }}"
                                        alt="{{ $product->name }} thumbnail">
                                </button>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>

            
            <div class="col-12 col-lg-6 p-3 p-md-4 p-lg-5 bg-light d-flex flex-column justify-content-center">
                <div class="w-100">

                    <span class="badge bg-primary px-3 py-2 rounded-pill mb-3">
                        {{ $product->category->name }}
                    </span>

                    <h1 class="fw-bold mb-3 product-detail-title">
                        {{ $product->name }}
                    </h1>

                    <div class="product-detail-price mb-4">
                        @if($product->discount_price)
                            <span class="text-primary fw-bold fs-2">
                                ৳{{ number_format($product->discount_price, 2) }}
                            </span>
                            <span class="text-muted text-decoration-line-through fs-5 ms-2">
                                ৳{{ number_format($product->price, 2) }}
                            </span>
                            <span class="badge bg-danger ms-2">
                                {{ round((($product->price - $product->discount_price) / $product->price) * 100) }}% OFF
                            </span>
                        @else
                            <span class="text-primary fw-bold fs-2">
                                ৳{{ number_format($product->price, 2) }}
                            </span>
                        @endif
                    </div>

                    <div class="d-flex align-items-center gap-2 mb-4">
                        <span class="fw-semibold">Availability:</span>

                        @if($product->stock > 0)
                            <span class="badge bg-success px-3 py-2">
                                <i class="fas fa-check-circle me-1"></i>
                                In Stock ({{ $product->stock }})
                            </span>
                        @else
                            <span class="badge bg-danger px-3 py-2">
                                Out of Stock
                            </span>
                        @endif
                    </div>

                    <div class="border-top pt-4">
                        <div class="d-flex flex-wrap align-items-center gap-3">

                            <form action="{{ route('cart.add') }}" method="POST"
                                class="product-detail-cart-form flex-grow-1">
                                @csrf

                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <label class="fw-semibold mb-2 d-block">Quantity</label>

                                <div class="d-flex flex-wrap gap-2">
                                    <div class="product-quantity-control">
                                        <button type="button"
                                            onclick="changeProductQuantity(-1)"
                                            aria-label="Decrease quantity">
                                            <i class="fas fa-minus"></i>
                                        </button>

                                        <input type="number" name="quantity"
                                            id="productQuantity"
                                            value="1" min="1"
                                            max="{{ max(1, $product->stock) }}"
                                            {{ $product->stock < 1 ? 'disabled' : '' }}
                                            required>

                                        <button type="button"
                                            onclick="changeProductQuantity(1)"
                                            aria-label="Increase quantity">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>

                                    <button type="submit"
                                        class="btn btn-gradient btn-lg flex-grow-1"
                                        {{ $product->stock < 1 ? 'disabled' : '' }}>
                                        <i class="fas fa-shopping-cart me-2"></i>
                                        Add to Cart
                                    </button>
                                </div>
                            </form>

                            <form action="{{ route('wishlist.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="btn btn-outline-danger btn-lg product-wishlist-btn"
                                    title="Add to Wishlist">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
    <!-- Description and Video Section --> 
    @php
        $youtubeVideoId = null;

        if (!empty($product->youtube_url)) {
            preg_match(
                '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/',
                $product->youtube_url,
                $youtubeMatch
            );

            $youtubeVideoId = $youtubeMatch[1] ?? null;
        }
    @endphp

    {{-- Product Description and Video Section --}}
    <section class="product-description-section mt-5">

        <div class="product-description-box">
            <h3 class="fw-bold mb-3">
                <i class="fas fa-align-left text-primary me-2"></i>
                Product Description
            </h3>

            <div class="product-description-content">
                {!! $safeDescription !!}
            </div>
        </div>

        @if($youtubeVideoId)
            <div class="product-video-box">
                <h4 class="fw-bold mb-3">
                    <i class="fab fa-youtube text-danger me-2"></i>
                    Product Video
                </h4>

                <div class="product-video-wrapper">
                    <iframe
                        src="https://www.youtube-nocookie.com/embed/{{ $youtubeVideoId }}?autoplay=1&mute=1&playsinline=1&rel=0"
                        title="{{ $product->name }} Video"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        @endif

    </section>
     <!-- Description and Video Section --> 

    
    @if($relatedProducts->count() > 0)
        <section class="related-products-section mt-5 pt-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1">
                        <i class="fas fa-link text-primary me-2"></i>
                        Related Products
                    </h3>
                    <p class="text-muted mb-0 small">
                        You may also like these products
                    </p>
                </div>
            </div>

            <div class="row g-4">

                @foreach($relatedProducts as $related)

                    <div class="col-6 col-md-4 col-lg-3">

                        <div class="card product-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">

                            <a href="{{ route('product.show', $related->slug) }}"
                                class="text-decoration-none">

                                <div class="product-img-wrapper bg-white p-3"
                                    style="height: 220px; display:flex; align-items:center; justify-content:center;">

                                    @if($related->image)
                                        <img
                                            src="{{ asset('storage/' . $related->image) }}"
                                            alt="{{ $related->name }}"
                                            loading="lazy"
                                            style="max-width:100%; max-height:100%; object-fit:contain;">
                                    @else
                                        <img
                                            src="https://via.placeholder.com/300x300?text=No+Image"
                                            alt="{{ $related->name }}"
                                            style="max-width:100%; max-height:100%; object-fit:contain;">
                                    @endif

                                </div>

                            </a>

                            <div class="card-body p-3 d-flex flex-column">

                                <a href="{{ route('product.show', $related->slug) }}"
                                    class="text-decoration-none text-dark">

                                    <h6 class="fw-bold mb-3"
                                        style="min-height:42px;">
                                        {{ $related->name }}
                                    </h6>

                                </a>

                                <div class="mt-auto">

                                    <div class="d-flex align-items-center flex-wrap gap-2">

                                        @if($related->discount_price && $related->discount_price < $related->price)

                                            <span class="fw-bold text-primary fs-5">
                                                ${{ number_format($related->discount_price, 2) }}
                                            </span>

                                            <del class="text-muted small">
                                                ${{ number_format($related->price, 2) }}
                                            </del>

                                        @else

                                            <span class="fw-bold text-primary fs-5">
                                                ${{ number_format($related->price, 2) }}
                                            </span>

                                        @endif

                                    </div>

                                    <a href="{{ route('product.show', $related->slug) }}"
                                        class="btn btn-outline-primary btn-sm w-100 rounded-pill mt-3">

                                        View Product
                                        <i class="fas fa-arrow-right ms-1"></i>

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>
    @endif

</div>

{{-- Product Image Zoom Modal --}}
<div id="productZoomModal" class="product-zoom-modal"
    onclick="closeProductZoomOutside(event)">

    <button type="button" class="product-zoom-close"
        onclick="closeProductZoom()" aria-label="Close">
        <i class="fas fa-times"></i>
    </button>

    <div class="product-zoom-toolbar">
        <button type="button" onclick="zoomProductImage(1.2)">
            <i class="fas fa-plus"></i>
        </button>
        <button type="button" onclick="zoomProductImage(0.8)">
            <i class="fas fa-minus"></i>
        </button>
        <button type="button" onclick="toggleProductFullscreen()">
            <i class="fas fa-expand"></i>
        </button>
    </div>

    <div class="product-zoom-image-container">
        <img id="productZoomImage" src="" alt="{{ $product->name }}">
    </div>
</div>

<script>
    let productZoomLevel = 1;

    function changeProductImage(button, imageUrl) {
        const mainImage = document.getElementById('productMainImage');

        mainImage.src = imageUrl;

        document.querySelectorAll('.product-thumbnail').forEach(item => {
            item.classList.remove('active');
        });

        button.classList.add('active');
    }
    
    function changeProductQuantity(amount)
    {
        const quantityInput = document.getElementById('productQuantity');

        if (!quantityInput || quantityInput.disabled) return;

        const minimum = parseInt(quantityInput.min) || 1;
        const maximum = parseInt(quantityInput.max) || 1;
        let quantity = parseInt(quantityInput.value) || minimum;

        quantity += amount;
        quantity = Math.max(minimum, Math.min(maximum, quantity));

        quantityInput.value = quantity;
    }

    function openProductZoom() {
        const mainImage = document.getElementById('productMainImage');
        const modal = document.getElementById('productZoomModal');
        const zoomImage = document.getElementById('productZoomImage');

        zoomImage.src = mainImage.src;
        productZoomLevel = 1;
        zoomImage.style.transform = 'scale(1)';

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeProductZoom() {
        document.getElementById('productZoomModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    function closeProductZoomOutside(event) {
        if (event.target.id === 'productZoomModal') {
            closeProductZoom();
        }
    }

    function zoomProductImage(amount) {
        const zoomImage = document.getElementById('productZoomImage');

        productZoomLevel = Math.min(4, Math.max(1, productZoomLevel * amount));
        zoomImage.style.transform = `scale(${productZoomLevel})`;
    }

    function toggleProductFullscreen() {
        const modal = document.getElementById('productZoomModal');

        if (!document.fullscreenElement) {
            modal.requestFullscreen?.();
        } else {
            document.exitFullscreen?.();
        }
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeProductZoom();
        }
    });
</script>

@endsection
