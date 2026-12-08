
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
            <!-- <button class="navbar-toggler" type="button"   //08/12/2026
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>
            </button> -->
            <button class="navbar-toggler border-0 shadow-none" type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileMenuDrawer"
                aria-controls="mobileMenuDrawer"
                aria-label="Open Menu">

                <i class="fas fa-bars fs-3 text-white"></i>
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
     
     <!-- Mobile Slide-in Menu -->
    <div class="offcanvas offcanvas-start mobile-menu-drawer"
        tabindex="-1"
        id="mobileMenuDrawer"
        aria-labelledby="mobileMenuLabel">

        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="mobileMenuLabel">
                <i class="fas fa-bolt me-2"></i> Gada Electronics
            </h5>

            <button type="button" class="btn-close"
                data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>

        <div class="offcanvas-body">

            <div class="mobile-menu-links">

                <a href="{{ route('home') }}" class="mobile-menu-link">
                    <i class="fas fa-home"></i> Home
                </a>

                <a href="{{ route('shop') }}" class="mobile-menu-link">
                    <i class="fas fa-store"></i> Shop
                </a>

                <a href="{{ route('cart.index') }}" class="mobile-menu-link">
                    <i class="fas fa-shopping-cart"></i> Cart
                    <span class="badge bg-danger ms-auto">{{ $cartCount }}</span>
                </a>

                <a href="{{ route('wishlist.index') }}" class="mobile-menu-link">
                    <i class="fas fa-heart"></i> Wishlist
                </a>

                <a href="{{ route('help') }}" class="mobile-menu-link">
                    <i class="fas fa-headset"></i> Help Center
                </a>

                <a href="{{ route('orders.track') }}" class="mobile-menu-link">
                    <i class="fas fa-shipping-fast"></i> Track Your Order
                </a>

                <button type="button" id="mobileLocationBtn"
                    class="mobile-menu-link w-100 border-0 bg-transparent text-start">

                    <i class="fas fa-map-marker-alt"></i>
                    <span id="mobileLocationDisplay">Set Location</span>
                </button>

                <hr>

                @guest
                    <a href="{{ route('login') }}" class="mobile-menu-link">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>

                    <a href="{{ route('register') }}" class="mobile-menu-link">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                @else

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="mobile-menu-link">
                            <i class="fas fa-user-shield"></i> Admin Panel
                        </a>
                    @endif

                    <a href="{{ route('orders.index') }}" class="mobile-menu-link">
                        <i class="fas fa-box"></i> My Orders
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                            class="mobile-menu-link w-100 border-0 bg-transparent text-start text-danger">

                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @endguest

            </div>
        </div>
    </div>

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
        document.addEventListener('DOMContentLoaded', function () {

            const buttons = [
                {
                    button: document.getElementById('navLocationBtn'),
                    display: document.getElementById('navLocationDisplay')
                },
                {
                    button: document.getElementById('mobileLocationBtn'),
                    display: document.getElementById('mobileLocationDisplay')
                }
            ].filter(item => item.button && item.display);

            function updateLocationText(text) {
                buttons.forEach(item => {
                    item.display.innerText = text;
                });
            }

            function updateIcons(className) {
                buttons.forEach(item => {
                    const icon = item.button.querySelector('i');
                    if (icon) icon.className = className;
                });
            }

            buttons.forEach(item => {

                item.button.addEventListener('click', function () {

                    if (!navigator.geolocation) {
                        updateLocationText('Not supported');
                        return;
                    }

                    updateLocationText('Locating...');
                    updateIcons('fas fa-spinner fa-spin me-1');

                    buttons.forEach(item => item.button.disabled = true);

                    navigator.geolocation.getCurrentPosition(
                        async function (position) {

                            const latitude = position.coords.latitude;
                            const longitude = position.coords.longitude;

                            const mapIframe = document.getElementById('mapIframe');

                            mapIframe.src =
                                `https://maps.google.com/maps?q=${latitude},${longitude}&z=15&output=embed`;

                            const mapModal = new bootstrap.Modal(
                                document.getElementById('locationMapModal')
                            );

                            mapModal.show();

                            const addressText =
                                document.getElementById('mapAddressText');

                            addressText.innerHTML =
                                '<i class="fas fa-spinner fa-spin me-1"></i> Loading address details...';

                            try {
                                const response = await fetch(
                                    `https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`
                                );

                                if (!response.ok) {
                                    throw new Error('Address request failed');
                                }

                                const data = await response.json();

                                const address = data.address || {};

                                const city = address.city ||
                                    address.town ||
                                    address.village ||
                                    address.county;

                                if (city) {
                                    updateLocationText(city);
                                } else if (data.display_name) {
                                    updateLocationText(
                                        data.display_name.split(',')[0]
                                    );
                                } else {
                                    updateLocationText('Unknown');
                                }

                                updateIcons(
                                    'fas fa-map-marker-alt text-success me-1'
                                );

                                addressText.textContent =
                                    data.display_name || 'Address details unavailable.';

                            } catch (error) {

                                updateLocationText('Unknown');
                                updateIcons(
                                    'fas fa-exclamation-triangle text-warning me-1'
                                );

                                addressText.textContent =
                                    'Address details could not be loaded.';

                            } finally {
                                buttons.forEach(item => item.button.disabled = false);
                            }
                        },

                        function () {

                            updateLocationText('Location Denied');
                            updateIcons(
                                'fas fa-times text-danger me-1'
                            );

                            buttons.forEach(item => item.button.disabled = false);
                        }
                    );
                });
            });
        });
    </script>


</body>
</html>
