@extends('layouts.app')
@section('title', 'Register - Trigear')

@section('content')
    @include('partials.page-header', ['title' => 'Register'])

    <section class="container py-5">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
          <div class="panel tg-form p-4 p-lg-5">
            <h2 class="mb-4">Create an account</h2>
            <form action="{{ route('register.attempt') }}" method="post">
              @csrf
              <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus />
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required />
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required />
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">At least 8 characters.</div>
              </div>
              <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required />
              </div>
              <button type="submit" class="btn btn-tg-solid rounded-pill px-4 w-100">Register</button>
            </form>
            <p class="text-center text-muted mt-4 mb-0">
              Already have an account? <a href="{{ route('login') }}">Login</a>
            </p>
          </div>
        </div>
      </div>
    </section>
@endsection
