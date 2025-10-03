<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Cyber') }}</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;

        }

        /* Navbar */
        .navbar-light .navbar-nav .nav-link {
            color: #000;
            margin-right: 18px;
            font-weight: 500;
        }

        .navbar-light .navbar-nav .nav-link.active {
            font-weight: 600;
            border-bottom: 2px solid #000;
        }

        .search-box {
            background: #f5f5f5;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            width: 250px;
        }

        /* Navbar icons */
        .navbar-icons a {
            color: #000;
            font-size: 22px;
            /* أكبر */
        }

        .navbar-icons a:hover {
            color: #333;
        }

        /* Category Bar */
        .category-bar {
            background: #222;
            padding: 10px 0;
        }

        .category-bar a {
            color: #fff;
            margin: 0 18px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
        }

        .category-bar a:hover {
            color: #ddd;
        }

        .category-bar i {
            font-size: 20px;
            margin-right: 6px;
        }

        /* Full Page Sections */
        main {
            margin: 0;
            padding: 0;
            width: 100%;
        }

        section.fullscreen {
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
.navbar {
    font-family: 'Poppins', sans-serif !important;
}
</style>

   <!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}">
            <i class="fa-solid fa-play fa-rotate-270 fa-lg me-2 text-black"></i>
            <span class="fs-4">Cyber</span>
        </a>

        <!-- Toggler for small screens -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <!-- Links -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold text-black' : '' }}"
                        href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active fw-bold text-black' : '' }}"
                        href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active fw-bold text-black' : '' }}"
                        href="{{ route('contact') }}">Contact Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blog') ? 'active fw-bold text-black' : '' }}"
                        href="{{ route('blog') }}">Blog</a>
                </li>

                <!-- Search (desktop) -->
                <li class="nav-item ms-3 d-none d-lg-block">
                    <form class="d-flex">
                        <input type="text" class="form-control rounded-pill px-3 shadow-sm"
                               placeholder="Search... ">
                    </form>
                </li>

                <!-- Search (mobile - dropdown) -->
                <li class="nav-item dropdown d-lg-none">
                    <a class="nav-link" href="#" id="searchDropdown" role="button" data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end p-3" aria-labelledby="searchDropdown" style="min-width: 250px;">
                        <form class="d-flex">
                            <input type="text" class="form-control rounded-pill px-3 shadow-sm"
                                   placeholder="Search... ">
                        </form>
                    </div>
                </li>

                @guest
                    <!-- Login & Register -->
                    <li class="nav-item ms-2">
                        <a class="btn btn-outline-primary rounded-pill px-3" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary text-white rounded-pill px-3 shadow-sm" href="{{ route('register') }}">Register</a>
                    </li>
                @else
                    <!-- Favorites -->
                    <li class="nav-item ms-3 position-relative">
                        <a href="{{ route('favorites.index') }}" class="text-dark">
                            <i class="fa-regular fa-heart fs-5"></i>
                            @php $favoritesCount = auth()->user()->favorites()->count(); @endphp
                            @if($favoritesCount > 0)
                                <span class="badge bg-danger rounded-circle position-absolute top-0 start-100 translate-middle">
                                    {{ $favoritesCount }}
                                </span>
                            @endif
                        </a>
                    </li>

                    <!-- Cart -->
                    <li class="nav-item ms-3 position-relative">
                        <a href="{{ route('cart.index') }}" class="text-dark">
                            <i class="fa-solid fa-cart-shopping fs-5"></i>
                            @php $cartCount = auth()->user()->cartItems()->count(); @endphp
                            @if($cartCount > 0)
                                <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    </li>

                    <!-- User Dropdown -->
                    <li class="nav-item dropdown ms-3">
                        <a class="nav-link dropdown-toggle fw-semibold" href="#" id="profileDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-regular fa-user me-1"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-box-seam me-2"></i> My Orders</a></li>
                            <li><a class="dropdown-item" href="{{ route('addresses.index') }}"><i class="bi bi-geo-alt me-2"></i> My Addresses</a></li>
                            <li><a class="dropdown-item" href="{{ route('favorites.index') }}"><i class="bi bi-heart me-2"></i> Favorites</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2"></i> Account Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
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


    <!-- Category Bar -->
    <div class="category-bar text-center bg-dark py-2">
        <a href="{{ route('category.show', 'phones') }}" class="text-white mx-2"><i
                class="fa-solid fa-mobile-screen-button"></i> Phones</a>
        <a href="{{ route('category.show', 'computers') }}" class="text-white mx-2"><i class="fa-solid fa-desktop"></i>
            Computers</a>
        <a href="{{ route('category.show', 'smartwatches') }}" class="text-white mx-2"><i class="fa-solid fa-clock"></i>
            Smart Watches</a>
        <a href="{{ route('category.show', 'cameras') }}" class="text-white mx-2"><i class="fa-solid fa-camera"></i>
            Cameras</a>
        <a href="{{ route('category.show', 'headphones') }}" class="text-white mx-2"><i
                class="fa-solid fa-headphones"></i> Headphones</a>
        <a href="{{ route('category.show', 'gaming') }}" class="text-white mx-2"><i class="fa-solid fa-gamepad"></i>
            Gaming</a>
    </div>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
