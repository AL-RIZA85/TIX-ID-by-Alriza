{{-- resources/views/auth/signup.blade.php --}}
@extends('template.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <!-- Sign Up Form -->
  <form action="{{ route('signup.send_data') }}" method="POST"
        class="p-5 bg-white rounded-4 shadow-3" style="min-width: 400px;">
    @csrf

    <!-- First & Last Name -->
    <div class="row mb-4">
      <div class="col">
        <div data-mdb-input-init class="form-outline">
          <input type="text" id="firstName" name="first_name" class="form-control" required />
          <label class="form-label" for="firstName">First name</label>
        </div>
      </div>
      <div class="col">
        <div data-mdb-input-init class="form-outline">
          <input type="text" id="lastName" name="last_name" class="form-control" required />
          <label class="form-label" for="lastName">Last name</label>
        </div>
      </div>
    </div>

    <!-- Email -->
    <div data-mdb-input-init class="form-outline mb-4">
      <input type="email" id="email" name="email" class="form-control" required />
      <label class="form-label" for="email">Email address</label>
    </div>

    <!-- Password -->
    <div data-mdb-input-init class="form-outline mb-4">
      <input type="password" id="password" name="password" class="form-control" required />
      <label class="form-label" for="password">Password</label>
    </div>

    <!-- Checkbox -->
    <div class="form-check d-flex justify-content-center mb-4">
      <input class="form-check-input me-2" type="checkbox" name="newsletter" id="newsletter" checked />
      <label class="form-check-label" for="newsletter">
        Subscribe to our newsletter
      </label>
    </div>

    <!-- Submit button -->
    <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">
      Sign up
    </button>

    <!-- Social sign up -->
    <div class="text-center">
      <p>or sign up with:</p>
      <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
        <i class="fab fa-facebook-f"></i>
      </button>
      <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
        <i class="fab fa-google"></i>
      </button>
      <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
        <i class="fab fa-twitter"></i>
      </button>
      <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
        <i class="fab fa-github"></i>
      </button>
    </div>
  </form>
</div>
@endsection
