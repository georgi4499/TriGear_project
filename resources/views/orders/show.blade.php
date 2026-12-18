@extends('layouts.app')
@section('title', 'Order ' . $order->code . ' - Trigear')

@section('content')
    @include('partials.page-header', ['title' => 'Order Details', 'current' => 'Order'])

    <section class="container py-5">
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="panel p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <h4 class="mb-0">{{ $order->code }}</h4>
              <span class="badge {{ $order->status_badge }} fs-6">{{ ucfirst($order->status) }}</span>
            </div>

            @foreach ($order->items as $item)
              <div class="d-flex align-items-center gap-3 py-3 border-top">
                @include('partials.thumb', ['src' => $item->image ?? 'img/product-placeholder.svg', 'alt' => $item->product_name, 'remote' => optional($item->product)->image_remote])
                <div class="flex-grow-1">
                  <div class="fw-semibold">{{ $item->product_name }}</div>
                  <div class="text-muted small">Rp {{ number_format($item->price, 0, ',', '.') }} &times; {{ $item->quantity }}</div>
                </div>
                <div class="fw-bold text-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
              </div>
            @endforeach

            <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-3">
              <span>Total</span>
              <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="panel p-4 mb-4">
            <h5 class="mb-3">Order Info</h5>
            <p class="mb-1"><span class="text-muted">Date:</span> {{ $order->created_at->format('d M Y, H:i') }}</p>
            <p class="mb-1"><span class="text-muted">Payment:</span> {{ $order->payment_label }}</p>
            @if ($order->paid_at)
              <p class="mb-0"><span class="text-muted">Paid at:</span> {{ $order->paid_at->format('d M Y, H:i') }}</p>
            @endif
          </div>

          <div class="panel p-4 mb-4">
            <h5 class="mb-3">Shipping To</h5>
            <p class="mb-1 fw-semibold">{{ $order->recipient_name }}</p>
            <p class="mb-1">{{ $order->phone }}</p>
            <p class="mb-0 text-muted">{{ $order->address }}</p>
          </div>

          @if ($order->isPending())
            <a href="{{ route('orders.pay', $order) }}" class="btn btn-tg-solid rounded-pill w-100 mb-2">Pay now</a>
            <form action="{{ route('orders.cancel', $order) }}" method="post">
              @csrf
              <button type="submit" class="btn btn-tg rounded-pill w-100">Cancel order</button>
            </form>
          @endif
          <a href="{{ route('orders.index') }}" class="btn btn-link w-100 mt-2">&larr; Back to my orders</a>
        </div>
      </div>
    </section>
@endsection
