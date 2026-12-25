<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FoodExpress - Fresh Food Delivered Fast')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&family=Noto+Sans+Khmer:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/foodexpress.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg fe-navbar sticky-top py-2">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="bg-orange text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="fa-solid fa-utensils fs-6"></i>
                </span>
                <span>Food<span class="text-orange">Express</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'text-orange fw-semibold' : '' }}" href="{{ route('home') }}">
                            <i class="fa-solid fa-house me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#restaurants">
                            <i class="fa-solid fa-store me-1"></i> Restaurants
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('menu.*') ? 'text-orange fw-semibold' : '' }}" href="{{ route('menu.index') }}">
                            <i class="fa-solid fa-burger me-1"></i> Menu
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('orders.*') ? 'text-orange fw-semibold' : '' }}" href="{{ route('orders.index') }}">
                                <i class="fa-solid fa-receipt me-1"></i> My Orders
                            </a>
                        </li>
                    @endauth
                </ul>

                <form class="d-flex me-lg-3 my-2 my-lg-0" action="{{ route('menu.index') }}" method="GET">
                    <div class="input-group input-group-sm">
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control rounded-start-pill border-end-0" placeholder="Search food...">
                        <button class="btn btn-orange rounded-end-pill px-3" type="submit" aria-label="Search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>

                <ul class="navbar-nav align-items-lg-center gap-2">
                    <li class="nav-item">
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-orange btn-sm position-relative px-3">
                            <i class="fa-solid fa-cart-shopping me-1"></i> Cart
                            <span class="badge bg-orange text-white rounded-pill ms-1" id="navbar-cart-count">{{ $cartCount ?? 0 }}</span>
                        </a>
                    </li>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="btn btn-sm btn-dark rounded-3 px-3" href="{{ route('admin.dashboard') }}">
                                    <i class="fa-solid fa-gauge-high me-1"></i> Admin
                                </a>
                            </li>
                        @elseif(auth()->user()->isStaff())
                            <li class="nav-item">
                                <a class="btn btn-sm btn-dark rounded-3 px-3" href="{{ route('staff.orders.index') }}">
                                    <i class="fa-solid fa-kitchen-set me-1"></i> Staff Panel
                                </a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-semibold d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="bg-orange-soft text-orange rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                <span>{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                <li>
                                    <span class="dropdown-item-text small text-muted">
                                        Role: <strong class="text-uppercase text-orange">{{ auth()->user()->role }}</strong>
                                    </span>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="fa-solid fa-clock-rotate-left me-2 text-orange"></i>Order History</a></li>
                                @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                                    <li><a class="dropdown-item" href="{{ route('manage.foods.index') }}"><i class="fa-solid fa-bowl-food me-2 text-orange"></i>Manage Foods</a></li>
                                    <li><a class="dropdown-item" href="{{ route('manage.categories.index') }}"><i class="fa-solid fa-layer-group me-2 text-orange"></i>Manage Categories</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-outline-orange btn-sm px-3" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-orange btn-sm px-3" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="fe-footer py-4 mt-auto">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6">
                    <div class="fw-bold fs-5">Food<span class="text-orange">Express</span></div>
                    <p class="text-muted small mb-0">Fresh restaurant meals delivered fast to your doorstep.</p>
                </div>
                <div class="col-md-6 text-md-end text-muted small">
                    &copy; {{ date('Y') }} FoodExpress Delivery System. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on('submit', '.js-add-to-cart-form', function (e) {
                e.preventDefault();
                var $form = $(this);
                var $btn = $form.find('button[type="submit"]');
                var originalHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Adding...');

                $.ajax({
                    url: $form.attr('action'),
                    method: 'POST',
                    data: $form.serialize(),
                    headers: { 'Accept': 'application/json' },
                    success: function (res) {
                        $('#navbar-cart-count').text(res.item_count);
                        $btn.removeClass('btn-orange').addClass('btn-success').html('<i class="fa-solid fa-check me-1"></i> Added');
                        setTimeout(function () {
                            $btn.removeClass('btn-success').addClass('btn-orange').html(originalHtml).prop('disabled', false);
                        }, 1100);
                    },
                    error: function (xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Unable to add item to cart.';
                        alert(msg);
                        $btn.html(originalHtml).prop('disabled', false);
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
