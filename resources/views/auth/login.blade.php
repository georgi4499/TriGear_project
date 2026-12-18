@extends('layouts.app')
@section('title', 'Login - Trigear')

@section('content')
    @include('partials.page-header', ['title' => 'Login'])

    <section class="container py-5">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
          <div class="panel tg-form p-4 p-lg-5">
            <h2 class="mb-4">Welcome back</h2>
            <form action="{{ route('login.attempt') }}" method="post">
              @csrf
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus />
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required />
              </div>
              <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" />
                <label class="form-check-label" for="remember">Remember me</label>
              </div>
              <button type="submit" class="btn btn-tg-solid rounded-pill px-4 w-100">Login</button>
            </form>
            <p class="text-center text-muted mt-4 mb-0">
              No account yet? <a href="{{ route('register') }}">Register</a>
            </p>
          </div>
        </div>
      </div>
    </section>
@endsection
