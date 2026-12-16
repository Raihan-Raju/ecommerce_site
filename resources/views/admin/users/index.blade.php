@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="fas fa-users text-primary me-2"></i>
                User Management
            </h3>
            <p class="text-muted mb-0">
                Manage customers, managers and staff accounts.
            </p>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Create Staff Account Modal --}}
    @if(Auth::user()->hasPermission('users.create'))

        <div class="d-flex justify-content-end mb-4">
            <button type="button" class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#createStaffModal">
                <i class="fas fa-user-plus me-1"></i>
                Create Staff
            </button>
        </div>

        <div class="modal fade" id="createStaffModal" tabindex="-1"
            aria-labelledby="createStaffModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow">

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="createStaffModalLabel">
                            <i class="fas fa-user-plus text-primary me-2"></i>
                            Create Staff Account
                        </h5>
                        <button type="button" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4">

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.users.store') }}" method="POST">
                            @csrf

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name *</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name') }}"
                                        placeholder="Enter full name"
                                        maxlength="255" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Mobile Number *</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone') }}"
                                        placeholder="Enter mobile number"
                                        maxlength="20" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email (Optional)</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email') }}"
                                        placeholder="Enter email address">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Staff Role *</label>
                                    <select name="role" class="form-select" required>
                                        <option value="">Select Role</option>
                                        <option value="manager"
                                            {{ old('role') === 'manager' ? 'selected' : '' }}>
                                            Manager
                                        </option>
                                        <option value="salesperson"
                                            {{ old('role') === 'salesperson' ? 'selected' : '' }}>
                                            Salesperson
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Temporary Password *</label>
                                    <input type="password" name="password" class="form-control"
                                        placeholder="Minimum 8 characters"
                                        minlength="8" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Confirm Password *</label>
                                    <input type="password" name="password_confirmation"
                                        class="form-control"
                                        placeholder="Confirm password"
                                        minlength="8" required>
                                </div>

                            </div>

                            <div class="alert alert-info mt-4 mb-3">
                                <i class="fas fa-info-circle me-1"></i>
                                Staff members must change their temporary password
                                after their first login.
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-light"
                                        data-bs-dismiss="modal">
                                    Cancel
                                </button>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-user-plus me-1"></i>
                                    Create Staff Account
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>

        @if($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const modal = new bootstrap.Modal(
                        document.getElementById('createStaffModal')
                    );
                    modal.show();
                });
            </script>
        @endif

    @endif


    {{-- All Users Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list me-2 text-primary"></i>
                All Users
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                <td>{{ $user->id }}</td>

                                <td class="fw-semibold">
                                    {{ $user->name }}
                                </td>

                                <td>
                                    @forelse($user->roles as $role)

                                        <span class="badge bg-primary me-1">
                                            {{ $role->name }}
                                        </span>

                                    @empty

                                        <span class="badge bg-secondary">
                                            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                        </span>

                                    @endforelse
                                </td>

                                <td>
                                    {{ $user->phone ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $user->email ?? 'N/A' }}
                                </td>

                                <td>
                                    @if($user->status === 'active')
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $user->created_at?->format('d M Y') ?? 'N/A' }}
                                </td>

                                <td class="text-end text-nowrap">

                                    @if(Auth::user()->hasPermission('users.edit'))
                                        <a href="{{ route('admin.users.edit', $user->id) }}"
                                            class="btn btn-sm btn-light text-primary rounded-circle p-2 shadow-sm me-1"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif

                                    <!-- @if(Route::has('admin.users.destroy') && Auth::user()->hasPermission('users.delete'))
                                        <form action="{{ route('admin.users.destroy', $user->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-light text-danger rounded-circle p-2 shadow-sm"
                                                title="Delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif -->

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No users found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
