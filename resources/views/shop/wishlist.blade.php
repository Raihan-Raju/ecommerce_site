@extends('layouts.app')

@section('content')
<div class="container py-5 mt-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="fas fa-heart text-danger"></i> My Wishlist</h2>
    </div>

    @if($wishlists->isEmpty())
        <div class="text-center py-5 bg-white rounded-4 shadow-sm border">
            <i class="fas fa-heart-broken fa-4x text-muted mb-4"></i>
            <h3 class="fw-bold">Your wishlist is empty</h3>
            <p class="text-muted">Explore our shop and save your favorite items here!</p>
            <a href="{{ route('shop') }}" class="btn btn-warning rounded-pill px-4 mt-3 fw-bold">Browse Products</a>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            @foreach($wishlists as $wishlist)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card position-relative">
                        <!-- Remove from wishlist form -->
                        <form action="{{ route('wishlist.remove', $wishlist->id) }}" method="POST" class="position-absolute top-0 end-0 m-3 z-3">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" title="Remove from wishlist">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>

                        @if($wishlist->product->image)
                            <img src="{{ Storage::url($wishlist->product->image) }}" class="card-img-top product-image" alt="{{ $wishlist->product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light text-center py-5" style="height: 200px;">
                                <i class="fas fa-image fa-4x text-muted opacity-25"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column p-4">
                            <span class="badge bg-light text-dark mb-2 align-self-start">{{ $wishlist->product->category->name }}</span>
                            <h5 class="card-title fw-bold mb-1">
                                <a href="{{ route('product.show', $wishlist->product->slug) }}" class="text-decoration-none text-dark stretched-link">
                                    {{ $wishlist->product->name }}
                                </a>
                            </h5>
                            
                            <div class="mt-auto d-flex justify-content-between align-items-center pt-3">
                                <div class="price-wrap">
                                    @if($wishlist->product->discount_price)
                                        <span class="fs-5 fw-bold text-danger">${{ number_format($wishlist->product->discount_price, 2) }}</span>
                                        <small class="text-muted text-decoration-line-through">${{ number_format($wishlist->product->price, 2) }}</small>
                                    @else
                                        <span class="fs-5 fw-bold">${{ number_format($wishlist->product->price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
}
</style>
@endsection
