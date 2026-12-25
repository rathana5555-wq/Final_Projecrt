<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - FoodExpress')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&family=Noto+Sans+Khmer:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/foodexpress.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="fe-dashboard-wrapper">
        <!-- Desktop Sidebar -->
        <aside class="fe-sidebar p-3 d-none d-lg-flex flex-column">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2 mb-4 px-2 text-decoration-none text-dark" href="{{ route('home') }}">
                <span class="bg-orange text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="fa-solid fa-utensils fs-6"></i>
                </span>
                <span>Food<span class="text-orange">Express</span></span>
            </a>

            <div class="small text-uppercase text-muted fw-bold px-2 mb-2">
                {{ auth()->user()->isAdmin() ? 'Admin Panel' : 'Staff Panel' }}
            </div>

            <nav class="nav flex-column mb-auto">
                @if(auth()->user()->isAdmin())
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fa-solid fa-chart-line"></i> Dashboard
                    </a>
                @endif

                <a class="nav-link {{ request()->routeIs('staff.orders.*') ? 'active' : '' }}" href="{{ route('staff.orders.index') }}">
                    <i class="fa-solid fa-receipt"></i> Orders
                </a>

                <a class="nav-link {{ request()->routeIs('manage.foods.*') ? 'active' : '' }}" href="{{ route('manage.foods.index') }}">
                    <i class="fa-solid fa-bowl-food"></i> Foods
                </a>

                <a class="nav-link {{ request()->routeIs('manage.categories.*') ? 'active' : '' }}" href="{{ route('manage.categories.index') }}">
                    <i class="fa-solid fa-layer-group"></i> Categories
                </a>

                <a class="nav-link" href="{{ route('home') }}">
                    <i class="fa-solid fa-globe"></i> Customer Website
                </a>
            </nav>

            <div class="border-top pt-3 mt-3">
                <div class="d-flex align-items-center gap-2 px-2 mb-3">
                    <span class="bg-orange-soft text-orange rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="fa-solid fa-user-shield"></i>
                    </span>
                    <div class="small lh-sm">
                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                        <div class="text-muted text-uppercase">{{ auth()->user()->role }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title fw-bold" id="mobileSidebarLabel">
                    Food<span class="text-orange">Express</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column">
                <nav class="nav flex-column mb-auto">
                    @if(auth()->user()->isAdmin())
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'text-orange fw-bold' : 'text-dark' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fa-solid fa-chart-line me-2"></i> Dashboard
                        </a>
                    @endif
                    <a class="nav-link {{ request()->routeIs('staff.orders.*') ? 'text-orange fw-bold' : 'text-dark' }}" href="{{ route('staff.orders.index') }}">
                        <i class="fa-solid fa-receipt me-2"></i> Orders
                    </a>
                    <a class="nav-link {{ request()->routeIs('manage.foods.*') ? 'text-orange fw-bold' : 'text-dark' }}" href="{{ route('manage.foods.index') }}">
                        <i class="fa-solid fa-bowl-food me-2"></i> Foods
                    </a>
                    <a class="nav-link {{ request()->routeIs('manage.categories.*') ? 'text-orange fw-bold' : 'text-dark' }}" href="{{ route('manage.categories.index') }}">
                        <i class="fa-solid fa-layer-group me-2"></i> Categories
                    </a>
                    <a class="nav-link text-dark" href="{{ route('home') }}">
                        <i class="fa-solid fa-globe me-2"></i> Customer Website
                    </a>
                </nav>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="fe-dashboard-main">
            <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-orange btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h1 class="h5 fw-bold mb-0">@yield('page-title', 'Dashboard')</h1>
                </div>
                <span class="badge bg-orange-soft text-orange px-3 py-2 rounded-pill text-uppercase">
                    {{ auth()->user()->role }}
                </span>
            </header>

            <main class="p-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>
