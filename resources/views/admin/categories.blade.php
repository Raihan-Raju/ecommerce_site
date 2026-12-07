@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2 fw-bold"><i class="fas fa-tags me-2 text-primary"></i>Manage Categories</h1>
</div>

<div class="row g-4">
    <!-- Add Category Form -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 position-sticky" style="top: 100px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4 pb-2 border-bottom">Add New Category</h5>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Category Name</label>
                        <input type="text" name="name" class="form-control form-control-lg bg-light border-0 px-3 shadow-sm" required placeholder="e.g. Laptops">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg shadow-sm fw-bold">Add Category</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Category List -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3 fw-bold">ID</th>
                                <th class="py-3 fw-bold">Name</th>
                                <th class="py-3 fw-bold">Slug</th>
                                <th class="pe-4 py-3 text-end fw-bold">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr class="border-bottom">
                                    <td class="ps-4 py-3 fw-semibold text-muted">{{ $category->id }}</td>
                                    <td class="py-3 fw-bold text-dark">{{ $category->name }}</td>
                                    <td class="py-3 text-muted">{{ $category->slug }}</td>
                                    <td class="pe-4 py-3 text-end">
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-light text-danger rounded-circle p-2 shadow-sm" title="Delete"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fs-1 mb-3 text-light"></i>
                                        <h5>No categories found.</h5>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
