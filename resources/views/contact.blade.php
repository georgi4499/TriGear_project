@extends('layouts.app')
@section('title', 'Contact - Trigear')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
      <div class="container">
        <h1>Contact</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Contact</li>
          </ol>
        </nav>
      </div>
    </div>

    <section class="container py-5">
      <div class="row g-5">
        <div class="col-lg-5">
          <h2 class="mb-4">Get in Touch</h2>
          <p><i class="bi bi-geo-alt-fill tg-icon me-2"></i>TriGear store address</p>
          <p><i class="bi bi-envelope-fill tg-icon me-2"></i>info@trigear.com</p>
          <p><i class="bi bi-telephone-fill tg-icon me-2"></i>+62 812-3456-7890</p>
        </div>
        <div class="col-lg-7">
          @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif
          <form action="{{ route('contact.store') }}" method="post">
            @csrf
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required />
              @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required />
              @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
              @error('message') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <button type="submit" class="btn btn-tg rounded-pill px-4">Send</button>
          </form>
        </div>
      </div>
    </section>

@endsection
