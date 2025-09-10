@extends('layouts.main')

@section('container')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <main class="form-registration">
        <h1 class="h3 mb-3 fw-normal text-center">REGISTER</h1>
          <form action="/register" method="post">
            @csrf
            <div class="form-floating">
              <input
                type="text"
                name="name"
                class="form-control rounded-top @error('name') is-invalid @enderror"
                id="name"
                placeholder="Name"
                required
                value="{{ old('name') }}"
              />
              <label for="name">Name</label>
              @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
              @enderror
            <div class="form-floating">
              <input
                type="text"
                name="username"
                class="form-control"
                id="username"
                placeholder="Username"
                required
                value="{{ old('username') }}"
              />
              <label for="username">Username</label>
            </div>
            @error('username')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
              @enderror
            <div class="form-floating">
              <input
                type="email"
                name="email"
                class="form-control"
                id="email"
                placeholder="name@example.com"
                required
                value="{{ old('email') }}"
              />
              <label for="email">Email address</label>
            </div>
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
              @enderror
            <div class="form-floating">
              <input
                type="password"
                name="password"
                class="form-control rounded-bottom"
                id="password"
                placeholder="Password"
                required
              />
              <label for="password">Password</label>
            </div>
            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
              @enderror
            <button class="btn btn-primary mt-3 w-100" type="submit">
              Register
            </button>
            {{-- <p class="mt-5 mb-3 text-body-secondary">&copy; 2025 - Anggie Nurul Aprilia</p> --}}
          </form>
          <small class="d-block text-center mt-3">Already registered? <a href="/login">Login</a></small>
        </main>
    </div>
</div>
@endsection