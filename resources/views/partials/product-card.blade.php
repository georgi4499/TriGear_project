        <div class="col-md-6 col-lg-4 col-xl-3 product-col" data-category="{{ $product->category->slug }}">
          <div class="rounded position-relative product-item">
            <div class="product-img">
              <img src="{{ asset($product->image) }}" class="img-fluid w-100{{ $product->image_class ? ' ' . $product->image_class : '' }}" alt="{{ $product->image_alt ?? $product->name }}"@if ($product->lazy_load) loading="lazy"@endif @if ($product->image_remote) data-remote="{{ $product->image_remote }}" onerror="if(!this.dataset.tried){this.dataset.tried=1;this.src=this.dataset.remote}else{this.onerror=null;this.src='{{ asset('img/product-placeholder.svg') }}'}"@endif />
            </div>
            <div class="text-white px-3 py-1 rounded position-absolute product-badge">{{ $product->category->name }}</div>
            <div class="p-4 rounded-bottom product-body">
              <h4>{{ $product->name }}</h4>
              <p>{{ $product->description }}</p>
              <div class="d-flex justify-content-between align-items-center flex-lg-wrap gap-2">
                <p class="text-dark fs-5 fw-bold mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <a href="#" class="btn btn-tg rounded-pill px-3 add-to-cart" data-url="{{ route('cart.add', $product) }}" data-login-url="{{ route('login') }}"><i class="bi bi-cart3 me-2"></i>Add to cart</a>
              </div>
            </div>
          </div>
        </div>
