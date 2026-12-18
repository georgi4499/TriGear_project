@extends('layouts.app')
@section('title', 'About - Trigear')

@section('content')

<!-- Page Header -->
<div class="page-header">
  <div class="container">
    <h1>About Us</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">About</li>
      </ol>
    </nav>
  </div>
</div>

<section class="container py-5">
  <div class="row align-items-center g-5">
    <div class="col-lg-6">
      <h2 class="mb-3">About TriGear</h2>
      <p>TriGear is your trusted destination for high-quality triathlon gear and sports essentials. We bring together everything athletes need for running, cycling, and swimming, helping them prepare, perform, and push beyond their limits.
        From comfortable running shoes and high-performance cycling equipment to reliable swimming accessories, we carefully bring together products designed to support every stage of your athletic journey.
        Whether you're just starting your fitness journey or preparing for your next competition, TriGear is here to support your passion for sports and help you reach your full potential.
        Three Disciplines. One Passion. Endless Possibilities.</p>
    </div>
    <div class="col-lg-6">
      <a href="{{ route('home') }}" class="about-logo" aria-label="Back to home"><img src="{{ asset('img/icon.jpeg') }}" alt="TriGear" /></a>
    </div>
  </div>

  <div class="row g-4 mt-4">
    <div class="col-md-4">
      <div class="p-4 text-center about-box h-100">
        <img src="{{ asset('img/Running.jpeg') }}" class="about-img" alt="Running" />
        <h4 class="mt-3">Running</h4>
        <p class="mb-0">Shoes and gear for running.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-4 text-center about-box h-100">
        <img src="{{ asset('img/cycling.jpeg') }}" class="about-img" alt="Cycling" />
        <h4 class="mt-3">Cycling</h4>
        <p class="mb-0">Helmets, shoes, and cycling jerseys.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-4 text-center about-box h-100">
        <img src="{{ asset('img/swimming.jpeg') }}" class="about-img" alt="Swimming" />
        <h4 class="mt-3">Swimming</h4>
        <p class="mb-0">Goggles, swim caps, and tri-suits.</p>
      </div>
    </div>
  </div>
</section>

@endsection