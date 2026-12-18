@extends('layouts.app')
@section('title', 'Cart - Trigear')

@section('content')
    @include('partials.page-header', ['title' => 'Cart'])

    <section class="container py-5">
      @if ($items->isEmpty())
        <div class="text-center py-5">
          <i class="bi bi-cart3 tg-icon display-3"></i>
          <h3 class="mt-3">Your cart is empty</h3>
          <p class="text-muted">Looks like you haven't added any gear yet.</p>
          <a href="{{ route('shop') }}" class="btn btn-tg-solid rounded-pill px-4">Start shopping</a>
        </div>
      @else
        <div class="row g-4">
          <div class="col-lg-8">
            @foreach ($items as $item)
              <div class="panel p-3 mb-3 d-flex flex-wrap align-items-center gap-3">
                @include('partials.thumb', ['src' => $item->product->image, 'alt' => $item->product->name, 'remote' => $item->product->image_remote])
                <div class="flex-grow-1">
                  <h5 class="mb-1">{{ $item->product->name }}</h5>
                  <div class="text-muted small">{{ $item->product->category->name }} &middot; Rp {{ number_format($item->product->price, 0, ',', '.') }}</div>
                </div>
                <form action="{{ route('cart.update', $item) }}" method="post" class="d-flex align-items-center gap-2 tg-form">
                  @csrf
                  @method('PATCH')
                  <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max(1, $item->product->stock) }}" class="form-control" style="width: 85px" aria-label="Quantity" />
                  <button type="submit" class="btn btn-tg rounded-pill btn-sm">Update</button>
                </form>
                <div class="fw-bold text-end" style="min-width: 130px">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                <form action="{{ route('cart.destroy', $item) }}" method="post">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm text-danger" aria-label="Remove item"><i class="bi bi-trash fs-5"></i></button>
                </form>
              </div>
            @endforeach
          </div>

          <div class="col-lg-4">
            <div class="panel p-4">
              <h4 class="mb-3">Order Summary</h4>
              <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Items</span>
                <span>{{ $items->sum('quantity') }}</span>
              </div>
              <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-3 mt-3">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
              </div>
              <a href="{{ route('checkout.create') }}" class="btn btn-tg-solid rounded-pill w-100 mt-4">Proceed to checkout</a>
              <a href="{{ route('shop') }}" class="btn btn-tg rounded-pill w-100 mt-2">Continue shopping</a>
            </div>
          </div>
        </div>
      @endif
    </section>
@endsection
