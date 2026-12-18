@extends('layouts.app')
@section('title', 'Trigear')
@section('head_top')
    <script>
      const navType = performance.getEntriesByType("navigation")[0]?.type;
      if (sessionStorage.getItem("preloaded") && navType !== "reload") {
        document.documentElement.classList.add("no-preloader");
      }
    </script>
@endsection
@section('body_top')
    <!-- Preloader -->
    <div id="preloader">
      <img src="{{ asset('img/logo.jpeg') }}" alt="TriGear" height="80" class="rounded mb-4 preloader-logo" />
      <div class="preloader-bar"><span></span></div>
    </div>
@endsection
@section('after_footer')
    <a href="#" id="backToTop" class="back-to-top" aria-label="Back to top"><i class="bi bi-arrow-up"></i></a>
@endsection

@section('content')

    <!-- Hero Carousel -->
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="hero-slide" style="background-image: url({{ asset('img/bike.jpg') }}); background-position: center 40%">
            <fieldset class="hero-box">
              <legend>NEW ARRIVAL</legend>
              <div class="hero-title">CYCLING GEAR</div>
              <p class="hero-sub">The latest cycling essentials | ONLINE &amp; IN-STORE</p>
              <a href="{{ route('shop', ['category' => 'running']) }}" class="btn btn-light fw-bold px-4 rounded-pill">Shop Now</a>
            </fieldset>
          </div>
        </div>
        <div class="carousel-item">
          <div class="hero-slide" style="background-image: url({{ asset('img/asics.jpg') }}); background-position: center 60%">
            <fieldset class="hero-box">
              <legend>RUN WEEK</legend>
              <div class="hero-title">UP TO 30% OFF*</div>
              <p class="hero-sub">Selected running gear | ONLINE &amp; IN-STORE</p>
              <a href="{{ route('shop', ['category' => 'cycling']) }}" class="btn btn-light fw-bold px-4 rounded-pill">Shop Now</a>
            </fieldset>
          </div>
        </div>
        <div class="carousel-item">
          <div class="hero-slide" style="background-image: url({{ asset('img/speedo.jpg') }}); background-position: center 40%">
            <fieldset class="hero-box">
              <legend>SWIM SEASON</legend>
              <div class="hero-title">NEW COLLECTION</div>
              <p class="hero-sub">Goggles, swim caps, and tri-suits | ONLINE &amp; IN-STORE</p>
              <a href="{{ route('shop', ['category' => 'swimming']) }}" class="btn btn-light fw-bold px-4 rounded-pill">Shop Now</a>
            </fieldset>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
    <!-- Hero Carousel End -->

    <!-- Category -->
    <section class="container pt-5">
      <h2 class="mb-4">Shop by Category</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <a href="{{ route('shop', ['category' => 'running']) }}" class="category-card" style="background-image: url({{ asset('img/Running.jpeg') }})">
            <h3 class="category-title">RUNNING</h3>
            <span class="category-link">Shop Running <i class="bi bi-arrow-right ms-2"></i></span>
          </a>
        </div>
        <div class="col-md-4">
          <a href="{{ route('shop', ['category' => 'cycling']) }}" class="category-card" style="background-image: url({{ asset('img/cycling.jpeg') }})">
            <h3 class="category-title">CYCLING</h3>
            <span class="category-link">Shop Cycling <i class="bi bi-arrow-right ms-2"></i></span>
          </a>
        </div>
        <div class="col-md-4">
          <a href="{{ route('shop', ['category' => 'swimming']) }}" class="category-card" style="background-image: url({{ asset('img/swimming.jpeg') }})">
            <h3 class="category-title">SWIMMING</h3>
            <span class="category-link">Shop Swimming <i class="bi bi-arrow-right ms-2"></i></span>
          </a>
        </div>
      </div>
    </section>
    <!-- Category End -->

    <!-- Products -->
    <section class="container py-5">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h2 class="mb-0">Latest Products</h2>
        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="btn filter-btn active" data-filter="all">All Products</button>
          <button type="button" class="btn filter-btn" data-filter="running">Running</button>
          <button type="button" class="btn filter-btn" data-filter="cycling">Cycling</button>
          <button type="button" class="btn filter-btn" data-filter="swimming">Swimming</button>
        </div>
      </div>
      <div class="row g-4">
        @foreach ($featured as $product)
          @include('partials.product-card', ['product' => $product])
        @endforeach
      </div>
    </section>
    <!-- Products End -->

    <!-- FAQ -->
    <section class="container py-5">
      <div class="faq-box p-4 p-lg-5">
        <div class="row g-5 align-items-center">
          <div class="col-lg-5">
            <p class="text-muted mb-2">Before you shop</p>
            <h2 class="faq-title">A little explanation goes a long way.</h2>
            <p class="text-muted">Have another question?</p>
            <a href="{{ route('contact') }}" class="btn btn-tg rounded-pill px-4">Contact us <i class="bi bi-arrow-right ms-2"></i> </a>
          </div>

          <div class="col-lg-7">
            <div class="accordion faq-accordion" id="faqAccordion">
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">What does TriGear sell?</button>
                </h3>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">Gear for the three triathlon disciplines: running, cycling, and swimming.</div>
                </div>
              </div>

              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">How do I place an order?</button>
                </h3>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">Choose a product, click Add to cart, then continue to payment.</div>
                </div>
              </div>

              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">How long does shipping take?</button>
                </h3>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">Sample answer, replace it according to your store policy.</div>
                </div>
              </div>

              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">Can I return a product?</button>
                </h3>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">Sample answer, replace it according to your store policy.</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- FAQ End -->

@endsection
