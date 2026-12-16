@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white text-center py-4">
                    <i class="fas fa-lock text-primary fa-3x mb-3"></i>

                    <h4 class="fw-bold mb-1">
                        Change Your Password
                    </h4>

                    <p class="text-muted mb-0">
                        You must change your temporary password before continuing.
                    </p>
                </div>

                <div class="card-body p-4">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Current Temporary Password
                            </label>

                            <input
                                type="password"
                                name="current_password"
                                class="form-control"
                                autocomplete="current-password"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                New Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <small class="text-muted">
                                Minimum 8 characters.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Confirm New Password
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-key me-2"></i>
                            Update Password
                        </button>

                    </form>

                </div>
            </div>

            <p class="text-center text-muted mt-3 small">
                Your account security is important. Never share your password.
            </p>

        </div>
    </div>

</div>

@endsection
