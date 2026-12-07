@extends('layouts.app')

@section('content')
<div class="container py-5 mt-3">
    <h2 class="fw-bold mb-4"><i class="fas fa-credit-card text-primary me-2"></i> Secure Checkout</h2>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4 pb-3 border-bottom"><i class="fas fa-map-marker-alt text-muted me-2"></i> Billing & Shipping Details</h4>
                    
                    <form action="{{ route('order.place') }}" method="POST" id="checkout-form">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label text-muted fw-semibold">Full Name</label>
                                <input type="text" class="form-control form-control-lg bg-light border-0 shadow-sm" value="{{ Auth::user()->name }}" readonly>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label text-muted fw-semibold">Email Address</label>
                                <input type="email" class="form-control form-control-lg bg-light border-0 shadow-sm" value="{{ Auth::user()->email }}" readonly>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label text-dark fw-bold">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control form-control-lg border ps-3 shadow-sm @error('phone') is-invalid @enderror" placeholder="e.g. +1 234 567 890" required value="{{ old('phone') }}">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label text-dark fw-bold d-flex justify-content-between align-items-center">
                                    <span>Complete Delivery Address <span class="text-danger">*</span></span>
                                    <button type="button" id="getLocationBtn" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm border-2">
                                        <i class="fas fa-location-arrow me-1"></i> Use My Location
                                    </button>
                                </label>
                                <textarea name="address" id="addressField" class="form-control border shadow-sm @error('address') is-invalid @enderror" rows="4" placeholder="Street, City, State, ZIP Code" required style="resize: none;">{{ old('address') }}</textarea>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div id="locationStatus" class="form-text text-muted mt-1" style="display: none;"></div>
                            </div>
                        </div>

                        <script>
                            document.getElementById('getLocationBtn').addEventListener('click', function() {
                                const status = document.getElementById('locationStatus');
                                const addressField = document.getElementById('addressField');
                                
                                if (!navigator.geolocation) {
                                    status.style.display = 'block';
                                    status.className = 'form-text text-danger mt-1';
                                    status.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Geolocation is not supported by your browser';
                                    return;
                                }

                                status.style.display = 'block';
                                status.className = 'form-text text-primary mt-1';
                                status.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Locating you...';
                                
                                // Disable button while fetching
                                this.disabled = true;

                                navigator.geolocation.getCurrentPosition((position) => {
                                    const latitude = position.coords.latitude;
                                    const longitude = position.coords.longitude;
                                    
                                    // Reverse Geocoding via Nominatim API (OpenStreetMap)
                                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`)
                                        .then(response => response.json())
                                        .then(data => {
                                            if(data.display_name) {
                                                addressField.value = data.display_name;
                                                status.className = 'form-text text-success mt-1';
                                                status.innerHTML = '<i class="fas fa-check-circle"></i> Location successfully retrieved!';
                                            } else {
                                                throw new Error('No address found');
                                            }
                                        })
                                        .catch(err => {
                                            // Fallback to coordinates
                                            addressField.value = `Latitude: ${latitude}, Longitude: ${longitude}`;
                                            status.className = 'form-text text-warning mt-1';
                                            status.innerHTML = '<i class="fas fa-exclamation-circle"></i> Inserted coordinates (Address lookup failed)';
                                        })
                                        .finally(() => {
                                            this.disabled = false;
                                        });

                                }, (error) => {
                                    status.className = 'form-text text-danger mt-1';
                                    status.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Unable to retrieve your location';
                                    this.disabled = false;
                                });
                            });
                        </script>

                        <div class="alert alert-info border-0 bg-light shadow-sm d-flex align-items-center mt-5 rounded-4 p-4">
                            <i class="fas fa-info-circle fs-2 text-primary me-4"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Cash on Delivery (COD)</h6>
                                <p class="mb-0 text-muted small">This is a demo store. Orders are simulated and payment is Cash on Delivery. No credit card required.</p>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gradient w-100 btn-lg rounded-3 fw-bold shadow mt-4 py-3">
                            <i class="fas fa-check-circle me-2"></i> Confirm & Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 position-sticky" style="top: 100px;">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4 pb-3 border-bottom"><i class="fas fa-box-open text-muted me-2"></i> Order Items</h4>
                    
                    <div class="checkout-items mb-4 pe-2" style="max-height: 400px; overflow-y: auto;">
                        @php $total = 0; @endphp
                        @foreach($cartItems as $item)
                            @php $subtotal = $item->product->price * $item->quantity; $total += $subtotal; @endphp
                            <div class="d-flex mb-3 align-items-center bg-light p-2 rounded-3">
                                <div class="bg-white rounded p-1 me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" class="img-fluid object-fit-contain h-100">
                                    @else
                                        <img src="https://via.placeholder.com/60?text=No+Img" class="img-fluid">
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold text-truncate" style="max-width: 150px;">{{ $item->product->name }}</h6>
                                    <small class="text-muted fw-semibold">Qty: {{ $item->quantity }} <span class="mx-1">×</span> ${{ number_format($item->product->price, 2) }}</small>
                                </div>
                                <div class="fw-bold text-dark fs-6 ms-2">
                                    ${{ number_format($subtotal, 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="border-top pt-4">
                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Subtotal</span>
                            <span class="fw-semibold text-dark">${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4 pb-4 border-bottom text-muted">
                            <span>Shipping</span>
                            <span class="fw-bold text-success">FREE</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 shadow-sm">
                            <span class="fw-bold fs-5 text-dark">Total to Pay</span>
                            <span class="fw-bold fs-2 text-primary">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
