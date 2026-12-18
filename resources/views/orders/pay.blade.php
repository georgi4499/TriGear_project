@extends('layouts.app')
@section('title', 'Payment - Trigear')

@section('content')
    @include('partials.page-header', ['title' => 'Payment'])

    <section class="container py-5">
      <div class="row justify-content-center">
        <div class="col-lg-6">
          <div class="panel p-4 p-lg-5 text-center">
            <p class="text-muted mb-1">Order {{ $order->code }}</p>
            <h2 class="mb-1">Rp {{ number_format($order->total, 0, ',', '.') }}</h2>
            <p class="text-muted">{{ $order->payment_label }}</p>

            @if ($order->payment_method === 'bank_transfer')
              <p class="mb-1">Transfer to this virtual account number:</p>
              <div class="fs-3 fw-bold tg-icon mb-3">{{ $order->payment_reference }}</div>
            @else
              <i class="bi bi-qr-code display-1"></i>
              <p class="mb-1 mt-2">Scan the QR code with your e-wallet app.</p>
              <div class="fw-bold tg-icon mb-3">{{ $order->payment_reference }}</div>
            @endif

            <div class="alert alert-warning text-start small">
              <strong>Demo mode.</strong> The button below simulates a successful payment.
              In a real store this status is updated automatically by a payment gateway
              (for example Midtrans or Xendit).
            </div>

            <form action="{{ route('orders.confirm', $order) }}" method="post" class="mb-2">
              @csrf
              <button type="submit" class="btn btn-tg-solid rounded-pill w-100">I have paid</button>
            </form>
            <form action="{{ route('orders.cancel', $order) }}" method="post">
              @csrf
              <button type="submit" class="btn btn-tg rounded-pill w-100">Cancel order</button>
            </form>
          </div>
        </div>
      </div>
    </section>
@endsection
