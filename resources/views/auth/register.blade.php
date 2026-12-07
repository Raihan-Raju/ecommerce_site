@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4 mt-4">
                <div class="card-body p-5">

                    <h3 class="text-center fw-bold mb-2">Create Account</h3>
                    <p class="text-center text-muted mb-4">
                        Register with your mobile number
                    </p>

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">
                                Full Name *
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control form-control-lg bg-light border-0 @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Enter your full name"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">
                                Mobile Number *
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                class="form-control form-control-lg bg-light border-0 @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}"
                                placeholder="01XXXXXXXXX"
                                maxlength="20"
                                autocomplete="tel"
                                required
                            >

                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">
                                Email Address (Optional)
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control form-control-lg bg-light border-0 @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="name@example.com"
                            >

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">
                                Password *
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control form-control-lg bg-light border-0 @error('password') is-invalid @enderror"
                                minlength="6"
                                autocomplete="new-password"
                                required
                            >

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold">
                                Confirm Password *
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control form-control-lg bg-light border-0"
                                minlength="6"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <button type="submit"
                                class="btn btn-gradient w-100 btn-lg mb-3">
                            Create Account
                        </button>

                        <p class="text-center text-muted">
                            Already have an account?
                            <a href="{{ route('login') }}"
                               class="text-primary text-decoration-none fw-bold">
                                Sign In
                            </a>
                        </p>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
