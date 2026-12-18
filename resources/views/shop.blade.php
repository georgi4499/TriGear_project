@extends('layouts.app')
@section('title', 'Shop - Trigear')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
      <div class="container">
        <h1>Shop</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Shop</li>
          </ol>
        </nav>
      </div>
    </div>

    <!-- Products -->
    <section class="container py-5">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h2 class="mb-0">Product Catalog</h2>
        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="btn filter-btn active" data-filter="all">All Products</button>
          <button type="button" class="btn filter-btn" data-filter="running">Running</button>
          <button type="button" class="btn filter-btn" data-filter="cycling">Cycling</button>
          <button type="button" class="btn filter-btn" data-filter="swimming">Swimming</button>
        </div>
      </div>
      <div class="row g-4">
        @foreach ($products as $product)
          @include('partials.product-card', ['product' => $product])
        @endforeach
        @if ($products->isEmpty())
          <p class="text-muted">No products found.</p>
        @endif
      </div>
    </section>
    <!-- Products End -->

@endsection
