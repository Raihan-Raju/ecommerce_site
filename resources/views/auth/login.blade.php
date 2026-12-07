@extends('layouts.app')

@section('content')
<div class="container py-5 login-animation-container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4 mt-4 login-card">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-user text-primary fs-3"></i>
                        </div>
                        <h3 class="fw-bold">Welcome Back</h3>
                        <p class="text-muted">Please sign in to your account</p>
                    </div>
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="email" name="email" id="email" class="form-control form-control-lg bg-light border-0" placeholder="name@example.com" required>
                            <label for="email" class="text-muted fw-semibold"><i class="fas fa-envelope me-2"></i>Email Address</label>
                        </div>
                        <div class="form-floating mb-4">
                            <input type="password" name="password" id="password" class="form-control form-control-lg bg-light border-0" placeholder="Password" required>
                            <label for="password" class="text-muted fw-semibold"><i class="fas fa-lock me-2"></i>Password</label>
                        </div>
                        <button type="submit" class="btn btn-gradient w-100 btn-lg mb-3 shadow-sm login-btn">Sign In <i class="fas fa-sign-in-alt ms-2"></i></button>
                        <p class="text-center text-muted">Don't have an account? <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-bold hover-link">Register</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
