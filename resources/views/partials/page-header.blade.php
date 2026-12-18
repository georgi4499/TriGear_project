    <!-- Page Header -->
    <div class="page-header">
      <div class="container">
        <h1>{{ $title }}</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $current ?? $title }}</li>
          </ol>
        </nav>
      </div>
    </div>
