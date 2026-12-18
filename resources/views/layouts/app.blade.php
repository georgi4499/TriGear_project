@php
  $cartCount = auth()->check() ? (int) \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity') : 0;
@endphp
<!doctype html>
<html lang="en">
  <head>
    @yield('head_top')
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Trigear')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/app-extra.css') }}" />
    <link rel="icon" type="image/jpeg" href="{{ asset('img/icon.jpeg') }}" />
  </head>
  <body>
    @yield('body_top')
    <div>
      <!-- Topbar -->
      <div class="topbar text-white d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center py-2">
          <div>
            <a href="mailto:info@trigear.com" class="me-4"><i class="bi bi-envelope-fill me-2"></i>info@trigear.com</a>
            <a href="tel:+6281234567890"><i class="bi bi-telephone-fill me-2"></i>+62 812-3456-7890</a>
          </div>
          <div class="d-flex gap-3">
            <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
            <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
      </div>
      <!-- Topbar End -->
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg navbar-trigear" data-bs-theme="dark">
        <div class="container">
          <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('img/logo.jpeg') }}" alt="TriGear" height="70" class="rounded logo-img" />
          </a>

          <div class="d-flex align-items-center gap-3 ms-auto order-lg-3">
            <a class="nav-link text-white position-relative" href="{{ route('cart.index') }}" aria-label="Keranjang">
              <i class="bi bi-cart3 fs-5"></i>
              <span class="badge rounded-pill position-absolute top-0 start-100 translate-middle">{{ $cartCount }}</span>
            </a>
            @auth
              <div class="dropdown">
                <a class="nav-link text-white dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ auth()->user()->name }}</a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item" href="{{ route('orders.index') }}">My Orders</a></li>
                  <li><hr class="dropdown-divider" /></li>
                  <li>
                    <form action="{{ route('logout') }}" method="post">
                      @csrf
                      <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                  </li>
                </ul>
              </div>
            @else
              <a class="nav-link text-white" href="{{ route('login') }}">Login</a>
            @endauth
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
              <span class="navbar-toggler-icon"></span>
            </button>
          </div>

          <div class="collapse navbar-collapse order-lg-2" id="menu">
            <ul class="navbar-nav mx-auto">
              <li class="nav-item"><a class="nav-link @if(request()->routeIs('home'))active @endif" href="{{ route('home') }}">Home</a></li>
              <li class="nav-item"><a class="nav-link @if(request()->routeIs('about'))active @endif" href="{{ route('about') }}">About</a></li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle @if(request()->routeIs('shop'))active @endif" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Pages</a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="{{ route('shop') }}">Shop</a></li>
                  <li><a class="dropdown-item" href="{{ route('shop', ['category' => 'running']) }}">Running</a></li>
                  <li><a class="dropdown-item" href="{{ route('shop', ['category' => 'cycling']) }}">Cycling</a></li>
                  <li><a class="dropdown-item" href="{{ route('shop', ['category' => 'swimming']) }}">Swimming</a></li>
                </ul>
              </li>
              <li class="nav-item"><a class="nav-link @if(request()->routeIs('contact'))active @endif" href="{{ route('contact') }}">Contact</a></li>
            </ul>

            <form class="search-box my-2 my-lg-0 me-lg-3" role="search" action="{{ route('shop') }}" method="get">
              <button class="search-btn" type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
              <input class="form-control" type="search" name="q" placeholder="Search" aria-label="Search" />
            </form>
          </div>
        </div>
      </nav>
      <!-- Navbar End -->
    </div>

    @if (session('success'))
      <div class="container pt-3"><div class="alert alert-success mb-0">{{ session('success') }}</div></div>
    @endif
    @if (session('error'))
      <div class="container pt-3"><div class="alert alert-danger mb-0">{{ session('error') }}</div></div>
    @endif

    @yield('content')

    <!-- Footer -->
    <footer class="footer text-white mt-5">
      <div class="container py-5">
        <div class="row g-5">
          <div class="col-lg-3 col-md-6">
            <img src="{{ asset('img/logo.jpeg') }}" alt="TriGear" height="70" class="rounded mb-3" />
            <p class="text-white-50">Triathlon gear for running, cycling, and swimming.</p>
            <div class="d-flex gap-2">
              <a href="#" class="social-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
              <a href="#" class="social-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
              <a href="#" class="social-btn" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
              <a href="#" class="social-btn" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <h5 class="mb-3">Shop Info</h5>
            <div class="d-flex flex-column">
              <a class="footer-link" href="{{ route('about') }}">About Us</a>
              <a class="footer-link" href="{{ route('contact') }}">Contact Us</a>
              <a class="footer-link" href="#">Privacy Policy</a>
              <a class="footer-link" href="#">Terms &amp; Condition</a>
              <a class="footer-link" href="#">Return Policy</a>
              <a class="footer-link" href="#">FAQs &amp; Help</a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <h5 class="mb-3">Categories</h5>
            <div class="d-flex flex-column">
              <a class="footer-link" href="{{ route('shop') }}">All Products</a>
              <a class="footer-link" href="{{ route('shop', ['category' => 'running']) }}">Running</a>
              <a class="footer-link" href="{{ route('shop', ['category' => 'cycling']) }}">Cycling</a>
              <a class="footer-link" href="{{ route('shop', ['category' => 'swimming']) }}">Swimming</a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <h5 class="mb-3">Contact</h5>
            <p class="text-white-50 mb-2"><i class="bi bi-geo-alt-fill tg-accent me-2"></i>TriGear store address</p>
            <p class="text-white-50 mb-2"><i class="bi bi-envelope-fill tg-accent me-2"></i>info@trigear.com</p>
            <p class="text-white-50 mb-0"><i class="bi bi-telephone-fill tg-accent me-2"></i>+62 812-3456-7890</p>
          </div>
        </div>
      </div>
      <div class="footer-bottom py-3">
        <div class="container text-center text-md-start text-white-50">&copy; 2026 TriGear. All rights reserved.</div>
      </div>
    </footer>
    <!-- Footer End -->

    @yield('after_footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/cart.js') }}"></script>
  </body>
</html>