<!-- ==============================
         FOOTER
    ============================== -->
<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-logo-text">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="footer-logo">
            <p>We are a residential interior design firm located in Portland. Our boutique-studio offers more than
            </p>
        </div>

        <div class="footer-nav">
            <div class="footer-section">
                <h4>Services</h4>
                <ul>
                    <li>Bonus program</li>
                    <li>Gift cards</li>
                    <li>Credit and payment</li>
                    <li>Service contracts</li>
                    <li>Non-cash account</li>
                    <li>Payment</li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Assistance to the buyer</h4>
                <ul>
                    <li>Find an order</li>
                    <li>Terms of delivery</li>
                    <li>Exchange and return of goods</li>
                    <li>Guarantee</li>
                    <li>Frequently asked questions</li>
                    <li>Terms of use of the site</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-social">
        <a href="#"><i class="fa-brands fa-twitter"></i></a>
        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
    </div>
</footer>

<style>
    .site-footer {
        background: #111;
        color: #ddd;
        padding: 60px 20px 30px;
        font-family: 'Poppins', sans-serif;
    }

    .footer-inner {
        display: grid;
        grid-template-columns: 1.5fr 2fr;
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .footer-logo-text {
        max-width: 350px;
    }

    .footer-logo {
        max-width: 160px;
        margin-bottom: 18px;
    }

    .footer-logo-text p {
        font-size: 14px;
        line-height: 1.7;
        color: #aaa;
    }

    .footer-nav {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 30px;
    }

    .footer-section h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 18px;
        color: #fff;
        position: relative;
    }

    .footer-section h4::after {
        content: "";
        display: block;
        width: 40px;
        height: 2px;
        background: #ff4747;
        margin-top: 8px;
        border-radius: 2px;
    }

    .footer-section ul {
        list-style: none;
    }

    .footer-section ul li {
        margin-bottom: 10px;
        font-size: 14px;
        color: #bbb;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .footer-section ul li:hover {
        color: #fff;
        transform: translateX(5px);
    }

    .footer-social {
        text-align: center;
        margin-top: 40px;
    }

    .footer-social a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #222;
        color: #ddd;
        margin: 0 8px;
        font-size: 18px;
        transition: all 0.3s ease;
    }

    .footer-social a:hover {
        background: #ff4747;
        color: #fff;
        transform: scale(1.1);
    }

    @media (max-width: 768px) {
        .footer-inner {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .footer-logo-text {
            margin: 0 auto 30px;
        }

        .footer-nav {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 480px) {
        .footer-nav {
            grid-template-columns: 1fr;
        }
    }
</style>

</html>
