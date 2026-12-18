@extends('layouts.app')
@section('title', 'My Orders - Trigear')

@section('content')
    @include('partials.page-header', ['title' => 'My Orders', 'current' => 'Orders'])

    <section class="container py-5">
      @if ($orders->isEmpty())
        <div class="text-center py-5">
          <i class="bi bi-receipt tg-icon display-3"></i>
          <h3 class="mt-3">No transactions yet</h3>
          <p class="text-muted">Your orders will appear here after you check out.</p>
          <a href="{{ route('shop') }}" class="btn btn-tg-solid rounded-pill px-4">Start shopping</a>
        </div>
      @else
        <div class="panel">
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead>
                <tr>
                  <th class="ps-4">Order</th>
                  <th>Date</th>
                  <th>Items</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th class="pe-4"></th>
                </tr>
              </thead>
              <tbody>
                @foreach ($orders as $order)
                  <tr>
                    <td class="ps-4 fw-semibold">{{ $order->code }}</td>
                    <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                    <td>{{ $order->items_count }}</td>
                    <td class="text-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $order->status_badge }}">{{ ucfirst($order->status) }}</span></td>
                    <td class="pe-4 text-end text-nowrap">
                      @if ($order->isPending())
                        <a href="{{ route('orders.pay', $order) }}" class="btn btn-tg-solid rounded-pill btn-sm">Pay</a>
                      @endif
                      <a href="{{ route('orders.show', $order) }}" class="btn btn-tg rounded-pill btn-sm">Details</a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
        <div class="mt-4">{{ $orders->links('pagination::bootstrap-5') }}</div>
      @endif
    </section>
@endsection
