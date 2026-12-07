
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gada Electronics - Premium Electronics</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    @php
        $cartCount = Auth::check()
            ? \App\Models\Cart::where('user_id', Auth::id())->sum('quantity')
            : collect(session('cart', []))->sum();
    @endphp

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">

            <!-- Brand -->
            <a class="navbar-brand fs-4 fw-bold" href="{{ route('home') }}">
                <i class="fas fa-bolt text-warning"></i> Gada Electronics
            </a>

            <!-- Mobile Cart Icon: Hamburger-এর বাম পাশে -->
            <a href="{{ route('cart.index') }}"
                class="nav-link position-relative d-lg-none ms-auto me-3 text-white"
                title="Shopping Cart">

                <i class="fas fa-shopping-cart fs-4"></i>

                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    {{ $cartCount }}
                </span>
            </a>

            <!-- Mobile Menu Button -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shop') }}">Shop</a>
                    </li>

                    <li class="nav-item d-flex align-items-center ms-lg-3 mt-2 mt-lg-0">

                        <button type="button" id="navLocationBtn"
                            class="btn btn-sm btn-outline-light rounded-pill px-3"
                            style="border-width: 2px;">

                            <i class="fas fa-location-arrow me-1"></i>
                            <span id="navLocationDisplay">Set Location</span>
                        </button>

                        <a href="{{ route('wishlist.index') }}"
                            class="btn btn-sm btn-outline-danger rounded-pill px-3 ms-2 text-white"
                            style="border-width: 2px;"
                            title="Wishlist">

                            <i class="fas fa-heart"></i>
                        </a>

                        <a href="{{ route('help') }}"
                            class="btn btn-sm btn-outline-info rounded-pill px-3 ms-2 text-white"
                            style="border-width: 2px;"
                            title="Help Center">

                            <i class="fas fa-question-circle me-1"></i> Help Center
                        </a>

                        <a href="{{ route('orders.track') }}"
                            class="btn btn-sm btn-outline-warning rounded-pill px-3 ms-2 text-white"
                            style="border-width: 2px;"
                            title="Track Your Order">

                            <i class="fas fa-shipping-fast me-1"></i> Track Your Order
                        </a>

                    </li>
                </ul>

                <ul class="navbar-nav align-items-center">

                    <!-- Desktop Cart Icon -->
                    <li class="nav-item ms-2 me-2 d-none d-lg-block">

                        <a class="nav-link position-relative d-inline-flex align-items-center"
                            href="{{ route('cart.index') }}"
                            title="Shopping Cart">

                            <i class="fas fa-shopping-cart fs-5"></i>
                            <span class="ms-2">Cart</span>

                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $cartCount }}
                            </span>

                        </a>
                    </li>

                    <!-- Language Switcher -->
                    <li class="nav-item dropdown ms-2 me-2">

                        <a class="nav-link dropdown-toggle" href="#"
                            id="languageDropdown"
                            role="button"
                            data-bs-toggle="dropdown">

                            <i class="fas fa-globe"></i>
                            {{ strtoupper(app()->getLocale()) }}

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                            <li>
                                <a class="dropdown-item py-2" href="{{ route('lang.switch', 'en') }}">
                                    English
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item py-2" href="{{ route('lang.switch', 'es') }}">
                                    Español
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item py-2" href="{{ route('lang.switch', 'fr') }}">
                                    Français
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item py-2" href="{{ route('lang.switch', 'hi') }}">
                                    हिन्दी
                                </a>
                            </li>

                        </ul>
                    </li>

                    @guest

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link btn btn-warning text-dark px-3 rounded-pill ms-2 fw-bold"
                                href="{{ route('register') }}">
                                Register
                            </a>
                        </li>

                    @else

                        @if(Auth::user()->role === 'admin')

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    Admin Panel
                                </a>
                            </li>

                        @endif

                        <!-- User Dropdown -->
                        <li class="nav-item dropdown ms-2">

                            <a class="nav-link dropdown-toggle"
                                href="#"
                                id="userDropdown"
                                role="button"
                                data-bs-toggle="dropdown">

                                <i class="fas fa-user-circle"></i>
                                {{ Auth::user()->name }}

                            </a>

                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('orders.index') }}">
                                        <i class="fas fa-box me-2"></i> My Orders
                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf

                                        <button type="submit" class="dropdown-item py-2 text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>

                            </ul>
                        </li>

                    @endguest

                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container mt-3">

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

        @endif

    </div>

    <!-- Main Content -->
    <main class="min-vh-100">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-5 mt-5">

        <div class="container">

            <div class="row">

                <div class="col-md-4 mb-4">

                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-bolt text-warning"></i> Gada Electronics
                    </h5>

                    <p class="text-white-50">
                        Premium electronics and gadgets at the best prices.
                        Experience the future of technology.
                    </p>

                </div>

                <div class="col-md-4 mb-4">

                    <h5 class="fw-bold mb-3">Quick Links</h5>

                    <ul class="list-unstyled">

                        <li>
                            <a href="{{ route('home') }}">
                                <i class="fas fa-angle-right me-2"></i>Home
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('shop') }}">
                                <i class="fas fa-angle-right me-2"></i>Shop
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('cart.index') }}">
                                <i class="fas fa-angle-right me-2"></i>Cart
                            </a>
                        </li>

                    </ul>

                </div>

                <div class="col-md-4 mb-4">

                    <h5 class="fw-bold mb-3">Connect With Us</h5>

                    <div class="d-flex gap-3 fs-4">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>

                </div>

            </div>

            <div class="text-center text-white-50 mt-4 border-top border-secondary pt-3">
                &copy; {{ date('Y') }} Gada Electronics. All rights reserved.
            </div>

        </div>
    </footer>

    <!-- Map Modal -->
    <div class="modal fade" id="locationMapModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content border-0 rounded-4 shadow-lg">

                <div class="modal-header border-bottom-0 pb-0">

                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                        Your Current Location
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                    </button>

                </div>

                <div class="modal-body p-4 text-center">

                    <div class="ratio ratio-16x9 rounded overflow-hidden shadow-sm bg-light mb-3">

                        <iframe id="mapIframe"
                            src=""
                            width="100%"
                            height="100%"
                            frameborder="0"
                            style="border:0;"
                            allowfullscreen=""
                            aria-hidden="false"
                            tabindex="0">
                        </iframe>

                    </div>

                    <p id="mapAddressText" class="mb-0 text-muted fw-semibold">
                        Loading address details...
                    </p>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Global Location Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const locBtn = document.getElementById('navLocationBtn');

            if(locBtn) {

                locBtn.addEventListener('click', function() {

                    const display = document.getElementById('navLocationDisplay');
                    const icon = this.querySelector('i');

                    if (!navigator.geolocation) {
                        display.innerText = 'Not supported';
                        return;
                    }

                    display.innerText = 'Locating...';
                    icon.className = 'fas fa-spinner fa-spin ms-1 me-1';
                    this.disabled = true;

                    navigator.geolocation.getCurrentPosition((position) => {

                        const latitude = position.coords.latitude;
                        const longitude = position.coords.longitude;

                        // Show the map in modal
                        const mapIframe = document.getElementById('mapIframe');

                        mapIframe.src = `https://maps.google.com/maps?q=${latitude},${longitude}&z=15&output=embed`;

                        const mapModal = new bootstrap.Modal(
                            document.getElementById('locationMapModal')
                        );

                        mapModal.show();

                        // Reset text
                        document.getElementById('mapAddressText').innerHTML =
                            '<i class="fas fa-spinner fa-spin me-1"></i> Loading address details...';

                        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`)

                            .then(response => response.json())

                            .then(data => {

                                const city = data.address.city ||
                                    data.address.town ||
                                    data.address.village ||
                                    data.address.county;

                                const fullAddress = data.display_name;

                                if(city) {
                                    display.innerText = city;
                                } else if (data.display_name) {
                                    display.innerText = data.display_name.split(',')[0];
                                } else {
                                    throw new Error('Not found');
                                }

                                icon.className = 'fas fa-map-marker-alt text-warning me-1';

                                // Update modal text
                                document.getElementById('mapAddressText').innerHTML =
                                    `<i class="fas fa-check-circle text-success me-1"></i> ${fullAddress}`;

                            })

                            .catch(err => {

                                display.innerText = 'Unknown';
                                icon.className = 'fas fa-exclamation-triangle me-1';

                                document.getElementById('mapAddressText').innerHTML =
                                    'Address details could not be loaded.';

                            })

                            .finally(() => {
                                this.disabled = false;
                            });

                    }, (error) => {

                        display.innerText = 'Location Denied';
                        icon.className = 'fas fa-times text-danger me-1';
                        this.disabled = false;

                    });

                });
            }
        });
    </script>

</body>
</html>
