@extends('layouts.app')
@section('title', 'Checkout - Trigear')

@section('content')
    @include('partials.page-header', ['title' => 'Checkout'])

    <section class="container py-5">
      @error('cart')
        <div class="alert alert-danger">{{ $message }}</div>
      @enderror

      <form action="{{ route('checkout.store') }}" method="post" class="tg-form">
        @csrf
        <div class="row g-4">
          <div class="col-lg-7">
            <div class="panel p-4 mb-4">
              <h4 class="mb-3">Shipping Details</h4>
              <div class="mb-3">
                <label for="recipient_name" class="form-label">Recipient name</label>
                <input type="text" class="form-control @error('recipient_name') is-invalid @enderror" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required />
                @error('recipient_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="mb-3">
                <label for="phone" class="form-label">Phone number</label>
                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required />
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div>
                <label for="address" class="form-label">Full address</label>
                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="panel p-4">
              <h4 class="mb-3">Payment Method</h4>
              @foreach (\App\Models\Order::PAYMENT_METHODS as $value => $label)
                <div class="form-check mb-2">
                  <input class="form-check-input" type="radio" name="payment_method" id="pm-{{ $value }}" value="{{ $value }}" @checked(old('payment_method', 'bank_transfer') === $value) required />
                  <label class="form-check-label" for="pm-{{ $value }}">{{ $label }}</label>
                </div>
              @endforeach
              @error('payment_method') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="col-lg-5">
            <div class="panel p-4">
              <h4 class="mb-3">Your Order</h4>
              @foreach ($items as $item)
                <div class="d-flex justify-content-between gap-3 mb-2">
                  <span>{{ $item->product->name }} <span class="text-muted">&times; {{ $item->quantity }}</span></span>
                  <span class="text-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
              @endforeach
              <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-3 mt-3">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
              </div>
              <button type="submit" class="btn btn-tg-solid rounded-pill w-100 mt-4">Place order &amp; pay</button>
              <a href="{{ route('cart.index') }}" class="btn btn-tg rounded-pill w-100 mt-2">Back to cart</a>
            </div>
          </div>
        </div>
      </form>
    </section>
@endsection
