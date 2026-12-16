@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="fas fa-user-edit text-primary me-2"></i>
                Edit User
            </h3>
            <p class="text-muted mb-0">
                Update user account information and security settings.
            </p>
        </div>

        <a href="{{ route('admin.users') }}" class="btn btn-light">
            <i class="fas fa-arrow-left me-1"></i>
            Back to Users
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please fix the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Edit User Form --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-user-circle text-primary me-2"></i>
                User Information
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.users.update', $user->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Full Name --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Full Name *
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $user->name) }}"
                            maxlength="255"
                            required
                        >
                    </div>

                    {{-- Mobile --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Mobile Number *
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone', $user->phone) }}"
                            maxlength="20"
                            required
                        >
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $user->email) }}"
                        >
                    </div>

                    {{-- Role --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Staff Role *
                        </label>

                        <select name="role" class="form-select" required>

                            @foreach($roles as $role)
                                <option
                                    value="{{ $role->slug }}"
                                    {{ old('role', $user->role) === $role->slug ? 'selected' : '' }}
                                >
                                    {{ $role->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Account Status --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Account Status *
                        </label>

                        <select name="status" class="form-select" required>

                            <option value="active"
                                {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive"
                                {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>
                    </div>

                    {{-- New Password --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            New Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Leave blank to keep current password"
                        >

                        <small class="text-muted">
                            Leave blank if you do not want to change the password.
                        </small>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Confirm new password"
                        >
                    </div>

                    {{-- Buttons --}}
                    <div class="col-12 mt-4">

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Update User
                        </button>

                        <a href="{{ route('admin.users') }}"
                           class="btn btn-light ms-2">
                            Cancel
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
