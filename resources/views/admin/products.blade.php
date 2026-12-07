@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2 fw-bold"><i class="fas fa-box-open me-2 text-primary"></i>Manage Products</h1>
    <button class="btn btn-primary rounded-pill shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="fas fa-plus me-2"></i>Add Product</button>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3 fw-bold">Image</th>
                        <th class="py-3 fw-bold">Product Name</th>
                        <th class="py-3 fw-bold">Category</th>
                        <th class="py-3 fw-bold">Price</th>
                        <th class="py-3 fw-bold">Stock</th>
                        <th class="pe-4 py-3 text-end fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr class="border-bottom">
                            <td class="ps-4 py-3">
                                <div class="bg-light rounded p-1 d-flex align-items-center justify-content-center shadow-sm" style="width: 55px; height: 55px;">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid object-fit-contain h-100" alt="{{ $product->name }}">
                                    @else
                                        <img src="https://via.placeholder.com/50?text=NA" class="img-fluid object-fit-contain h-100">
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 fw-bold text-dark text-truncate" style="max-width: 250px;">
                                <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="text-dark text-decoration-none">{{ $product->name }}</a>
                            </td>
                            <td class="py-3"><span class="badge bg-secondary px-3 py-1">{{ $product->category->name }}</span></td>
                            <td class="py-3 fw-bold fs-6 text-dark">${{ number_format($product->price, 2) }}</td>
                            <td class="py-3">
                                @if($product->stock > 10)
                                    <span class="badge bg-success px-2 py-1">{{ $product->stock }} in stock</span>
                                @elseif($product->stock > 0)
                                    <span class="badge bg-warning text-dark px-2 py-1">Low: {{ $product->stock }} left</span>
                                @else
                                    <span class="badge bg-danger px-2 py-1">Out of Stock</span>
                                @endif
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <button class="btn btn-sm btn-light text-primary rounded-circle p-2 shadow-sm me-1" title="Edit" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}"><i class="fas fa-edit"></i></button>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger rounded-circle p-2 shadow-sm" title="Delete"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </td>
                        </tr>
                        
                        <!-- Edit Product Modal -->
                        <div class="modal fade text-start" id="editProductModal{{ $product->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content border-0 rounded-4 shadow">
                                    <div class="modal-header border-bottom bg-light p-4">
                                        <h5 class="modal-title fw-bold"><i class="fas fa-edit text-primary me-2"></i>Edit Product</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body p-4 text-wrap p-text-start text-start">
                                            <div class="row g-4">
                                                <div class="col-md-8">
                                                    <label class="form-label text-muted fw-semibold">Product Name <span class="text-danger">*</span></label>
                                                    <input type="text" name="name" class="form-control bg-light border-0 py-2 shadow-sm" value="{{ $product->name }}" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label text-muted fw-semibold">Category <span class="text-danger">*</span></label>
                                                    <select name="category_id" class="form-select bg-light border-0 py-2 shadow-sm" required>
                                                        @foreach($categories as $cat)
                                                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label text-muted fw-semibold">Price ($) <span class="text-danger">*</span></label>
                                                    <input type="number" step="0.01" name="price" class="form-control bg-light border-0 py-2 shadow-sm" value="{{ $product->price }}" required min="0">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label text-muted fw-semibold">Sale Price ($) <span class="text-muted fw-normal fs-7">(Optional)</span></label>
                                                    <input type="number" step="0.01" name="discount_price" class="form-control bg-light border-0 py-2 shadow-sm" value="{{ $product->discount_price }}" min="0">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label text-muted fw-semibold">Stock Quantity <span class="text-danger">*</span></label>
                                                    <input type="number" name="stock" class="form-control bg-light border-0 py-2 shadow-sm" value="{{ $product->stock }}" required min="0">
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label text-muted fw-semibold">Long Description <span class="text-danger">*</span></label>
                                                    <textarea name="description" class="form-control bg-light border-0 shadow-sm" rows="4" required style="resize: none;">{{ $product->description }}</textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label text-muted fw-semibold">Update Image (Optional)</label>
                                                    <input type="file" name="image" class="form-control bg-light border-0 shadow-sm" accept="image/jpeg, image/png, image/jpg, image/gif">
                                                    @if($product->image)
                                                        <div class="mt-2 text-muted small">Current image exists. Uploading a new one will replace it.</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top bg-light p-4">
                                            <button type="button" class="btn btn-light shadow-sm fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary px-5 fw-bold shadow-sm">Update Product</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-box fs-1 mb-3 text-light"></i>
                                <h5>No products found.</h5>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom bg-light p-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle text-primary me-2"></i>Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-md-8">
                            <label class="form-label text-muted fw-semibold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-2 shadow-sm @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select bg-light border-0 py-2 shadow-sm @error('category_id') is-invalid @enderror" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-semibold">Price ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="price" class="form-control bg-light border-0 py-2 shadow-sm @error('price') is-invalid @enderror" value="{{ old('price') }}" required min="0">
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fw-semibold">Sale Price ($) <span class="text-muted fw-normal fs-7">(Optional)</span></label>
                            <input type="number" step="0.01" name="discount_price" class="form-control bg-light border-0 py-2 shadow-sm @error('discount_price') is-invalid @enderror" value="{{ old('discount_price') }}" min="0">
                            @error('discount_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted fw-semibold">Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control bg-light border-0 py-2 shadow-sm @error('stock') is-invalid @enderror" value="{{ old('stock') }}" required min="0">
                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted fw-semibold">Long Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control bg-light border-0 shadow-sm @error('description') is-invalid @enderror" rows="4" required style="resize: none;">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted fw-semibold">Product Image (Optional)</label>
                            <input type="file" name="image" class="form-control bg-light border-0 shadow-sm @error('image') is-invalid @enderror" accept="image/jpeg, image/png, image/jpg, image/gif">
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text mt-2">Recommended format: PNG or JPG (Max 2MB). Ideal size: 800x800 px.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light p-4">
                    <button type="button" class="btn btn-light shadow-sm fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-5 fw-bold shadow-sm">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
