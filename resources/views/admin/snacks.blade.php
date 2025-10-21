@extends('layouts.app')

@section('title', 'Manage Snacks')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Manage Snacks</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSnackModal">
                    <i class="fas fa-plus me-2"></i>Add New Snack
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @foreach($snacks as $snack)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-img-top bg-light text-center py-4" style="height: 200px; overflow: hidden;">
                    @if($snack->photo)
                        <img src="{{ $snack->getPhotoUrl() }}" alt="{{ $snack->name }}" 
                             style="max-height: 100%; max-width: 100%; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <i class="fas fa-utensils fa-3x text-muted"></i>
                        </div>
                    @endif
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $snack->name }}</h5>
                    <p class="card-text">
                        <strong class="h5 text-primary">KSh {{ number_format($snack->price, 2) }}</strong><br>
                        <small class="text-muted">Stock: {{ $snack->stock }} | Sold Today: {{ $snack->sold_today }}</small>
                    </p>
                    <div class="mb-2">
                        @if($snack->stock > 10)
                            <span class="badge bg-success">In Stock</span>
                        @elseif($snack->stock > 0)
                            <span class="badge bg-warning">Low Stock</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </div>
                    <div class="btn-group w-100">
                        <button type="button" class="btn btn-sm btn-warning" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editSnackModal{{ $snack->id }}">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button type="button" class="btn btn-sm btn-info" 
                                data-bs-toggle="modal" 
                                data-bs-target="#updateStockModal{{ $snack->id }}">
                            <i class="fas fa-boxes"></i> Stock
                        </button>
                        <form action="{{ route('admin.snacks.delete', $snack->id ) }}" 
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this snack?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Snack Modal -->
        <div class="modal fade" id="editSnackModal{{ $snack->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.snacks.update', $snack->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Snack - {{ $snack->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mb-3">
                                @if($snack->photo)
                                    <img src="{{ $snack->getPhotoUrl() }}" alt="{{ $snack->name }}" 
                                         style="max-height: 150px; max-width: 100%; object-fit: cover;" class="mb-2">
                                @else
                                    <div class="bg-light py-4 mb-2">
                                        <i class="fas fa-utensils fa-2x text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="mb-3">
                                <label for="name{{ $snack->id }}" class="form-label">Snack Name</label>
                                <input type="text" class="form-control" id="name{{ $snack->id }}" 
                                       name="name" value="{{ $snack->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="price{{ $snack->id }}" class="form-label">Price (KSh)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="price{{ $snack->id }}" name="price" 
                                       value="{{ $snack->price }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="photo{{ $snack->id }}" class="form-label">Photo URL</label>
                                <input type="text" class="form-control" id="photo{{ $snack->id }}" 
                                       name="photo" value="{{ $snack->photo }}" 
                                       placeholder="snacks/snack-name.jpg">
                                <div class="form-text">Enter the path to the snack photo</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Snack</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Update Stock Modal -->
        <div class="modal fade" id="updateStockModal{{ $snack->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.snacks.update-stock', $snack->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Update Stock - {{ $snack->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="stock{{ $snack->id }}" class="form-label">New Stock Quantity</label>
                                <input type="number" class="form-control" id="stock{{ $snack->id }}" 
                                       name="stock" value="{{ $snack->stock }}" min="0" required>
                                <div class="form-text">Current stock: {{ $snack->stock }}</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Stock</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Add Snack Modal -->
<div class="modal fade" id="addSnackModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.snacks.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Snack</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Snack Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price (KSh)</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                    </div>
                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo URL</label>
                        <input type="text" class="form-control" id="photo" name="photo" 
                               placeholder="snacks/snack-name.jpg">
                        <div class="form-text">Enter the path to the snack photo</div>
                    </div>
                    <div class="mb-3">
                        <label for="stock" class="form-label">Initial Stock</label>
                        <input type="number" class="form-control" id="stock" name="stock" value="0" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Snack</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
