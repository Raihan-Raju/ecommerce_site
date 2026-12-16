<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Gada Electronics</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-light">

    <!-- Top Navbar -->
    <nav class="navbar navbar-dark bg-dark sticky-top p-3 shadow">
        <div class="d-flex justify-content-between col-12 container-fluid">
            <a class="navbar-brand fs-4 fw-bold" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-shield-alt text-warning"></i> Admin Panel
            </a>
            <ul class="navbar-nav px-3 d-flex flex-row gap-3">

                <li class="nav-item dropdown ms-2 me-2">

                    <a class="nav-link dropdown-toggle text-white"
                    href="#"
                    id="adminLanguageDropdown"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                        <i class="fas fa-globe"></i>
                        {{ app()->getLocale() === 'bn' ? 'বাংলা' : 'EN' }}

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 position-absolute">

                        <li>
                            <a class="dropdown-item py-2"
                            href="{{ route('lang.switch', 'en') }}">
                                English
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item py-2"
                            href="{{ route('lang.switch', 'bn') }}">
                                বাংলা
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('home') }}" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a>
                </li>
                <li class="nav-item text-nowrap">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="nav-link btn btn-link text-white m-0 p-0 px-3"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white admin-sidebar collapse pt-3">
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt fw-bold me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories') ? 'active' : '' }}" href="{{ route('admin.categories') }}">
                                <i class="fas fa-tags fw-bold me-2"></i> Categories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.products') ? 'active' : '' }}" href="{{ route('admin.products') }}">
                                <i class="fas fa-box-open fw-bold me-2"></i> Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}" href="{{ route('admin.orders') }}">
                                <i class="fas fa-shopping-bag fw-bold me-2"></i> Orders
                            </a>
                        </li>
                        
                        @if(Auth::check() && Auth::user()->hasPermission('users.view'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}"
                            href="{{ route('admin.users') }}">
                                <i class="fas fa-users fw-bold me-2"></i> User Management
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4 pb-5">
                <!-- Flash Messages -->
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

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
